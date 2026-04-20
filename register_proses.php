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
    $nama = $conn->real_escape_string($_POST['nama']);
    $email = $conn->real_escape_string($_POST['email']);
    $input_password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    $errors = [];
    
    if (empty($nama)) {
        $errors[] = "Nama lengkap harus diisi!";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid!";
    }
    
    if (strlen($input_password) < 6) {
        $errors[] = "Password minimal 6 karakter!";
    }
    
    if ($input_password !== $konfirmasi_password) {
        $errors[] = "Konfirmasi password tidak cocok!";
    }
    
    $check_query = "SELECT id FROM users WHERE email = '$email'";
    $check_result = $conn->query($check_query);
    
    if ($check_result->num_rows > 0) {
        $errors[] = "Email sudah terdaftar!";
    }
    
    if (count($errors) > 0) {
        $_SESSION['error'] = implode(" ", $errors);
        header("Location: ../user/register.php");
        exit();
    }
    
    $hashed_password = password_hash($input_password, PASSWORD_DEFAULT);
    
    $query = "INSERT INTO users (nama, email, password, created_at) VALUES ('$nama', '$email', '$hashed_password', NOW())";
    
    if ($conn->query($query) === TRUE) {
        $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
        header("Location: ../user/login.php");
        exit();
    } else {
        $_SESSION['error'] = "Registrasi gagal: " . $conn->error;
        header("Location: ../user/register.php");
        exit();
    }
}

$conn->close();
?>