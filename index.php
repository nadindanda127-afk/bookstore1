<?php
session_start();

// KONEKSI DATABASE
$conn = mysqli_connect("localhost", "root", "", "bookstore");

// CEK KONEKSI
if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Inisialisasi cart di session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Hitung total item di cart
$cart_total_items = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total_items += $item['quantity'];
}
$_SESSION['cart_count'] = $cart_total_items;

// Fungsi untuk mencari path gambar secara otomatis
function cariGambar($nama_file) {
    $paths = [
        "uploads/", "upload/", "gambar/", "images/", "img/",
        "../uploads/", "../upload/", "../gambar/", "../images/",
        "../../uploads/", "../../upload/", "../../gambar/",
        "admin/gambar/", "admin/uploads/", "admin/upload/"
    ];
    
    foreach ($paths as $path) {
        $full_path = $path . $nama_file;
        if (file_exists($full_path) && !empty($nama_file)) {
            return $full_path;
        }
    }
    return "https://placehold.co/400x300/f5e6c8/DAA520?text=No+Image";
}

// AMBIL DATA BUKU YANG DITAMPILKAN
$daftar_judul_buku = [
    'Di tengah kegelapan inuvik',
    'Laut Bercerita',
    '3726 MDPL',
    'UTBK Paten',
    'Yang Katanya Cemara',
    'Filosofi Teras'
];

// Buat placeholder untuk array hasil
$all_books_array = [];

// Query untuk setiap judul buku
foreach ($daftar_judul_buku as $judul) {
    $query = "SELECT * FROM buku WHERE judul = '$judul'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $book = mysqli_fetch_assoc($result);
        $all_books_array[] = $book;
    }
}

// PERBAIKAN: Cek user login yang benar (untuk user biasa)
$is_user_logged_in = false;
$nama_user_display = '';
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    $is_user_logged_in = true;
    $nama_user_display = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : 'User';
}

