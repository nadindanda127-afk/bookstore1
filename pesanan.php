<?php
include "../config/koneksi.php";

// KONFIRMASI
if(isset($_GET['konfirmasi'])){
    $id = $_GET['konfirmasi'];
    mysqli_query($conn, "UPDATE pesanan SET status='Sudah Dibayar' WHERE id='$id'");
    header("Location: pesanan.php");
}

// TOLAK
if(isset($_GET['tolak'])){
    $id = $_GET['tolak'];
    mysqli_query($conn, "UPDATE pesanan SET status='Ditolak' WHERE id='$id'");
    header("Location: pesanan.php");
}

// HAPUS PESANAN
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $query_bukti = mysqli_query($conn, "SELECT bukti FROM pesanan WHERE id='$id'");
    $data_bukti = mysqli_fetch_assoc($query_bukti);
    
    if($data_bukti['bukti']){
        $file_paths = [
            "../upload/" . $data_bukti['bukti'],
            "../upload/bukti/" . $data_bukti['bukti'],
            "upload/" . $data_bukti['bukti'],
            "upload/bukti/" . $data_bukti['bukti']
        ];
        foreach($file_paths as $file_path){
            if(file_exists($file_path)){
                unlink($file_path);
                break;
            }
        }
    }
    
    mysqli_query($conn, "DELETE FROM pesanan WHERE id='$id'");
    header("Location: pesanan.php");
}

