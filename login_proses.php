<?php
session_start();

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'bookstore';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $input_password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($query);
    
    if ($result->num_rows === 1) {
        $user_data = $result->fetch_assoc();
        
        if (password_verify($input_password, $user_data['password'])) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id'] = $user_data['id'];
            $_SESSION['nama_user'] = $user_data['nama'];
            $_SESSION['user_email'] = $user_data['email'];
            
            header("Location: ../user/katalog.php");
            exit();
        } else {
            $_SESSION['error'] = "Password salah!";
            header("Location: ../user/login.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Email tidak terdaftar!";
        header("Location: ../user/login.php");
        exit();
    }
}

$conn->close();
?>