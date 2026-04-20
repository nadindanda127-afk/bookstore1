<?php
session_start();

// Koneksi database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'bookstore';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Cek apakah user sudah login
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: user/login.php");
    exit();
}

$nama_user = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : 'User';

// Inisialisasi cart jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Fungsi cek gambar
function cekGambar($nama_file) {
    if (empty($nama_file)) return false;
    
    $paths = [
        "uploads/", "../uploads/", "upload/", "../upload/",
        "gambar/", "../gambar/", "images/", "../images/",
        "../../uploads/", "../../upload/"
    ];
    
    foreach ($paths as $path) {
        $full_path = $path . $nama_file;
        if (file_exists($full_path)) {
            return $full_path;
        }
    }
    return false;
}

// Proses update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update' && isset($_POST['id']) && isset($_POST['quantity'])) {
        $id = $_POST['id'];
        $quantity = max(1, (int)$_POST['quantity']);
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] = $quantity;
        }
    }
    elseif ($_POST['action'] === 'remove' && isset($_POST['id'])) {
        unset($_SESSION['cart'][$_POST['id']]);
    }
    elseif ($_POST['action'] === 'clear') {
        $_SESSION['cart'] = [];
    }
    
    // Hitung ulang total item
    $total_items = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_items += $item['quantity'];
    }
    $_SESSION['cart_count'] = $total_items;
    
    header("Location: cart.php");
    exit();
}

// Ambil semua data gambar buku sekaligus (OPTIMASI)
$gambar_buku = [];
if (!empty($_SESSION['cart'])) {
    $cart_ids = array_keys($_SESSION['cart']);
    $ids_string = implode(',', array_map('intval', $cart_ids));
    $query_all = "SELECT id, gambar FROM buku WHERE id IN ($ids_string)";
    $result_all = $conn->query($query_all);
    if ($result_all) {
        while ($row = $result_all->fetch_assoc()) {
            $gambar_buku[$row['id']] = $row['gambar'];
        }
    }
}

// Hitung total belanja
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['harga'] * $item['quantity'];
}
$shipping_cost = ($subtotal > 0 && $subtotal < 300000) ? 20000 : 0;
$total = $subtotal + $shipping_cost;