// RESCAN FILE - Scan ulang folder upload dan update database
if(isset($_GET['rescan'])){
    $id = $_GET['rescan'];
    
    $upload_dirs = ["../upload/", "../uploads/", "upload/", "uploads/", "../upload/bukti/", "upload/bukti/"];
    $found_file = null;
    $found_path = null;
    
    foreach($upload_dirs as $dir){
        if(is_dir($dir)){
            $files = scandir($dir);
            foreach($files as $file){
                if($file != '.' && $file != '..'){
                    if(strpos($file, (string)$id) !== false){
                        $found_file = $file;
                        $found_path = $dir . $file;
                        break 2;
                    }
                }
            }
        }
    }
    
    if($found_file){
        mysqli_query($conn, "UPDATE pesanan SET bukti='$found_file' WHERE id='$id'");
        echo "<script>alert('File bukti ditemukan: $found_file'); window.location.href='pesanan.php';</script>";
    } else {
        echo "<script>alert('Tidak ditemukan file bukti untuk pesanan ID #$id'); window.location.href='pesanan.php';</script>";
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pesanan - Dreams Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #fef8e7;
            font-family: 'Segoe UI', 'Poppins', system-ui, sans-serif;
            overflow-x: hidden;
        }

        .top-navbar {
            background: linear-gradient(135deg, #af8519 0%, #DAA520 100%);
            padding: 12px 24px;
            position: fixed;
            top: 0;
            right: 0;
            left: 280px;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(139, 105, 20, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-size: 1.1rem;
            font-weight: 600;
            color: #FFFFFF !important;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .navbar-brand span {
            color: #FFE4A0;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .navbar-time {
            color: #FFFFFF;
            font-size: 0.85rem;
            background: rgba(0,0,0,0.2);
            padding: 6px 14px;
            border-radius: 25px;
            font-weight: 500;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 5px 15px;
            border-radius: 40px;
            background: rgba(255,255,255,0.15);
            transition: all 0.3s;
        }

        .navbar-user:hover {
            background: rgba(255,255,255,0.25);
        }

        .navbar-user img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #FFE4A0;
        }

        .sidebar {
            background: linear-gradient(180deg, #B8860B 0%, #DAA520 100%);
            width: 280px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            z-index: 1001;
            box-shadow: 3px 0 20px rgba(0,0,0,0.15);
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar-header h3 {
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0;
            color: #FFFFFF;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .sidebar-header h3 i {
            color: #FFE4A0;
            margin-right: 8px;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            padding: 14px 25px;
            display: flex;
            align-items: center;
            gap: 14px;
            color: #FFF8DC;
            text-decoration: none;
            transition: all 0.3s;
            position: relative;
            font-weight: 500;
            margin: 4px 12px;
            border-radius: 12px;
        }

        .menu-item i {
            width: 24px;
            font-size: 1.2rem;
            color: #FFE4A0;
        }

        .menu-item span {
            font-size: 0.95rem;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
            transform: translateX(5px);
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.25);
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .menu-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
            margin: 15px 20px;
        }

        .content {
            margin-left: 280px;
            margin-top: 70px;
            padding: 24px;
            min-height: 100vh;
            background: #fef8e7;
        }

        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: none;
            border-radius: 20px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(139, 105, 20, 0.12) !important;
        }

        .stat-card {
            border: none;
            border-radius: 20px;
            background: white;
            padding: 20px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon.total { background: rgba(218, 165, 32, 0.1); color: #DAA520; }
        .stat-icon.pending { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
        .stat-icon.lunas { background: rgba(40, 167, 69, 0.1); color: #28a745; }
        .stat-icon.ditolak { background: rgba(108, 117, 125, 0.1); color: #6c757d; }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #5a3e1b;
        }

        .stat-label {
            font-size: 12px;
            color: #9b8e7a;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .table-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f0e4c8;
            background: white;
        }

        .table-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #5a3e1b;
        }

        .table-title i {
            color: #DAA520;
            margin-right: 10px;
        }

        .table-subtitle {
            font-size: 0.75rem;
            color: #b8956a;
            margin-top: 4px;
        }

        .btn-refresh {
            background: linear-gradient(135deg, #DAA520 0%, #B8860B 100%);
            color: white;
            border: none;
            border-radius: 30px;
            padding: 8px 20px;
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-refresh:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(218, 165, 32, 0.4);
            color: white;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #faf6ed;
            color: #5a3e1b;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 16px 12px;
            border-bottom: 2px solid #f0e4c8;
        }

        .table tbody td {
            padding: 14px 12px;
            vertical-align: middle;
            border-bottom-color: #f5efe5;
            font-size: 0.85rem;
            color: #4a3720;
        }

        .table tbody tr:hover {
            background: #fefaf2;
        }

        .badge-cod {
            background: #fef3e2;
            color: #e67e22;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-transfer {
            background: #e8f4fd;
            color: #3498db;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-status-paid {
            background: #e8f8f0;
            color: #27ae60;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-status-pending {
            background: #fef3e2;
            color: #e67e22;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-status-rejected {
            background: #fef0ef;
            color: #e74c3c;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .bukti-thumbnail {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid #e8dfd0;
        }

        .bukti-thumbnail:hover {
            transform: scale(1.05);
            border-color: #DAA520;
        }

        .btn-rescan {
            background: #17a2b8;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 4px 8px;
            font-size: 0.7rem;
            margin-left: 8px;
            cursor: pointer;
        }

        .btn-rescan:hover {
            background: #138496;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            margin: 0 2px;
        }

        .action-btn.delete {
            background: #fef0ef;
            color: #e74c3c;
        }

        .action-btn.delete:hover {
            background: #e74c3c;
            color: white;
        }

        .action-btn.confirm {
            background: #e8f8f0;
            color: #27ae60;
        }

        .action-btn.confirm:hover {
            background: #27ae60;
            color: white;
        }

        .action-btn.reject {
            background: #fef0ef;
            color: #e74c3c;
        }

        .action-btn.reject:hover {
            background: #e74c3c;
            color: white;
        }

        .address-cell {
            max-width: 200px;
            white-space: normal;
            word-wrap: break-word;
            line-height: 1.4;
            font-size: 0.8rem;
        }

        .footer {
            background: linear-gradient(135deg, #8B6914 0%, #DAA520 100%);
            color: white;
            padding: 20px 0;
            text-align: center;
            margin-top: 40px;
        }

        .footer p {
            color: #FFE4A0;
            font-size: 0.8rem;
            margin: 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                left: -280px;
            }
            .top-navbar {
                left: 0;
            }
            .content {
                margin-left: 0;
            }
            .address-cell {
                max-width: 150px;
            }
            .stat-value {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-book-open"></i>Dreams Books</h3>
    </div>
    <div class="sidebar-menu">
        <a href="dashboard.php" class="menu-item">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="buku.php" class="menu-item">
            <i class="fas fa-book"></i>
            <span>Data Buku</span>
        </a>
        <a href="kategori.php" class="menu-item">
            <i class="fas fa-tags"></i>
            <span>Kategori</span>
        </a>
        <a href="user.php" class="menu-item">
            <i class="fas fa-users"></i>
            <span>User</span>
        </a>
        <a href="pesanan.php" class="menu-item active">
            <i class="fas fa-shopping-cart"></i>
            <span>Pesanan</span>
        </a>
        <div class="menu-divider"></div>
        <a href="logout.php" class="menu-item">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<!-- TOP NAVBAR -->
<div class="top-navbar">
    <div class="navbar-brand">
        <i class="fas fa-chalkboard-user me-2"></i>Data <span>Pesanan</span>
    </div>
    <div class="navbar-right">
        <div class="navbar-time">
            <i class="far fa-clock me-1"></i>
            <span id="timeDisplay"></span>
        </div>
        <div class="navbar-user">
            <img src="https://ui-avatars.com/api/?background=DAA520&color=fff&name=Admin" alt="Admin">
            <div class="navbar-user-info d-none d-md-block">
                <div class="navbar-user-name">Admin User</div>
                <div class="navbar-user-role">Administrator</div>
            </div>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="content">

    <!-- STATISTIK CARD -->
    <?php
    $total_pesanan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesanan"));
    $pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesanan WHERE status='Menunggu Konfirmasi' OR status='Menunggu Pembayaran' OR status='Belum Bayar'"));
    $lunas = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesanan WHERE status='Sudah Dibayar'"));
    $ditolak = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesanan WHERE status='Ditolak'"));
    ?>
    
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Pesanan</div>
                        <div class="stat-value"><?= $total_pesanan; ?></div>
                    </div>
                    <div class="stat-icon total">
                        <i class="fas fa-shopping-cart fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Pending</div>
                        <div class="stat-value"><?= $pending; ?></div>
                    </div>
                    <div class="stat-icon pending">
                        <i class="fas fa-hourglass-half fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Lunas</div>
                        <div class="stat-value"><?= $lunas; ?></div>
                    </div>
                    <div class="stat-icon lunas">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Ditolak</div>
                        <div class="stat-value"><?= $ditolak; ?></div>
                    </div>
                    <div class="stat-icon ditolak">
                        <i class="fas fa-times-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL LIST PESANAN -->
    <div class="table-container">
        <div class="table-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="table-title">
                        <i class="fas fa-table-list"></i> List Pesanan
                    </h5>
                    <p class="table-subtitle">Semua data pesanan yang masuk</p>
                </div>
                <button class="btn-refresh btn" onclick="window.location.href='pesanan.php'">
                    <i class="fas fa-sync-alt me-2"></i> Refresh
                </button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>No. Telepon</th>
                        <th>Alamat</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $data = mysqli_query($conn, "
                    SELECT pesanan.*, users.nama 
                    FROM pesanan 
                    JOIN users ON pesanan.user_id = users.id
                    ORDER BY pesanan.id DESC
                ");

                // Scan folder upload
                $upload_files = [];
                $upload_dirs = ["../upload/", "../uploads/", "upload/", "uploads/", "../upload/bukti/", "upload/bukti/"];
                foreach($upload_dirs as $dir){
                    if(is_dir($dir)){
                        $files = scandir($dir);
                        foreach($files as $file){
                            if($file != '.' && $file != '..' && !is_dir($dir . $file)){
                                $upload_files[] = $file;
                            }
                        }
                    }
                }
                $upload_files = array_unique($upload_files);

                if(mysqli_num_rows($data) > 0){
                    while($d = mysqli_fetch_assoc($data)){
                        // Status badge
                        if($d['status'] == 'Sudah Dibayar'){
                            $statusClass = 'badge-status-paid';
                            $statusIcon = 'fa-check-circle';
                        } elseif($d['status'] == 'Ditolak'){
                            $statusClass = 'badge-status-rejected';
                            $statusIcon = 'fa-times-circle';
                        } else {
                            $statusClass = 'badge-status-pending';
                            $statusIcon = 'fa-hourglass-half';
                        }
                        
                        // Metode badge
                        $methodClass = ($d['metode'] == 'COD') ? 'badge-cod' : 'badge-transfer';
                        $methodIcon = ($d['metode'] == 'COD') ? 'fa-truck' : 'fa-university';
                        
                        // Cek file bukti
                        $file_url = "";
                        $file_exists = false;
                        $is_image = false;
                        $file_extension = "";
                        
                        // Cek berdasarkan nama file di database
                        if(!empty($d['bukti']) && $d['bukti'] != NULL){
                            foreach($upload_dirs as $dir){
                                if(file_exists($dir . $d['bukti'])){
                                    $file_exists = true;
                                    $file_url = $dir . $d['bukti'];
                                    break;
                                }
                            }
                        }
                        
                        // Cek berdasarkan ID pesanan
                        if(!$file_exists){
                            foreach($upload_files as $file){
                                if(strpos($file, (string)$d['id']) !== false){
                                    $file_exists = true;
                                    foreach($upload_dirs as $dir){
                                        if(file_exists($dir . $file)){
                                            $file_url = $dir . $file;
                                            break 2;
                                        }
                                    }
                                }
                            }
                        }
                        
                        if($file_exists){
                            $file_extension = strtolower(pathinfo($file_url, PATHINFO_EXTENSION));
                            $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                            $is_image = in_array($file_extension, $image_extensions);
                        }
                ?>
                    <tr>
                        <td><span class="fw-bold" style="color: #DAA520;">#<?= str_pad($d['id'], 4, '0', STR_PAD_LEFT); ?></span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="background: #f5efe5; width: 32px; height: 32px;">
                                    <i class="fas fa-user" style="color: #DAA520; font-size: 12px;"></i>
                                </div>
                                <span class="fw-semibold"><?= htmlspecialchars($d['nama']); ?></span>
                            </div>
                        </td>
                        <td>
                            <?php if(!empty($d['no_telepon'])): ?>
                                <a href="tel:<?= htmlspecialchars($d['no_telepon']); ?>" style="color: #DAA520; text-decoration: none;">
                                    <i class="fas fa-phone-alt me-1" style="font-size: 11px;"></i>
                                    <?= htmlspecialchars($d['no_telepon']); ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="address-cell">
                            <?php if(!empty($d['alamat'])): ?>
                                <i class="fas fa-map-marker-alt me-1" style="color: #DAA520; font-size: 11px;"></i>
                                <?= htmlspecialchars($d['alamat']); ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold" style="color: #DAA520;">Rp <?= number_format($d['total'],0,',','.'); ?></td>
                        <td>
                            <span class="<?= $methodClass; ?>">
                                <i class="fas <?= $methodIcon; ?> me-1"></i>
                                <?= $d['metode']; ?>
                            </span>
                        </td>
                        <!-- PERBAIKAN: Untuk COD tidak perlu menampilkan gambar bukti -->
                        <td>
                            <?php if($d['metode'] == 'COD'): ?>
                                <span class="text-muted small">-</span>
                            <?php elseif($file_exists && $is_image): ?>
                                <img src="<?= $file_url; ?>" 
                                     alt="Bukti"
                                     class="bukti-thumbnail"
                                     data-bukti="<?= $file_url; ?>"
                                     data-pesanan="#<?= str_pad($d['id'], 4, '0', STR_PAD_LEFT); ?>"
                                     data-nama="<?= htmlspecialchars($d['nama']); ?>"
                                     onclick="showImageModal(this.src, '#<?= str_pad($d['id'], 4, '0', STR_PAD_LEFT); ?>', '<?= htmlspecialchars($d['nama']); ?>')">
                            <?php elseif($file_exists): ?>
                                <a href="<?= $file_url; ?>" target="_blank" class="btn btn-sm" style="background: #F5E6C8; color: #DAA520;">
                                    <i class="fas fa-file"></i> Lihat Detail
                                </a>
                            <?php else: ?>
                                <div class="d-flex align-items-center">
                                    <span class="text-muted small">Belum upload</span>
                                    <a href="?rescan=<?= $d['id']; ?>" class="btn-rescan" title="Cari ulang file bukti">
                                        <i class="fas fa-search"></i>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="<?= $statusClass; ?>">
                                <i class="fas <?= $statusIcon; ?> me-1"></i>
                                <?= $d['status']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="?hapus=<?= $d['id']; ?>" class="action-btn delete" 
                               onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                            <?php if($d['status'] != 'Sudah Dibayar' && $d['status'] != 'Ditolak'){ ?>
                                <a href="?konfirmasi=<?= $d['id']; ?>" class="action-btn confirm" 
                                   onclick="return confirm('Konfirmasi pembayaran ini?')">
                                    <i class="fas fa-check"></i>
                                </a>
                                <a href="?tolak=<?= $d['id']; ?>" class="action-btn reject" 
                                   onclick="return confirm('Tolak pembayaran ini?')">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php 
                    }
                } else { 
                ?>
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="fas fa-inbox fa-3x mb-3" style="color: #d4c5a9;"></i>
                            <p class="text-muted">Belum ada data pesanan</p>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <p>© <?= date('Y'); ?> Dreams Books | Tempat di Mana Mimpi dan Ilmu Bertemu</p>
    </div>
</footer>

<!-- MODAL PREVIEW GAMBAR -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: #fef8e7; border-radius: 20px;">
            <div class="modal-header" style="border-bottom-color: #e8dcc8;">
                <h5 class="modal-title fw-bold" style="color: #5a3e1b;">
                    <i class="fas fa-file-image me-2" style="color: #DAA520;"></i>
                    Preview Bukti Pembayaran
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Bukti Pembayaran" style="max-width: 100%; max-height: 400px; border-radius: 10px;">
                <p id="modalInfo" class="mt-3 text-muted small"></p>
            </div>
            <div class="modal-footer" style="border-top-color: #e8dcc8;">
                <a id="downloadLink" href="#" target="_blank" class="btn btn-sm rounded-pill" style="background: #DAA520; color: white;">
                    <i class="fas fa-download me-1"></i> Lihat
                </a>
                <button type="button" class="btn btn-sm rounded-pill btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function updateTime() {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    document.getElementById('timeDisplay').textContent = hours + ':' + minutes;
}
updateTime();
setInterval(updateTime, 60000);

function showImageModal(imgSrc, pesananId, namaUser) {
    document.getElementById('modalImage').src = imgSrc;
    document.getElementById('modalInfo').textContent = pesananId + ' - ' + namaUser;
    document.getElementById('downloadLink').href = imgSrc;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>
</body>
</html>