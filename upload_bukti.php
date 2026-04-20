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
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data pesanan
$query_order = "SELECT * FROM pesanan WHERE id = '$id'";
$result_order = $conn->query($query_order);
$order = $result_order->fetch_assoc();

if (!$order) {
    echo "<script>alert('Pesanan tidak ditemukan!'); window.location.href='katalog.php';</script>";
    exit();
}

// Proses upload bukti
$upload_success = false;
$error_message = '';

if (isset($_POST['upload'])) {
    $file = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];
    $error = $_FILES['bukti']['error'];
    
    // Validasi file
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $file_extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    
    if ($error === 0) {
        if (in_array($file_extension, $allowed_extensions)) {
            $nama_baru = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '', $file);
            $folder = "../upload/bukti/";
            
            // Buat folder jika belum ada
            if (!file_exists($folder)) {
                mkdir($folder, 0777, true);
            }
            
            $full_path = $folder . $nama_baru;
            
            if (move_uploaded_file($tmp, $full_path)) {
                $query_update = "UPDATE pesanan SET 
                                bukti = '$nama_baru',
                                status = 'Menunggu Konfirmasi'
                                WHERE id = '$id'";
                
                if ($conn->query($query_update)) {
                    $upload_success = true;
                } else {
                    $error_message = "Gagal update database: " . $conn->error;
                }
            } else {
                $error_message = "Gagal mengupload file. Coba lagi.";
            }
        } else {
            $error_message = "Format file tidak didukung. Gunakan: JPG, JPEG, PNG, GIF, WEBP";
        }
    } else {
        $error_message = "Terjadi error saat upload file. Kode error: " . $error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Bukti Pembayaran | Dreams Books</title>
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
            background: linear-gradient(135deg, #F5E6B8 0%, #E8C96E 50%, #E8C96E 100%);
            min-height: 100vh;
        }

        /* NAVBAR */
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

        /* MAIN CONTENT */
        .main-content {
            padding: 60px 0;
        }

        /* UPLOAD CARD */
        .upload-card {
            background: #FFFFFF;
            border-radius: 28px;
            box-shadow: var(--shadow);
            overflow: hidden;
            max-width: 500px;
            margin: 0 auto;
        }

        .upload-header {
            background: var(--gold-light);
            padding: 20px 25px;
            border-bottom: 2px solid var(--gold);
            text-align: center;
        }

        .upload-header h4 {
            margin: 0;
            font-weight: 700;
            color: var(--brown-dark);
        }

        .upload-header h4 i {
            color: var(--gold);
            margin-right: 8px;
        }

        .upload-header p {
            margin: 8px 0 0;
            font-size: 0.8rem;
            color: #9b8e7a;
        }

        .upload-body {
            padding: 30px 25px;
        }

        /* ORDER INFO */
        .order-info {
            background: var(--gold-light);
            border-radius: 16px;
            padding: 15px;
            margin-bottom: 25px;
        }

        .order-info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        .order-info-item:last-child {
            margin-bottom: 0;
        }

        .order-info-label {
            font-weight: 500;
            color: var(--brown-dark);
        }

        .order-info-value {
            font-weight: 600;
            color: var(--gold-dark);
        }

        /* FILE INPUT */
        .file-upload-area {
            border: 2px dashed var(--gold-light);
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 20px;
        }

        .file-upload-area:hover {
            border-color: var(--gold);
            background: var(--gold-light);
        }

        .file-upload-area i {
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 10px;
        }

        .file-upload-area p {
            margin: 0;
            font-size: 0.85rem;
            color: #9b8e7a;
        }

        .file-upload-area .file-hint {
            font-size: 0.7rem;
            margin-top: 5px;
        }

        #file-input {
            display: none;
        }

        /* PREVIEW IMAGE */
        .preview-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 16px;
            border: 2px solid var(--gold-light);
            padding: 5px;
            background: white;
        }

        /* BUTTONS */
        .btn-upload {
            background: linear-gradient(135deg, #D4A520 0%, #B8860B 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 40px;
            font-weight: 700;
            width: 100%;
            transition: all 0.2s;
        }

        .btn-upload:hover {
            background: linear-gradient(135deg, #C49A1B 0%, #A67C00 100%);
            transform: translateY(-2px);
            color: white;
        }

        .btn-back {
            background: none;
            border: 2px solid var(--gold-light);
            padding: 12px;
            border-radius: 40px;
            color: var(--brown-dark);
            font-weight: 500;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: all 0.2s;
            margin-top: 12px;
        }

        .btn-back:hover {
            border-color: var(--gold);
            color: var(--gold-dark);
            background: var(--gold-light);
        }

        /* ALERT */
        .alert-success-custom {
            background: var(--gold-light);
            border-left: 4px solid #27ae60;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
        }

        .alert-success-custom i {
            font-size: 2rem;
            color: #27ae60;
            margin-bottom: 10px;
        }

        .alert-success-custom h5 {
            color: var(--brown-dark);
            margin-bottom: 5px;
        }

        .alert-success-custom p {
            color: #9b8e7a;
            font-size: 0.8rem;
            margin: 0;
        }

        .alert-danger-custom {
            background: #fee2e2;
            border-left: 4px solid #e74c3c;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            color: #c0392b;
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
        </div>
    </div>
</nav>

<div class="main-content">
    <div class="container">
        <div class="upload-card">
            <div class="upload-header">
                <h4><i class="fas fa-upload"></i> Upload Bukti Pembayaran</h4>
                <p>Lengkapi pembayaran Anda dengan mengupload bukti transfer</p>
            </div>
            <div class="upload-body">
                
                <?php if ($upload_success): ?>
                    <!-- SUCCESS ALERT -->
                    <div class="alert-success-custom">
                        <i class="fas fa-check-circle"></i>
                        <h5>Bukti Berhasil Dikirim!</h5>
                        <p>Pembayaran Diterima! Terima kasih telah berbelanja di Dreams Books. Mohon tunggu sebentar, kami sedang memverifikasi transaksi Anda. Kami akan segera memberi tahu Anda begitu pesanan siap dikirim!</p>
                    </div>
                    <a href="katalog.php" class="btn-back">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                <?php else: ?>
                    
                    <!-- ORDER INFO -->
                    <div class="order-info">
                        <div class="order-info-item">
                            <span class="order-info-label">Nomor Pesanan</span>
                            <span class="order-info-value">#<?= str_pad($id, 5, '0', STR_PAD_LEFT); ?></span>
                        </div>
                        <div class="order-info-item">
                            <span class="order-info-label">Total Pembayaran</span>
                            <span class="order-info-value">Rp <?= number_format($order['total'], 0, ',', '.'); ?></span>
                        </div>
                        <div class="order-info-item">
                            <span class="order-info-label">Status</span>
                            <span class="order-info-value"><?= htmlspecialchars($order['status']); ?></span>
                        </div>
                    </div>
                    
                    <?php if ($error_message): ?>
                        <div class="alert-danger-custom">
                            <i class="fas fa-exclamation-triangle"></i>
                            <p><?= $error_message; ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <!-- UPLOAD FORM -->
                    <form method="POST" enctype="multipart/form-data" id="uploadForm">
                        <div class="file-upload-area" onclick="document.getElementById('file-input').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Klik untuk pilih file</p>
                            <p class="file-hint">Format: JPG, JPEG, PNG, GIF, WEBP (Max 2MB)</p>
                        </div>
                        <input type="file" name="bukti" id="file-input" accept="image/*" onchange="previewImage(event)" required style="display:none;">
                        
                        <!-- PREVIEW GAMBAR -->
                        <div class="preview-container" id="previewContainer" style="display:none;">
                            <img id="preview" class="preview-image" src="" alt="Preview">
                            <p class="file-hint mt-2" style="color: #9b8e7a;">
                                <i class="fas fa-check-circle" style="color: #27ae60;"></i> File siap diupload
                            </p>
                        </div>
                        
                        <button type="submit" name="upload" class="btn-upload">
                            <i class="fas fa-paper-plane"></i> Kirim Bukti Pembayaran
                        </button>
                    </form>
                    
                    <a href="katalog.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                <?php endif; ?>
                
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    const file = event.target.files[0];
    
    // Validasi ukuran file (max 2MB)
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file terlalu besar! Maksimal 2MB.');
        event.target.value = '';
        document.getElementById('previewContainer').style.display = 'none';
        return;
    }
    
    // Validasi tipe file
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        alert('Format file tidak didukung! Gunakan JPG, PNG, GIF, atau WEBP.');
        event.target.value = '';
        document.getElementById('previewContainer').style.display = 'none';
        return;
    }
    
    reader.onload = function() {
        const output = document.getElementById('preview');
        output.src = reader.result;
        document.getElementById('previewContainer').style.display = 'block';
    }
    reader.readAsDataURL(file);
}
</script>

</body>
</html>

<?php
$conn->close();
?>