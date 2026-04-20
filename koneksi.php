<?php
$conn = mysqli_connect("localhost", "root", "", "bookstore");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'bookstore';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>