// Cek apakah user adalah admin (dari session berbeda)
$is_admin = false;
if (isset($_SESSION['user']) && is_array($_SESSION['user']) && isset($_SESSION['user']['role'])) {
    $is_admin = $_SESSION['user']['role'] === 'admin';
} elseif (isset($_SESSION['user']) && $_SESSION['user'] === 'admin') {
    $is_admin = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dreams Books | Toko Buku Online</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root {
    --gold: #DAA520;
    --gold-dark: #B8860B;
    --gold-light: #F5E6C8;
    --brown-dark: #5a3e1b;
    --cream: #fef8e7;
    --white: #FFFFFF;
    --shadow: 0 5px 20px rgba(90, 62, 27, 0.08);
    --shadow-hover: 0 15px 35px rgba(218, 165, 32, 0.25);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', 'Segoe UI', sans-serif;
    background: var(--cream);
    scroll-behavior: smooth;
}

::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-track {
    background: var(--gold-light);
    border-radius: 10px;
}
::-webkit-scrollbar-thumb {
    background: var(--gold);
    border-radius: 10px;
}

/* NAVBAR */
.navbar {
    background: linear-gradient(135deg, #8B6914 0%, #DAA520 100%);
    padding: 12px 0;
    box-shadow: 0 4px 20px rgba(139, 105, 20, 0.2);
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 1000;
}

.navbar-brand {
    font-size: 1.6rem;
    font-weight: 800;
    color: #FFFFFF !important;
}

.navbar-brand i {
    color: #FFE4A0;
    margin-right: 8px;
}

.nav-link {
    color: #FFFFFF !important;
    font-weight: 600;
    transition: 0.3s;
    margin: 0 5px;
    font-size: 0.95rem;
}

.nav-link:hover {
    color: #FFE4A0 !important;
    transform: translateY(-2px);
}

/* Style untuk user greeting di navbar */
.user-greeting-nav {
    background: rgba(255,255,255,0.2);
    padding: 8px 16px;
    border-radius: 40px;
    color: white;
    font-weight: 600;
    font-size: 0.85rem;
    margin-right: 10px;
}

.user-greeting-nav i {
    margin-right: 6px;
}

.btn-logout-nav {
    background: #FFFFFF;
    color: #8B6914 !important;
    border-radius: 25px;
    padding: 8px 22px !important;
    font-weight: 600;
    transition: 0.3s;
}

.btn-logout-nav:hover {
    background: #FFE4A0;
    transform: translateY(-2px);
}

.btn-login-nav {
    background: #FFFFFF;
    color: #8B6914 !important;
    border-radius: 25px;
    padding: 8px 22px !important;
    font-weight: 600;
    transition: 0.3s;
}

.btn-login-nav:hover {
    background: #FFE4A0;
    transform: translateY(-2px);
}

.btn-register-nav {
    background: transparent;
    color: #FFFFFF !important;
    border: 2px solid #FFFFFF;
    border-radius: 25px;
    padding: 8px 22px !important;
    margin-left: 10px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-register-nav:hover {
    background: #FFFFFF;
    color: #8B6914 !important;
}

.btn-admin-nav {
    background: #FF4444;
    color: white !important;
    border-radius: 25px;
    padding: 8px 22px !important;
    font-weight: 600;
    transition: 0.3s;
    margin-left: 10px;
}

.btn-admin-nav:hover {
    background: #CC0000;
    transform: translateY(-2px);
}

.user-avatar {
    width: 42px;
    height: 42px;
    background: #FFFFFF;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: 0.3s;
}

.user-avatar i {
    color: #8B6914;
    font-size: 1.2rem;
}

.dropdown-menu {
    background: white;
    border: none;
    box-shadow: 0 10px 30px rgba(90, 62, 27, 0.15);
    border-radius: 12px;
    margin-top: 12px;
}

.dropdown-item {
    transition: 0.3s;
    padding: 10px 20px;
    font-size: 0.9rem;
}

.dropdown-item:hover {
    background: var(--gold-light);
    color: var(--gold-dark);
}

/* HERO WELCOME SECTION - Background emas/coklat dengan gambar perpustakaan */
.welcome-section {
    background: linear-gradient(135deg, rgba(139, 105, 20, 0.85) 0%, rgba(218, 165, 32, 0.85) 100%), 
                url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=1600');
    background-size: cover;
    background-position: center;
    padding: 120px 20px 100px;
    text-align: center;
    margin-top: 70px;
    position: relative;
}

.welcome-section h1 {
    font-size: 3rem;
    font-weight: 800;
    color: #FFFFFF;
    margin-bottom: 15px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

.welcome-section p {
    font-size: 1.1rem;
    color: #FFE4A0;
    max-width: 700px;
    margin: 0 auto 30px;
    line-height: 1.6;
}

.btn-welcome {
    background: #FFFFFF;
    color: #B8860B;
    border: none;
    padding: 12px 35px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.btn-welcome:hover {
    transform: translateY(-3px);
    background: #FFE4A0;
    color: #8B6914;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
}

/* Section Title */
.section-title {
    text-align: center;
    margin-bottom: 50px;
    margin-top: 20px;
}

.section-title h3 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--brown-dark);
    display: inline-block;
    padding-bottom: 15px;
    position: relative;
}

.section-title h3:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: var(--gold);
}

/* CARD BUKU */
.card {
    border: none;
    border-radius: 20px;
    transition: all 0.3s ease;
    background: white;
    overflow: hidden;
    box-shadow: var(--shadow);
}

.card {
    cursor: default;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
}

.card-img-top {
    height: 260px;
    object-fit: cover;
    transition: 0.5s;
}

.card:hover .card-img-top {
    transform: scale(1.05);
}

.card-body {
    padding: 20px;
}

.card h6 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--brown-dark);
    margin-bottom: 5px;
}

.price {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--gold);
    margin: 10px 0;
}

