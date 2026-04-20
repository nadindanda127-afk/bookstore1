<?php
session_start();

// Hapus semua session user
unset($_SESSION['user_logged_in']);
unset($_SESSION['user_id']);
unset($_SESSION['nama_user']);
unset($_SESSION['email_user']);
unset($_SESSION['cart']);
unset($_SESSION['cart_count']);

// Hancurkan session
session_destroy();

// Redirect ke halaman utama (index)
header("Location: ../index.php");
exit();
?>