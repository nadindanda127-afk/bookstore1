<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$nama_user = isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : 'User';

// Inisialisasi cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_total_items = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total_items += $item['quantity'];
}

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'bookstore';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Fungsi cek gambar - return path jika ada, false jika tidak
function cekGambar($nama_file) {
    if (empty($nama_file)) return false;
    
    $paths = [
        "../uploads/", "uploads/", "../upload/", "upload/",
        "../gambar/", "gambar/", "../images/", "images/",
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

// Ambil parameter kategori dari URL (default: semua)
$kategori_aktif = isset($_GET['kategori']) ? $_GET['kategori'] : 'semua';

// MAPPING KATEGORI dari URL ke Database (sesuai format di database Anda)
$kategori_map = [
    'nonfiksi' => 'Non Fiksi',
    'novel' => 'Novel',
    'cerpen' => 'Cerpen'
];

// Query untuk mengambil buku berdasarkan kategori
if ($kategori_aktif == 'semua') {
    $query_buku = "SELECT * FROM buku WHERE gambar IS NOT NULL AND gambar != '' ORDER BY id DESC";
} else {
    // Cek apakah kategori ada di mapping
    if (isset($kategori_map[$kategori_aktif])) {
        $kategori_db = $kategori_map[$kategori_aktif];
        $query_buku = "SELECT * FROM buku WHERE gambar IS NOT NULL AND gambar != '' AND kategori = '$kategori_db' ORDER BY id DESC";
    } else {
        // Jika kategori tidak dikenal, tampilkan semua
        $query_buku = "SELECT * FROM buku WHERE gambar IS NOT NULL AND gambar != '' ORDER BY id DESC";
    }
}

$result_buku = $conn->query($query_buku);

// Koleksi buku yang akan ditampilkan (hanya yang gambarnya benar-benar ada)
$buku_list = [];
if ($result_buku && $result_buku->num_rows > 0) {
    while($buku = $result_buku->fetch_assoc()) {
        $gambar_path = cekGambar($buku['gambar']);
        if ($gambar_path !== false) {
            $buku['gambar_path'] = $gambar_path;
            $buku_list[] = $buku;
        }
    }
}

// Proses tambah ke keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $buku_id = $_POST['buku_id'];
    $judul = $_POST['judul'];
    $harga = $_POST['harga'];
    $quantity = $_POST['quantity'] ?? 1;
    
    if (isset($_SESSION['cart'][$buku_id])) {
        $_SESSION['cart'][$buku_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$buku_id] = [
            'id' => $buku_id,
            'judul' => $judul,
            'harga' => $harga,
            'quantity' => $quantity
        ];
    }
    
    header("Location: katalog.php?kategori=" . $kategori_aktif);
    exit();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku | Dreams Books</title>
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
            background: linear-gradient(135deg, #F5E6B8 0%, #E8C96E 50%, #F5E6B8 100%);
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #8B6914 0%, #DAA520 100%);
            padding: 12px 0;
            box-shadow: 0 4px 20px rgba(139, 105, 20, 0.2);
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

        .hero-section {
            background: #FFFFFF;
            border-radius: 28px;
            padding: 40px;
            margin: 100px 0 30px;
            box-shadow: var(--shadow);
        }

        .hero-section h2 {
            color: #5a3e1b;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h3 {
            font-size: 2rem;
            font-weight: 700;
            color: #FFFFFF;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* SEGMENTED CONTROL STYLES */
        .kategori-container {
            margin-bottom: 40px;
            display: flex;
            justify-content: center;
        }

        .segmented-control {
            display: inline-flex;
            background: #FFFFFF;
            border-radius: 50px;
            padding: 5px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            gap: 5px;
        }

        .segmented-btn {
            padding: 12px 28px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            background: transparent;
            color: #5a3e1b;
            border: none;
        }

        .segmented-btn i {
            font-size: 1rem;
        }

        .segmented-btn:hover {
            background: #F5E6C8;
            color: #B8860B;
        }

        .segmented-btn.active {
            background: linear-gradient(135deg, #DAA520 0%, #B8860B 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(218, 165, 32, 0.3);
        }

        /* PERBAIKAN: Card Grid dengan jarak yang rapi */
        .katalog-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin: 0 auto;
        }

        .book-card {
            background: #FFFFFF;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            cursor: pointer;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
        }

        .book-cover {
            height: 250px;
            background: linear-gradient(135deg, #F5E6B8 0%, #E8C96E 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-price {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #D4A520;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.75rem;
        }

        .book-info {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .book-title {
            font-size: 1rem;
            font-weight: 700;
            color: #5a3e1b;
            margin-bottom: 5px;
            line-height: 1.3;
            min-height: 42px;
        }

        .book-author {
            font-size: 0.75rem;
            color: #9b8e7a;
            margin-bottom: 10px;
            min-height: 35px;
        }

        .book-category {
            display: inline-block;
            font-size: 0.65rem;
            background: #F5E6C8;
            padding: 3px 10px;
            border-radius: 20px;
            color: #B8860B;
            margin-bottom: 10px;
            width: fit-content;
        }

        .btn-beli {
            background: linear-gradient(135deg, #D4A520 0%, #B8860B 100%);
            border: none;
            padding: 8px 16px;
            border-radius: 30px;
            color: white;
            font-weight: 600;
            width: 100%;
            margin-top: auto;
            transition: all 0.2s;
            font-size: 0.8rem;
        }

        .btn-beli:hover {
            background: linear-gradient(135deg, #C49A1B 0%, #A67C00 100%);
            transform: translateY(-1px);
        }

        /* TOMBOL KIRIM PESAN KE WA */
        .btn-wa {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            border: none;
            padding: 12px 28px;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
            margin: 0 auto 20px;
            text-decoration: none;
            width: fit-content;
        }

        .btn-wa:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #128C7E 0%, #075E54 100%);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
            color: white;
        }

        .contact-section {
            background: #FFFFFF;
            border-radius: 28px;
            padding: 40px;
            margin: 40px 0;
            text-align: center;
        }

        .contact-section h5 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #5a3e1b;
            margin-bottom: 25px;
        }

        .contact-icons {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .contact-item {
            text-align: center;
        }

        .contact-item i {
            font-size: 2rem;
            color: #D4A520;
        }

        .contact-item p {
            margin-top: 8px;
            color: #5a3e1b;
            font-weight: 500;
        }

        /* Modal WA Style */
        .modal-wa .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }

        .modal-wa .modal-header {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: white;
            border: none;
            padding: 15px 20px;
        }

        .modal-wa .modal-header .btn-close {
            background-color: white;
            border-radius: 50%;
            opacity: 1;
        }

        .modal-wa .modal-title {
            font-weight: 700;
        }

        .modal-wa textarea {
            border: 2px solid #F0E8D8;
            border-radius: 12px;
            padding: 12px;
            font-family: 'Poppins', sans-serif;
            resize: vertical;
        }

        .modal-wa textarea:focus {
            outline: none;
            border-color: #25D366;
        }

        .btn-send-wa {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 50px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-send-wa:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
        }

        .footer {
            background: linear-gradient(135deg, #8B6914 0%, #DAA520 100%);
            color: #FFFFFF;
            padding: 30px 0 20px;
            margin-top: 20px;
        }

        .footer p {
            color: #FFE4A0;
            font-size: 0.8rem;
            margin: 0;
            text-align: center;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 28px;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--gold);
            margin-bottom: 20px;
        }

        /* Responsif */
        @media (max-width: 992px) {
            .katalog-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 25px;
                margin-top: 80px;
            }
            .hero-section h2 {
                font-size: 1.4rem;
            }
            .segmented-btn {
                padding: 8px 16px;
                font-size: 0.75rem;
            }
            .segmented-btn i {
                font-size: 0.8rem;
            }
            .katalog-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            .book-cover {
                height: 200px;
            }
            .book-title {
                font-size: 0.9rem;
                min-height: 38px;
            }
            .book-author {
                font-size: 0.7rem;
                min-height: 30px;
            }
            .btn-beli {
                font-size: 0.7rem;
                padding: 6px 12px;
            }
            .contact-icons {
                gap: 20px;
            }
            .btn-wa {
                padding: 10px 20px;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 480px) {
            .katalog-grid {
                grid-template-columns: repeat(1, 1fr);
                gap: 20px;
            }
            .book-cover {
                height: 250px;
            }
        }
    </style>
</head>
<body>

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

<div class="container">
    <div class="hero-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2>📚 Selamat Datang di Dreams Books</h2>
                <p>Temukan berbagai koleksi buku terbaik dari penulis terkenal. Nikmati pengalaman membaca yang menyenangkan dengan harga terbaik.</p>
            </div>
            <div class="col-md-4 text-end">
                <i class="fas fa-book-reader" style="font-size: 4rem; color: #D4A520; opacity: 0.5;"></i>
            </div>
        </div>
    </div>

    <div class="section-title">
        <h3>📖 Koleksi Buku Kami</h3>
        <p style="color: #FFF8E7;">Pilih buku favoritmu dan mulai membaca</p>
    </div>

    <!-- SEGMENTED CONTROL KATEGORI -->
    <div class="kategori-container">
        <div class="segmented-control">
            <a href="?kategori=semua" class="segmented-btn <?= $kategori_aktif == 'semua' ? 'active' : '' ?>">
                <i class="fas fa-th-large"></i> Semua
            </a>
            <a href="?kategori=nonfiksi" class="segmented-btn <?= $kategori_aktif == 'nonfiksi' ? 'active' : '' ?>">
                <i class="fas fa-lightbulb"></i> Non Fiksi
            </a>
            <a href="?kategori=novel" class="segmented-btn <?= $kategori_aktif == 'novel' ? 'active' : '' ?>">
                <i class="fas fa-book"></i> Novel
            </a>
            <a href="?kategori=cerpen" class="segmented-btn <?= $kategori_aktif == 'cerpen' ? 'active' : '' ?>">
                <i class="fas fa-pen-fancy"></i> Cerpen
            </a>
        </div>
    </div>

    <!-- GRID CARD dengan jarak yang rapi -->
    <div class="katalog-grid">
        <?php if (count($buku_list) > 0): ?>
            <?php foreach($buku_list as $buku): ?>
                <div class="book-card" onclick="window.location.href='detail_buku.php?id=<?= $buku['id'] ?>'">
                    <div class="book-cover">
                        <img src="<?= $buku['gambar_path'] ?>" alt="<?= htmlspecialchars($buku['judul']) ?>">
                        <span class="book-price">Rp <?= number_format($buku['harga'], 0, ',', '.') ?></span>
                    </div>
                    <div class="book-info">
                        <?php if(isset($buku['kategori']) && !empty($buku['kategori'])): ?>
                            <div class="book-category">
                                <i class="fas fa-tag"></i> <?= htmlspecialchars($buku['kategori']) ?>
                            </div>
                        <?php endif; ?>
                        <div class="book-title"><?= htmlspecialchars($buku['judul']) ?></div>
                        <div class="book-author">✍️ <?= htmlspecialchars($buku['penulis']) ?></div>
                        <form method="POST" action="" onclick="event.stopPropagation()">
                            <input type="hidden" name="add_to_cart" value="1">
                            <input type="hidden" name="buku_id" value="<?= $buku['id'] ?>">
                            <input type="hidden" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>">
                            <input type="hidden" name="harga" value="<?= $buku['harga'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn-beli">
                                <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state" style="grid-column: 1 / -1;">
                <i class="fas fa-book-open"></i>
                <h4>Tidak ada buku tersedia</h4>
                <p>Belum ada buku di kategori ini atau buku tidak memiliki gambar.</p>
                <a href="katalog.php" style="display: inline-block; padding: 10px 25px; border-radius: 30px; text-decoration: none; margin-top: 15px; background: linear-gradient(135deg, #D4A520 0%, #B8860B 100%); color: white;">
                    <i class="fas fa-sync-alt"></i> Refresh
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="contact-section">
        <h5><i class="fas fa-headset"></i> Hubungi Kami</h5>
        <div class="contact-icons">
            <div class="contact-item">
                <i class="fab fa-whatsapp"></i>
                <p>+62 812 3456 7890</p>
                <small style="color: #AFA07A;">WhatsApp</small>
            </div>
            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <p>info@dreamsbooks.com</p>
                <small style="color: #AFA07A;">Email</small>
            </div>
            <div class="contact-item">
                <i class="fab fa-instagram"></i>
                <p>@dreamsbooks</p>
                <small style="color: #AFA07A;">Instagram</small>
            </div>
            <div class="contact-item">
                <i class="fab fa-facebook"></i>
                <p>Dreams Books</p>
                <small style="color: #AFA07A;">Facebook</small>
            </div>
        </div>
        
        <!-- TOMBOL KIRIM PESAN KE ADMIN (WHATSAPP) -->
        <button class="btn-wa" data-bs-toggle="modal" data-bs-target="#waModal">
            <i class="fab fa-whatsapp"></i> Kirim Pesan ke Admin
        </button>
    </div>
</div>

<!-- MODAL KIRIM PESAN WHATSAPP -->
<div class="modal fade modal-wa" id="waModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fab fa-whatsapp me-2"></i> Kirim Pesan ke Admin
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Silakan tulis pesan Anda di bawah. Admin akan merespon melalui WhatsApp.</p>
                <textarea id="waMessage" rows="5" class="form-control" placeholder="Tulis pesan Anda di sini..."></textarea>
                <div class="mt-3 small text-muted">
                    <i class="fas fa-info-circle"></i> Pesan akan dikirim ke WhatsApp admin
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn-send-wa" onclick="sendToWhatsApp()">
                    <i class="fab fa-whatsapp"></i> Kirim Pesan
                </button>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <p>© <?= date('Y'); ?> Dreams Books | Tempat di Mana Mimpi dan Ilmu Bertemu</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Nomor WhatsApp Admin (ganti dengan nomor Anda)
// Format: tanpa tanda +, tanpa spasi, menggunakan kode negara
// Contoh: 6281234567890 (62 adalah kode Indonesia)
const ADMIN_WHATSAPP = "62895365276118"; // Ganti dengan nomor WhatsApp Anda

function sendToWhatsApp() {
    let message = document.getElementById('waMessage').value.trim();
    
    if (message === "") {
        alert("Silakan tulis pesan terlebih dahulu!");
        return;
    }
    
    // Tambahkan informasi pengirim (nama user)
    let namaUser = "<?= htmlspecialchars($nama_user) ?>";
    let formattedMessage = `*Pesan dari ${namaUser} (Dreams Books)*%0A%0A${encodeURIComponent(message)}%0A%0A_Silahkan balas pesan ini untuk merespon._`;
    
    // Buat URL WhatsApp
    let waUrl = `https://wa.me/${ADMIN_WHATSAPP}?text=${formattedMessage}`;
    
    // Buka WhatsApp di tab baru
    window.open(waUrl, '_blank');
    
    // Tutup modal
    let modal = bootstrap.Modal.getInstance(document.getElementById('waModal'));
    modal.hide();
    
    // Reset textarea
    document.getElementById('waMessage').value = "";
}
</script>
</body>
</html>