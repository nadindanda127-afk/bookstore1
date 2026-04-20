<?php
session_start();
include "../config/koneksi.php";

$email = $_POST['email'];
$password = md5($_POST['password']);

$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='admin'");
$data = mysqli_fetch_assoc($query);

if($data){
    $_SESSION['user'] = $data;
    header("Location: ../admin/dashboard.php");
} else {
    $_SESSION['error'] = "Email atau Password salah!";
    header("Location: ../admin/login.php");
}