// JANGAN TUTUP KONEKSI DISINI! Nanti ditutup di paling bawah file
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja | Dreams Books</title>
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

        html, body {
            height: 100%;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #F5E6B8 0%, #E8C96E 50%, #F5E6B8 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* MAIN CONTENT - FLEX GROW UNTUK MENDORONG FOOTER KE BAWAH */
        .main-content {
            flex: 1;
            margin-top: 100px;
            padding: 20px 0;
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

        .user-greeting {
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 40px;
            color: white;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .user-greeting i {
            margin-right: 6px;
        }

        .cart-icon {
            position: relative;
            background: rgba(255,255,255,0.2);
            padding: 8px 12px;
            border-radius: 40px;
            color: white;
            text-decoration: none;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cart-icon:hover {
            background: rgba(255,255,255,0.3);
            color: white;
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
            min-width: 20px;
            text-align: center;
        }

        .btn-logout {
            background: #FFFFFF;
            color: #8B6914 !important;
            border-radius: 25px;
            padding: 8px 22px !important;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #FFE4A0;
            transform: translateY(-2px);
        }

        /* CART TABLE */
        .cart-table-container {
            background: #FFFFFF;
            border-radius: 28px;
            padding: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .cart-table {
            width: 100%;
        }

        .cart-table th {
            background: var(--gold-light);
            color: var(--brown-dark);
            font-weight: 600;
            padding: 15px;
            border: none;
        }

        .cart-table td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #F0E8D8;
        }

        .book-image {
            width: 60px;
            height: 80px;
            background: linear-gradient(135deg, #F5E6B8 0%, #E8C96E 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .book-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-image i {
            font-size: 1.8rem;
            color: var(--gold-dark);
        }

        .quantity-input {
            width: 70px;
            text-align: center;
            border: 2px solid var(--gold-light);
            border-radius: 12px;
            padding: 8px;
            font-family: 'Poppins', sans-serif;
        }

        .quantity-input:focus {
            border-color: var(--gold);
            outline: none;
        }

        .btn-remove {
            background: none;
            border: none;
            color: #dc3545;
            transition: 0.3s;
        }

        .btn-remove:hover {
            color: #bb2d3b;
            transform: scale(1.1);
        }

        /* CART SUMMARY */
        .cart-summary {
            background: #FFFFFF;
            border-radius: 28px;
            padding: 25px;
            box-shadow: var(--shadow);
            position: sticky;
            top: 100px;
        }

        .cart-summary h5 {
            color: var(--brown-dark);
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gold-light);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: #6B5A3A;
        }

        .summary-total {
            border-top: 2px solid var(--gold-light);
            padding-top: 15px;
            margin-top: 5px;
        }

        .summary-total span:first-child {
            font-weight: 700;
            color: var(--brown-dark);
        }

        .summary-total span:last-child {
            font-weight: 800;
            color: var(--gold);
            font-size: 1.3rem;
        }

        .btn-checkout {
            background: linear-gradient(135deg, #D4A520 0%, #B8860B 100%);
            border: none;
            padding: 14px 20px;
            border-radius: 40px;
            color: white;
            font-weight: 700;
            width: 100%;
            transition: all 0.2s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-checkout:hover {
            background: linear-gradient(135deg, #C49A1B 0%, #A67C00 100%);
            transform: translateY(-2px);
            color: white;
        }

        .btn-continue {
            background: #6c757d;
            border: none;
            padding: 10px 20px;
            border-radius: 40px;
            color: white;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-block;
        }

        .btn-continue:hover {
            background: #5a6268;
            color: white;
        }

        .btn-clear {
            background: none;
            border: 2px solid #dc3545;
            color: #dc3545;
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-clear:hover {
            background: #dc3545;
            color: white;
        }

        .alert-free-shipping {
            background: #FEF3E8;
            border-left: 4px solid var(--gold);
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.8rem;
            color: #B86B1F;
            margin-bottom: 20px;
        }

        /* EMPTY CART */
        .empty-cart {
            text-align: center;
            padding: 80px 20px;
            background: #FFFFFF;
            border-radius: 28px;
            box-shadow: var(--shadow);
        }

        .empty-cart i {
            font-size: 5rem;
            color: var(--gold-light);
            margin-bottom: 20px;
        }

        .empty-cart h3 {
            color: var(--brown-dark);
            font-weight: 700;
            margin-bottom: 15px;
        }

        .empty-cart p {
            color: #9b8e7a;
            margin-bottom: 25px;
        }

        .btn-shop {
            background: linear-gradient(135deg, #D4A520 0%, #B8860B 100%);
            border: none;
            padding: 12px 35px;
            border-radius: 40px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }

        .btn-shop:hover {
            transform: translateY(-2px);
            color: white;
        }

        /* FOOTER - SELALU DI BAWAH */
        .footer {
            background: linear-gradient(135deg, #8B6914 0%, #DAA520 100%);
            color: #FFFFFF;
            padding: 30px 0 25px;
            margin-top: 40px;
        }

        .footer p {
            color: #FFE4A0;
            font-size: 0.8rem;
            margin: 0;
            text-align: center;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-top: 80px;
            }
            .cart-table-container {
                padding: 15px;
            }
            .cart-table thead {
                display: none;
            }
            .cart-table tbody tr {
                display: block;
                margin-bottom: 20px;
                border: 1px solid #F0E8D8;
                border-radius: 16px;
                padding: 15px;
            }
            .cart-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                text-align: right;
                border: none;
                padding: 8px 0;
            }
            .cart-table td::before {
                content: attr(data-label);
                font-weight: 600;
                margin-right: 15px;
                color: var(--brown-dark);
            }
            .cart-summary {
                position: static;
                margin-top: 20px;
            }
            .book-image {
                width: 50px;
                height: 70px;
            }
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
                <?php 
                $cart_total_items = 0;
                foreach ($_SESSION['cart'] as $item) {
                    $cart_total_items += $item['quantity'];
                }
                if ($cart_total_items > 0): ?>
                    <span class="cart-count"><?= $cart_total_items ?></span>
                <?php endif; ?>
            </a>
            <a href="user/logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container main-content">
    <?php if(empty($_SESSION['cart'])): ?>
        <!-- EMPTY CART -->
        <div class="empty-cart">
            <i class="fas fa-shopping-basket"></i>
            <h3>Keranjang Anda Kosong</h3>
            <p>Yuk, mulai belanja buku impian Anda sekarang!</p>
            <a href="katalog.php" class="btn-shop">
                <i class="fas fa-store"></i> Lanjut Belanja
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="cart-table-container">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($_SESSION['cart'] as $id => $item): 
                                // Ambil gambar dari data yang sudah diquery sebelumnya
                                $gambar_path = false;
                                if (isset($gambar_buku[$id])) {
                                    $gambar_path = cekGambar($gambar_buku[$id]);
                                }
                            ?>
                            <tr>
                                <td data-label="Produk">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="book-image">
                                            <?php if ($gambar_path): ?>
                                                <img src="<?= $gambar_path ?>" alt="<?= htmlspecialchars($item['judul']) ?>">
                                            <?php else: ?>
                                                <i class="fas fa-book"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <strong style="color: var(--brown-dark);"><?= htmlspecialchars($item['judul']); ?></strong>
                                        </div>
                                    </div>
                                  </td>
                                <td data-label="Harga">
                                    Rp <?= number_format($item['harga'], 0, ',', '.'); ?>
                                  </td>
                                <td data-label="Jumlah">
                                    <form method="POST" action="" class="d-inline">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="id" value="<?= $id; ?>">
                                        <input type="number" name="quantity" value="<?= $item['quantity']; ?>" min="1" class="quantity-input" onchange="this.form.submit()">
                                    </form>
                                  </td>
                                <td data-label="Subtotal">
                                    <strong style="color: var(--gold);">Rp <?= number_format($item['harga'] * $item['quantity'], 0, ',', '.'); ?></strong>
                                  </td>
                                <td data-label="">
                                    <form method="POST" action="" class="d-inline">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="id" value="<?= $id; ?>">
                                        <button type="submit" class="btn-remove">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                  </td>
                              </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <a href="katalog.php" class="btn-continue">
                        <i class="fas fa-arrow-left"></i> Lanjut Belanja
                    </a>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn-clear" onclick="return confirm('Apakah Anda yakin ingin mengosongkan keranjang?')">
                            <i class="fas fa-trash-alt"></i> Kosongkan Keranjang
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="cart-summary">
                    <h5><i class="fas fa-receipt"></i> Ringkasan Belanja</h5>
                    
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Ongkos Kirim</span>
                        <span><?= $shipping_cost > 0 ? 'Rp '.number_format($shipping_cost,0,',','.') : 'GRATIS'; ?></span>
                    </div>
                    
                    <?php if($subtotal < 300000 && $subtotal > 0): ?>
                    <div class="alert-free-shipping">
                        <i class="fas fa-truck"></i> Belanja Rp <?= number_format(300000 - $subtotal, 0, ',', '.'); ?> lagi untuk gratis ongkir!
                    </div>
                    <?php endif; ?>
                    
                    <div class="summary-row summary-total">
                        <span>Total</span>
                        <span>Rp <?= number_format($total, 0, ',', '.'); ?></span>
                    </div>
                    
                    <a href="checkout.php" class="btn-checkout mt-3">
                        <i class="fas fa-credit-card"></i> Proses Checkout
                    </a>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="fas fa-lock"></i> Pembayaran Aman & Terpercaya
                        </small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<footer class="footer">
    <div class="container">
        <p>© <?= date('Y'); ?> Dreams Books | Tempat di Mana Mimpi dan Ilmu Bertemu</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Tutup koneksi di sini (setelah semua konten HTML selesai)
$conn->close();
?>