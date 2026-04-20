<?php
session_start();

// Cek login
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$nama_user = $_SESSION['nama_user'] ?? 'User';

// Inisialisasi cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_total_items = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total_items += $item['quantity'];
}

// Koneksi database
$conn = new mysqli('localhost', 'root', '', 'bookstore');
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil ID buku
$buku_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($buku_id == 0) {
    header("Location: katalog.php");
    exit();
}

// Query dengan JOIN ke tabel kategori
$result = $conn->query("
    SELECT buku.*, kategori.nama_kategori 
    FROM buku 
    LEFT JOIN kategori ON buku.kategori_id = kategori.id 
    WHERE buku.id = $buku_id
");

if ($result->num_rows == 0) {
    header("Location: katalog.php");
    exit();
}
$buku = $result->fetch_assoc();

// Cari gambar
function cariGambar($nama_file)
{
    if (empty($nama_file)) return null;
    $paths = ["../uploads/", "uploads/", "../upload/", "upload/", "../gambar/", "gambar/", "../images/", "images/", "../../uploads/", "../../upload/"];
    foreach ($paths as $path) {
        $full_path = $path . $nama_file;
        if (file_exists($full_path)) return $full_path;
    }
    return null;
}
$gambar_path = cariGambar($buku['gambar']);

// Proses tambah ke keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $id = $_POST['buku_id'];
    $qty = (int)$_POST['quantity'];
    if ($qty < 1) $qty = 1;
    
    // Cek stok sebelum menambah ke keranjang
    $stok_check = $conn->query("SELECT stok FROM buku WHERE id = $id");
    $stok_data = $stok_check->fetch_assoc();
    if ($stok_data['stok'] < $qty) {
        // Stok tidak mencukupi
        echo "<script>alert('Stok tidak mencukupi! Stok tersedia: " . $stok_data['stok'] . " buku'); window.location.href='detail_buku.php?id=$id';</script>";
        exit();
    }
    
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += $qty;
    } else {
        $_SESSION['cart'][$id] = [
            'id' => $id,
            'judul' => $_POST['judul'],
            'harga' => $_POST['harga'],
            'quantity' => $qty
        ];
    }
    header("Location: cart.php");
    exit();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($buku['judul']) ?> | Dreams Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #DAA520;
            --gold-dark: #B8860B;
            --brown-dark: #5a3e1b;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #F5E6B8 0%, #E8C96E 50%, #E8C96E 100%);
            min-height: 100vh;
        }
        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, #8B6914 0%, #DAA520 100%);
            padding: 12px 0;
            box-shadow: 0 4px 20px rgba(139,105,20,0.2);
        }
        .navbar-brand { font-size: 1.6rem; font-weight: 800; color: #FFF !important; }
        .navbar-brand i { color: #FFE4A0; margin-right: 8px; }
        .user-greeting {
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 40px;
            color: white;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .cart-icon {
            position: relative;
            background: rgba(255,255,255,0.2);
            padding: 8px 12px;
            border-radius: 40px;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #FF4444;
            color: white;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 20px;
        }
        .btn-logout {
            background: #FFF;
            color: #8B6914 !important;
            border-radius: 25px;
            padding: 8px 22px !important;
            font-weight: 600;
            text-decoration: none;
        }
        /* DETAIL CONTAINER */
        .detail-container {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 24px 28px;
            margin: 90px auto 40px;
            max-width: 1000px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }
        .book-cover-large {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, #F5E6B8 0%, #E8C96E 100%);
            min-height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .book-cover-large img {
            width: 100%;
            height: auto;
            object-fit: cover;
        }
        .book-cover-large i {
            font-size: 5rem;
            color: #B8860B;
        }
        .book-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #5a3e1b;
            margin-bottom: 6px;
        }
        .book-author {
            font-size: 0.9rem;
            color: #9b8e7a;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #F0E8D8;
        }
        .book-price {
            font-size: 1.6rem;
            font-weight: 700;
            color: #D4A520;
            margin-bottom: 14px;
        }
        .book-description {
            color: #6B5A3A;
            line-height: 1.6;
            font-size: 0.9rem;
            margin-bottom: 18px;
        }
        .book-description h5 {
            font-size: 1rem;
            margin-bottom: 6px;
        }
        .book-details {
            background: #FEF8E7;
            border-radius: 12px;
            padding: 12px 16px;
            margin: 16px 0;
            font-size: 0.85rem;
        }
        .book-details p {
            margin-bottom: 6px;
            color: #5a3e1b;
        }
        .book-details i {
            width: 26px;
            color: #D4A520;
        }
        .quantity-input {
            width: 70px;
            padding: 8px;
            border: 2px solid #E8DFC8;
            border-radius: 10px;
            text-align: center;
            font-size: 0.9rem;
        }
        .btn-add-cart {
            background: linear-gradient(135deg, #D4A520 0%, #B8860B 100%);
            border: none;
            padding: 8px 22px;
            border-radius: 30px;
            color: white;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(218, 165, 32, 0.4);
        }
        .btn-back {
            background: #6c757d;
            border: none;
            padding: 8px 20px;
            border-radius: 30px;
            color: white;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .btn-back:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        .stok-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .stok-tersedia {
            background: #d4edda;
            color: #155724;
        }
        .stok-habis {
            background: #f8d7da;
            color: #721c24;
        }
        .stok-sedikit {
            background: #fff3cd;
            color: #856404;
        }
        @media (max-width: 768px) {
            .detail-container { padding: 16px; margin: 80px 12px 30px; }
            .book-title { font-size: 1.3rem; }
            .book-price { font-size: 1.3rem; }
            .book-cover-large { min-height: 200px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="katalog.php">
            <i class="fas fa-book-open"></i> Dreams Books
        </a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="user-greeting">
                <i class="fas fa-user-circle"></i> Halo, <?= htmlspecialchars($nama_user) ?>!
            </span>
            <a href="cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <span>Keranjang</span>
                <?php if ($cart_total_items > 0): ?>
                    <span class="cart-count"><?= $cart_total_items ?></span>
                <?php endif; ?>
            </a>
            <a href="logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>

<!-- DETAIL BUKU -->
<div class="container">
    <div class="detail-container">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="book-cover-large">
                    <?php if ($gambar_path && file_exists($gambar_path)): ?>
                        <img src="<?= $gambar_path ?>" alt="<?= htmlspecialchars($buku['judul']) ?>">
                    <?php else: ?>
                        <i class="fas fa-book"></i>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-7">
                <h1 class="book-title"><?= htmlspecialchars($buku['judul']) ?></h1>
                <div class="book-author">
                    <i class="fas fa-user-edit"></i> <?= htmlspecialchars($buku['penulis']) ?>
                </div>
                
                <div class="book-price">
                    Rp <?= number_format($buku['harga'], 0, ',', '.') ?>
                </div>
                
                <div class="book-description">
                    <h5><i class="fas fa-align-left"></i> Deskripsi Buku</h5>
                    <p><?= nl2br(htmlspecialchars($buku['deskripsi'])) ?></p>
                </div>
                
                <div class="book-details">
                    <!-- Kategori - Mengambil dari tabel kategori -->
                    <p><i class="fas fa-tag"></i> <strong>Kategori:</strong> 
                        <?= htmlspecialchars($buku['nama_kategori'] ?? ($buku['kategori'] ?? 'Umum')) ?>
                    </p>
                    
                    <!-- ISBN -->
                    <p><i class="fas fa-barcode"></i> <strong>ISBN:</strong> 
                        <?= !empty($buku['isbn']) ? htmlspecialchars($buku['isbn']) : '-' ?>
                    </p>
                    
                    <!-- Tahun Terbit -->
                    <p><i class="fas fa-calendar-alt"></i> <strong>Tahun Terbit:</strong> 
                        <?= !empty($buku['tahun']) ? htmlspecialchars($buku['tahun']) : '-' ?>
                    </p>
                    
                    <!-- Penerbit -->
                    <p><i class="fas fa-building"></i> <strong>Penerbit:</strong> 
                        <?= !empty($buku['penerbit']) ? htmlspecialchars($buku['penerbit']) : '-' ?>
                    </p>
                    
                    <!-- Stok dengan badge warna -->
                    <p><i class="fas fa-layer-group"></i> <strong>Stok:</strong> 
                        <?php 
                        $stok = $buku['stok'] ?? 0;
                        if ($stok > 10) {
                            echo '<span class="stok-badge stok-tersedia"><i class="fas fa-check-circle"></i> ' . $stok . ' buku tersedia</span>';
                        } elseif ($stok > 0 && $stok <= 10) {
                            echo '<span class="stok-badge stok-sedikit"><i class="fas fa-exclamation-triangle"></i> Stok terbatas: ' . $stok . ' buku</span>';
                        } else {
                            echo '<span class="stok-badge stok-habis"><i class="fas fa-times-circle"></i> Stok Habis</span>';
                        }
                        ?>
                    </p>
                </div>
                
                <form method="POST" action="" class="mt-3">
                    <input type="hidden" name="add_to_cart" value="1">
                    <input type="hidden" name="buku_id" value="<?= $buku['id'] ?>">
                    <input type="hidden" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>">
                    <input type="hidden" name="harga" value="<?= $buku['harga'] ?>">
                    
                    <div class="row align-items-center g-2">
                        <div class="col-auto">
                            <label class="fw-bold small">Jumlah:</label>
                        </div>
                        <div class="col-auto">
                            <input type="number" name="quantity" value="1" min="1" max="<?= $buku['stok'] > 0 ? $buku['stok'] : 0 ?>" class="quantity-input" <?= ($buku['stok'] <= 0) ? 'disabled' : '' ?>>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn-add-cart" <?= ($buku['stok'] <= 0) ? 'disabled style="opacity:0.5; cursor:not-allowed;"' : '' ?>>
                                <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                            </button>
                        </div>
                        <div class="col-auto">
                            <a href="katalog.php" class="btn-back">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>