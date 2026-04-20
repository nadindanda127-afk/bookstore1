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

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;
$nama_user = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : 'User';

// PERBAIKAN: Ambil email dari database berdasarkan user_id
$email_user = '';
$query_email = "SELECT email FROM users WHERE id = '$user_id'";
$result_email = $conn->query($query_email);
if ($result_email && $result_email->num_rows > 0) {
    $row = $result_email->fetch_assoc();
    $email_user = $row['email'];
}

// Ambil data dari session cart
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Hitung total
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['harga'] * $item['quantity'];
}
$shipping_cost = ($subtotal > 0 && $subtotal < 300000) ? 20000 : 0;
$total = $subtotal + $shipping_cost;

// Jika keranjang kosong
if (empty($cart_items)) {
    header("Location: cart.php");
    exit();
}

// Proses Checkout - Simpan ke database dan tampilkan halaman sukses
$show_success = false;
$success_order_id = null;
$selected_metode = null;
$error_message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    // Cek apakah data pengiriman ada
    if (isset($_POST['nama_lengkap']) && isset($_POST['email']) && isset($_POST['no_telepon']) && isset($_POST['alamat'])) {
        $metode = $conn->real_escape_string($_POST['metode']);
        $status = 'Belum Bayar';
        
        // Ambil data pengiriman
        $nama_lengkap = $conn->real_escape_string($_POST['nama_lengkap']);
        $email = $conn->real_escape_string($_POST['email']);
        $no_telepon = $conn->real_escape_string($_POST['no_telepon']);
        $alamat = $conn->real_escape_string($_POST['alamat']);
        
        // Query dengan menambahkan kolom pengiriman
        $query_order = "INSERT INTO pesanan (user_id, total, status, metode, nama_lengkap, email, no_telepon, alamat) 
                        VALUES ('$user_id', '$total', '$status', '$metode', '$nama_lengkap', '$email', '$no_telepon', '$alamat')";
        
        if ($conn->query($query_order)) {
            $order_id = $conn->insert_id;
            
            foreach ($cart_items as $buku_id => $item) {
                $harga = $item['harga'];
                $qty = $item['quantity'];
                $judul = $conn->real_escape_string($item['judul']);
                
                $query_detail = "INSERT INTO detail_pesanan (pesanan_id, buku_id, judul, harga, jumlah) 
                                VALUES ('$order_id', '$buku_id', '$judul', '$harga', '$qty')";
                $conn->query($query_detail);
            }
            
            // Kosongkan keranjang
            $_SESSION['cart'] = [];
            $_SESSION['cart_count'] = 0;
            
            $success_order_id = $order_id;
            $selected_metode = $metode;
            $show_success = true;
        } else {
            $error_message = "Gagal memproses pesanan: " . $conn->error;
        }
    } else {
        $error_message = "Harap lengkapi semua data pengiriman!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $show_success ? 'Pesanan Berhasil | Dreams Books' : 'Checkout | Dreams Books'; ?></title>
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #F5E6B8 0%, #E8C96E 50%, #F5E6B8 100%);
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #8B6914 0%, #DAA520 100%);
            padding: 12px 0;
        }

        .navbar-brand {
            font-size: 1.6rem;
            font-weight: 800;
            color: white !important;
        }

        .navbar-brand i {
            color: #FFE4A0;
        }

        .user-greeting {
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 40px;
            color: white;
        }

        .btn-logout {
            background: white;
            color: #8B6914 !important;
            border-radius: 25px;
            padding: 8px 22px !important;
            font-weight: 600;
            text-decoration: none;
        }

        .main-content {
            padding: 60px 0;
        }

        .checkout-card, .success-card {
            background: white;
            border-radius: 28px;
            box-shadow: var(--shadow);
            max-width: 550px;
            margin: 0 auto;
            overflow: hidden;
        }

        .checkout-header {
            background: var(--gold-light);
            padding: 20px 25px;
            border-bottom: 2px solid var(--gold);
        }

        .checkout-header h4 {
            margin: 0;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .checkout-body {
            padding: 30px 25px;
        }

        .order-summary {
            background: var(--gold-light);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 0.9rem;
            color: var(--brown-dark);
        }

        .order-total {
            border-top: 2px solid var(--gold);
            margin-top: 12px;
            padding-top: 12px;
            font-weight: 700;
        }

        .order-total span:last-child {
            color: var(--gold);
            font-size: 1.1rem;
        }

        .book-list-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #F0E8D8;
        }

        .book-list-item:last-child {
            border-bottom: none;
        }

        .book-title {
            font-size: 0.85rem;
            color: var(--brown-dark);
        }

        .book-price {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gold-dark);
        }

        /* Style untuk form pengiriman */
        .shipping-form {
            margin-bottom: 20px;
        }

        .shipping-form .form-group {
            margin-bottom: 15px;
        }

        .shipping-form label {
            font-weight: 600;
            color: var(--brown-dark);
            margin-bottom: 5px;
            font-size: 0.85rem;
        }

        .shipping-form input, 
        .shipping-form textarea {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #F0E8D8;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s;
        }

        .shipping-form input:focus, 
        .shipping-form textarea:focus {
            outline: none;
            border-color: var(--gold);
        }

        .shipping-form input[readonly] {
            background-color: var(--gold-light);
            cursor: not-allowed;
        }

        .payment-method {
            border: 2px solid #F0E8D8;
            border-radius: 16px;
            padding: 15px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .payment-method:hover, .payment-method.selected {
            border-color: var(--gold);
            background: var(--gold-light);
        }

        .payment-method input {
            margin-right: 12px;
            accent-color: var(--gold);
        }

        .payment-method label {
            font-weight: 600;
            margin: 0;
            cursor: pointer;
            width: 100%;
            color: var(--brown-dark);
        }

        .payment-desc {
            font-size: 0.75rem;
            color: #9b8e7a;
            margin-left: 28px;
            margin-top: 5px;
        }

        .btn-checkout-primary {
            background: linear-gradient(135deg, #D4A520 0%, #B8860B 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 40px;
            font-weight: 700;
            width: 100%;
            transition: all 0.2s;
        }

        .btn-checkout-primary:hover {
            background: linear-gradient(135deg, #C49A1B 0%, #A67C00 100%);
            transform: translateY(-2px);
        }

        /* SUCCESS STYLES */
        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #D4A520 0%, #B8860B 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .success-icon i {
            font-size: 3rem;
            color: white;
        }

        .success-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--brown-dark);
            text-align: center;
            margin-bottom: 8px;
        }

        .success-subtitle {
            font-size: 0.85rem;
            color: #9b8e7a;
            text-align: center;
            margin-bottom: 25px;
        }

        .detail-section {
            background: var(--gold-light);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .detail-title {
            font-weight: 700;
            color: var(--brown-dark);
            margin-bottom: 15px;
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(90, 62, 27, 0.1);
        }

        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .detail-value-large {
            font-weight: 700;
            color: var(--gold);
            font-size: 1.1rem;
        }

        .qris-image {
            max-width: 180px;
            margin: 15px auto;
            display: block;
            border: 2px solid var(--gold-light);
            border-radius: 16px;
            padding: 10px;
            background: white;
        }

        .btn-upload {
            background: linear-gradient(135deg, #D4A520 0%, #B8860B 100%);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 40px;
            font-weight: 600;
            width: 100%;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-bottom: 12px;
        }

        .btn-back-home {
            background: none;
            border: 2px solid var(--gold-light);
            padding: 12px 20px;
            border-radius: 40px;
            color: var(--brown-dark);
            font-weight: 500;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-back-home:hover {
            border-color: var(--gold);
            background: var(--gold-light);
        }

        .footer {
            background: linear-gradient(135deg, #8B6914 0%, #DAA520 100%);
            color: white;
            padding: 30px 0;
            text-align: center;
            margin-top: 60px;
        }

        .footer p {
            color: #FFE4A0;
            font-size: 0.8rem;
            margin: 0;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="katalog.php">
            <i class="fas fa-book-open"></i> Dreams Books
        </a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="user-greeting">
                <i class="fas fa-user-circle"></i> Halo, <?= htmlspecialchars($nama_user) ?>!
            </span>
            <a href="user/logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="main-content">
    <div class="container">
        <?php if ($show_success): ?>
            <!-- TAMPILAN SUKSES -->
            <div class="success-card">
                <div class="checkout-body" style="text-align: center;">
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    
                    <h2 class="success-title">Pesanan Berhasil!</h2>
                    <p class="success-subtitle">Pesanan #<?= str_pad($success_order_id, 5, '0', STR_PAD_LEFT); ?> telah dibuat</p>
                    
                    <div class="detail-section">
                        <div class="detail-title">
                            <i class="fas fa-receipt"></i> DETAIL PESANAN
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Total</span>
                            <span class="detail-value-large">Rp <?= number_format($total, 0, ',', '.'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Metode</span>
                            <span>
                                <?php if ($selected_metode == "Transfer"): ?>
                                    <i class="fas fa-qrcode"></i> QRIS
                                <?php else: ?>
                                    <i class="fas fa-money-bill-wave"></i> COD (Bayar di Tempat)
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    
                    <?php if ($selected_metode == "Transfer"): ?>
                      <div class="qr-code">
                        <img src="../upload/qris.jpeg" alt="QRIS Code" width="200" onerror="this.src='https://via.placeholder.com/180x180?text=QRIS'">
                      </div>
                        
                        <a href="upload_bukti.php?id=<?= $success_order_id; ?>" class="btn-upload">
                            <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                        </a>
                    <?php else: ?>
                        <div class="detail-section" style="text-align: center;">
                            <i class="fas fa-truck" style="font-size: 2rem; color: var(--gold); margin-bottom: 10px;"></i>
                            <p style="margin: 0;">Silakan bayar saat barang diterima (COD)</p>
                        </div>
                    <?php endif; ?>
                    
                    <a href="katalog.php" class="btn-back-home mt-2">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- FORM CHECKOUT -->
            <div class="checkout-card">
                <div class="checkout-header">
                    <h4><i class="fas fa-credit-card"></i> Checkout</h4>
                </div>
                <div class="checkout-body">
                    <?php if ($error_message): ?>
                        <div class="alert-error"><?= $error_message; ?></div>
                    <?php endif; ?>
                    
                    <div class="order-summary">
                        <div class="order-item">
                            <span>Subtotal</span>
                            <span>Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
                        </div>
                        <div class="order-item">
                            <span>Ongkos Kirim</span>
                            <span><?= $shipping_cost > 0 ? 'Rp '.number_format($shipping_cost,0,',','.') : 'GRATIS'; ?></span>
                        </div>
                        <div class="order-item order-total">
                            <span>Total</span>
                            <span>Rp <?= number_format($total, 0, ',', '.'); ?></span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <small class="text-muted d-block mb-2" style="color: #9b8e7a;">Pesanan Anda:</small>
                        <?php foreach ($cart_items as $item): ?>
                        <div class="book-list-item">
                            <div>
                                <span class="book-title"><?= htmlspecialchars($item['judul']); ?></span>
                                <span style="color:#9b8e7a;"> x<?= $item['quantity']; ?></span>
                            </div>
                            <span class="book-price">Rp <?= number_format($item['harga'] * $item['quantity'], 0, ',', '.'); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <form method="POST" action="" id="checkoutForm">
                        <!-- FORM INFORMASI PENGIRIMAN - SEKARANG BERADA DI DALAM FORM -->
                        <div class="shipping-form">
                            <label class="mb-2 fw-semibold" style="color: var(--brown-dark);">Informasi Pengiriman</label>
                            
                            <div class="form-group">
                                <label for="nama_lengkap">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" 
                                       value="<?= htmlspecialchars($nama_user) ?>" readonly required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control" 
                                       value="<?= htmlspecialchars($email_user) ?>" readonly required>
                            </div>
                            
                            <div class="form-group">
                                <label for="no_telepon">No. Telepon</label>
                                <input type="tel" name="no_telepon" id="no_telepon" class="form-control" 
                                       placeholder="Masukkan nomor telepon" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="alamat">Alamat Lengkap</label>
                                <textarea name="alamat" id="alamat" class="form-control" rows="3" 
                                          placeholder="Masukkan alamat lengkap (termasuk kode pos)" required></textarea>
                            </div>
                        </div>

                        <label class="mb-2 fw-semibold" style="color: var(--brown-dark);">Metode Pembayaran</label>
                        
                        <div class="payment-method" onclick="selectMethod('COD')">
                            <input type="radio" name="metode" value="COD" id="cod" class="form-check-input" required>
                            <label for="cod">
                                <i class="fas fa-money-bill-wave" style="color: var(--gold);"></i> Bayar di Tempat (COD)
                            </label>
                            <div class="payment-desc">Bayar langsung saat buku diterima</div>
                        </div>

                        <div class="payment-method" onclick="selectMethod('Transfer')">
                            <input type="radio" name="metode" value="Transfer" id="transfer" class="form-check-input" required>
                            <label for="transfer">
                                <i class="fas fa-qrcode" style="color: var(--gold);"></i> QRIS 
                            </label>
                            <div class="payment-desc">Scan QRIS</div>
                        </div>

                        <button type="submit" name="checkout" class="btn-checkout-primary mt-3">
                            <i class="fas fa-lock"></i> Konfirmasi & Bayar
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <p>© <?= date('Y'); ?> Dreams Books | Tempat di Mana Mimpi dan Ilmu Bertemu</p>
    </div>
</footer>

<script>
    function selectMethod(value) {
        document.getElementById(value.toLowerCase()).checked = true;
        document.querySelectorAll('.payment-method').forEach(el => {
            el.classList.remove('selected');
        });
        event.currentTarget.classList.add('selected');
    }
    
    document.querySelectorAll('input[name="metode"]').forEach(radio => {
        if (radio.checked) {
            radio.closest('.payment-method').classList.add('selected');
        }
        radio.addEventListener('change', function() {
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('selected');
            });
            this.closest('.payment-method').classList.add('selected');
        });
    });
</script>
</body>
</html>

<?php
$conn->close();
?>