.badge-best {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(135deg, #FF6B6B, #EE5A24);
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    z-index: 1;
}

.products-section {
    padding: 60px 0;
    background: var(--cream);
}

/* Banner Daftar Sekarang - Hanya tampil jika belum login */
.register-banner {
    background: linear-gradient(135deg, #fff8ed 0%, #fff3e0 100%);
    border-radius: 20px;
    padding: 35px 25px;
    text-align: center;
    margin: 40px 0 60px;
    border: 1px solid rgba(218, 165, 32, 0.3);
    box-shadow: 0 10px 25px rgba(90, 62, 27, 0.08);
}

.register-banner p {
    font-size: 1rem;
    color: #5a3e1b;
    margin-bottom: 20px;
    letter-spacing: 0.3px;
}

.register-banner p i {
    color: var(--gold);
    margin-right: 8px;
}

.btn-register-banner {
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
    color: white;
    border: none;
    padding: 12px 35px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 4px 12px rgba(218, 165, 32, 0.3);
}

.btn-register-banner i {
    font-size: 0.9rem;
    transition: transform 0.3s ease;
}

.btn-register-banner:hover {
    transform: translateY(-3px);
    background: linear-gradient(135deg, var(--gold-dark) 0%, var(--gold) 100%);
    box-shadow: 0 8px 20px rgba(218, 165, 32, 0.4);
    color: white;
}

.btn-register-banner:hover i {
    transform: translateX(4px);
}

/* Kontak Section */
#contact {
    padding: 60px 0;
    background: white;
}

.contact-icon {
    font-size: 2rem;
    color: var(--gold);
    margin-bottom: 15px;
    display: inline-block;
}

.contact-item h5 {
    color: var(--brown-dark);
    font-weight: 600;
    margin-top: 10px;
}

.contact-item p {
    color: #666;
    margin-bottom: 0;
}

/* Modal Styles */
.modal-content {
    border-radius: 20px;
    border: none;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}

.modal-header {
    background: linear-gradient(135deg, #8B6914 0%, #DAA520 100%);
    color: white;
    border-radius: 20px 20px 0 0;
    border: none;
}

.modal-header .btn-close {
    background-color: white;
    border-radius: 50%;
    opacity: 1;
}

.modal-title {
    font-weight: 700;
}

.modal-body {
    padding: 30px;
    font-size: 0.95rem;
    line-height: 1.7;
    color: #555;
}

/* FOOTER */
.footer {
    background: linear-gradient(135deg, #8B6914 0%, #DAA520 100%);
    color: #FFFFFF;
    padding: 50px 0 25px;
    margin-top: 60px;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 30px;
    margin-bottom: 30px;
}

.footer-section {
    flex: 1;
    min-width: 180px;
}

.footer-section h5 {
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 10px;
    color: #FFFFFF;
    font-weight: 700;
}

.footer-section h5:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 2px;
    background: #FFE4A0;
}

.footer-section p, .footer-section a {
    color: #FFE4A0;
    text-decoration: none;
    transition: 0.3s;
    font-size: 0.9rem;
    display: block;
    margin-bottom: 8px;
    cursor: pointer;
}

.footer-section a:hover {
    color: #FFFFFF;
    padding-left: 5px;
}

.social-icons {
    display: flex;
    gap: 15px;
    margin-top: 15px;
}

.social-icons a {
    background: rgba(255,255,255,0.15);
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.social-icons a i {
    color: #FFE4A0;
}

.social-icons a:hover {
    background: #FFFFFF;
}

.social-icons a:hover i {
    color: #8B6914;
}

.footer-bottom {
    text-align: center;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.2);
    font-size: 0.8rem;
}

.scroll-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: var(--gold);
    color: white;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: 0.3s;
    opacity: 0;
    visibility: hidden;
    z-index: 999;
}

.scroll-top.show {
    opacity: 1;
    visibility: visible;
}

.scroll-top:hover {
    background: var(--gold-dark);
    transform: translateY(-3px);
}

.nav-link.active {
    color: #FFE4A0 !important;
}

@media (max-width: 768px) {
    .welcome-section h1 {
        font-size: 1.8rem;
    }
    .welcome-section p {
        font-size: 0.9rem;
        padding: 0 15px;
    }
    .btn-welcome {
        padding: 10px 25px;
        font-size: 0.85rem;
    }
    .navbar-nav {
        text-align: center;
        padding: 10px 0;
    }
    .btn-register-nav, .btn-admin-nav, .btn-logout-nav {
        margin-left: 0;
        margin-top: 10px;
    }
    .user-greeting-nav {
        margin-bottom: 10px;
        display: inline-block;
    }
    .footer-content {
        flex-direction: column;
        text-align: center;
    }
    .footer-section h5:after {
        left: 50%;
        transform: translateX(-50%);
    }
    .social-icons {
        justify-content: center;
    }
    .register-banner {
        padding: 25px 20px;
        margin: 30px 0 40px;
    }
    .register-banner p {
        font-size: 0.9rem;
    }
    .btn-register-banner {
        padding: 10px 28px;
        font-size: 0.85rem;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
    <a class="navbar-brand" href="index.php">
        <i class="fas fa-book-open"></i> Dreams Books
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item">
                <a class="nav-link" href="index.php">Beranda</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#products">Buku Terlaris</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#contact">Kontak</a>
            </li>
            
            <!-- TAMPILAN UNTUK ADMIN -->
            <?php if($is_admin): ?>
                <li class="nav-item dropdown">
                    <div class="user-avatar dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard Admin</a></li>
                        <li><a class="dropdown-item" href="admin/kelola_buku.php"><i class="fas fa-book"></i> Kelola Buku</a></li>
                        <li><a class="dropdown-item" href="admin/kelola_pesanan.php"><i class="fas fa-shopping-cart"></i> Kelola Pesanan</a></li>
                        <li><a class="dropdown-item" href="admin/kelola_user.php"><i class="fas fa-users"></i> Kelola User</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
            
            <!-- TAMPILAN UNTUK USER YANG SUDAH LOGIN -->
            <?php elseif($is_user_logged_in): ?>
                <li class="nav-item">
                    <span class="user-greeting-nav">
                        <i class="fas fa-user-circle"></i> Halo, <?= htmlspecialchars($nama_user_display) ?>!
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn-logout-nav" href="user/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn-login-nav" href="user/cart.php" style="background: #D4A520; color: white !important;">
                        <i class="fas fa-shopping-cart"></i> Keranjang
                    </a>
                </li>
            
            <!-- TAMPILAN UNTUK USER YANG BELUM LOGIN -->
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link btn-login-nav" href="user/login.php">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn-register-nav" href="user/register.php">
                        <i class="fas fa-user-plus"></i> Daftar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn-admin-nav" href="admin/login.php">
                        <i class="fas fa-user-shield"></i> Admin
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>
</nav>

<!-- WELCOME SECTION -->
<section class="welcome-section">
    <div class="container">
        <h1>Selamat Datang di Dreams Books</h1>
        <p>Tempat di Mana Mimpi dan Ilmu Bertemu | Mulai perjalananmu dengan buku terbaik pilihan kami</p>
        <a href="#products" class="btn-welcome" onclick="scrollToProducts()">
            Lihat Koleksi Buku
        </a>
    </div>
</section>

<!-- MAIN CONTENT - Daftar Buku -->
<section id="products" class="products-section">
<div class="container">
    <div class="section-title">
        <h3>🏆 Buku Terlaris</h3>
        <p class="text-muted">Koleksi buku paling populer dan favorit pembaca Dreams Books</p>
    </div>

    <div class="row" id="bookContainer">
        <?php if (empty($all_books_array)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Buku belum tersedia</h5>
                <p class="text-muted">Silakan tambahkan buku melalui panel admin.</p>
            </div>
        <?php else: ?>
            <?php foreach($all_books_array as $book): 
                $path_gambar = cariGambar($book['gambar']);
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4 book-item">
                <div class="card">
                    <div class="badge-best">Best Seller!</div>
                    <img src="<?= $path_gambar; ?>" class="card-img-top" alt="<?= $book['judul']; ?>">
                    <div class="card-body text-center">
                        <h6><?= htmlspecialchars($book['judul']); ?></h6>
                        <small><i class="fas fa-user-edit"></i> <?= htmlspecialchars($book['penulis']); ?></small>
                        <div class="price">
                            Rp <?= number_format($book['harga'], 0, ',', '.'); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</section>

<!-- BANNER DAFTAR SEKARANG - HANYA TAMPIL JIKA BELUM LOGIN -->
<?php if(!$is_user_logged_in && !$is_admin): ?>
<div class="container">
    <div class="register-banner">
        <p><i class="fas fa-gift"></i> Daftar sekarang untuk melihat semua katalog</p>
        <a href="user/register.php" class="btn-register-banner">
            <i class="fas fa-user-plus"></i> Daftar Sekarang
        </a>
    </div>
</div>
<?php endif; ?>

<!-- KONTAK SECTION -->
<section id="contact">
<div class="container">
    <div class="section-title">
        <h3>📞 Hubungi Kami</h3>
    </div>
    <div class="row text-center">
        <div class="col-md-4 mb-4 contact-item">
            <i class="fas fa-map-marker-alt contact-icon"></i>
            <h5>Alamat</h5>
            <p>Jakarta Barat, Indonesia</p>
        </div>
        <div class="col-md-4 mb-4 contact-item">
            <i class="fas fa-phone contact-icon"></i>
            <h5>Telepon</h5>
            <p>+62 895-3652-76118</p>
        </div>
        <div class="col-md-4 mb-4 contact-item">
            <i class="fas fa-envelope contact-icon"></i>
            <h5>Email</h5>
            <p>dreamsbook@gmail.com</p>
        </div>
    </div>
</div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h5><i class="fas fa-book-open"></i> Dreams Books</h5>
                <p>Toko buku online terpercaya dengan koleksi ribuan buku berkualitas.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h5>Informasi</h5>
                <p><a href="index.php">Beranda</a></p>
                <p><a href="#" onclick="openInfoModal('tentang')">Tentang Kami</a></p>
                <p><a href="#" onclick="openInfoModal('privasi')">Kebijakan Privasi</a></p>
                <p><a href="#" onclick="openInfoModal('syarat')">Syarat & Ketentuan</a></p>
            </div>
            <div class="footer-section">
                <h5>Layanan</h5>
                <p><a href="#" onclick="openInfoModal('bantuan')">Bantuan</a></p>
                <p><a href="#contact">Hubungi Kami</a></p>
                <p><a href="#" onclick="openInfoModal('pembayaran')">Metode Pembayaran</a></p>
            </div>
            <div class="footer-section">
                <h5>Jam Operasional</h5>
                <p>Setiap Hari: 09:00 - 23:00</p>
                <p><i class="fas fa-headset"></i> 24 Jam Layanan</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?= date('Y'); ?> Dreams Books | All Rights Reserved</p>
        </div>
    </div>
</footer>

<!-- MODAL POPUP -->
<div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="infoModalLabel">Informasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBody"></div>
        </div>
    </div>
</div>

<!-- Scroll to Top Button -->
<div class="scroll-top" id="scrollTop">
    <i class="fas fa-arrow-up"></i>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Modal Content
const modalContent = {
    tentang: { title: "📖 Tentang Dreams Books", content: "<p>Dreams Books adalah toko buku online yang didirikan pada tahun 2019 dengan misi menyediakan akses mudah bagi masyarakat Indonesia terhadap buku-buku berkualitas.</p><p>Kami percaya bahwa membaca adalah jendela dunia dan kunci untuk meraih mimpi.</p>" },
    privasi: { title: "🔒 Kebijakan Privasi", content: "<p>Dreams Books menghormati dan melindungi privasi setiap pelanggan. Informasi pribadi Anda akan kami jaga kerahasiaannya.</p>" },
    syarat: { title: "📜 Syarat & Ketentuan", content: "<p>Syarat dan ketentuan berlaku untuk semua transaksi di Dreams Books.</p>" },
    bantuan: { title: "❓ Bantuan", content: "<p>Hubungi customer service kami di +62 895-3652-76118 atau email dreamsbook@gmail.com</p>" },
    pembayaran: { title: "💳 Metode Pembayaran", content: "<p>Transfer E-Wallet (ShopeePay), COD (Seluruh Indonesia)</p>" },
    ulasan: { title: "⭐ Ulasan Pembaca", content: "<p>4.8/5 dari 12.345+ ulasan. Pelanggan puas dengan pelayanan kami!</p>" }
};

function openInfoModal(type) {
    const modal = new bootstrap.Modal(document.getElementById('infoModal'));
    const data = modalContent[type];
    if(data) {
        document.getElementById('infoModalLabel').innerHTML = data.title;
        document.getElementById('modalBody').innerHTML = data.content;
        modal.show();
    }
}

// Scroll Functions
function scrollToProducts() {
    const productsSection = document.getElementById('products');
    if (productsSection) {
        productsSection.scrollIntoView({ behavior: 'smooth' });
    }
}

const scrollTopBtn = document.getElementById('scrollTop');
if (scrollTopBtn) {
    window.addEventListener('scroll', () => {
        scrollTopBtn.classList.toggle('show', window.scrollY > 300);
    });
    scrollTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}
</script>
</body>
</html>