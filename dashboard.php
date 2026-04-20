<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Dreams Books</title>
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

        /* ============ TOP NAVBAR - TEMA EMAS/COKLAT ============ */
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

        .navbar-user-info {
            color: #FFFFFF;
        }

        .navbar-user-name {
            font-size: 0.85rem;
            font-weight: 600;
        }

        .navbar-user-role {
            font-size: 0.7rem;
            opacity: 0.9;
        }

        /* ============ SIDEBAR - TEMA EMAS/COKLAT CERAH ============ */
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

        .sidebar-header p {
            font-size: 0.75rem;
            margin: 8px 0 0;
            color: #FFF8DC;
            letter-spacing: 1px;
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

        .menu-item:hover i {
            color: #FFFFFF;
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.25);
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .menu-item.active i {
            color: #FFFFFF;
        }

        .menu-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
            margin: 15px 20px;
        }

        /* ============ MAIN CONTENT ============ */
        .content {
            margin-left: 280px;
            margin-top: 70px;
            padding: 24px;
            min-height: 100vh;
            background: #fef8e7;
        }

        /* Card styles */
        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: none;
            border-radius: 20px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(139, 105, 20, 0.12) !important;
        }

        .table > :not(caption) > * > * {
            border-bottom-color: #f0e4c8;
        }

        .btn-gold {
            background: #DAA520;
            color: white;
            border: none;
            border-radius: 30px;
            padding: 8px 20px;
            font-weight: 500;
        }

        .btn-gold:hover {
            background: #B8860B;
            color: white;
            transform: translateY(-2px);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f0e4c8;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #DAA520;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #B8860B;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                left: -280px;
                transition: left 0.3s;
            }
            .top-navbar {
                left: 0;
            }
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<!-- ============ SIDEBAR ============ -->
<div class="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-book-open"></i>Dreams Books</h3>
    </div>
    <div class="sidebar-menu">
        <a href="dashboard.php" class="menu-item active">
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
        <a href="users.php" class="menu-item">
            <i class="fas fa-users"></i>
            <span>User</span>
        </a>
        <a href="pesanan.php" class="menu-item">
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

<!-- ============ TOP NAVBAR ============ -->
<div class="top-navbar">
    <div class="navbar-brand">
        <i class="fas fa-chalkboard-user me-2"></i>Dashboard <span>Admin</span>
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
            <i class="fas fa-chevron-down d-none d-md-block" style="font-size: 12px;"></i>
        </div>
    </div>
</div>

<!-- ============ MAIN CONTENT ============ -->
<div class="content">

    <div class="d-flex justify-content-between align-items-center mb-4">
    </div>

    <?php
    include "../config/koneksi.php";

    // Ambil data statistik
    $buku = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku"));
    $kategori = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kategori"));
    $user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='user'"));
    $pesanan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesanan"));

    // Total pendapatan
    $result = mysqli_query($conn, "SELECT SUM(total) as total_uang FROM pesanan");
    $row = mysqli_fetch_assoc($result);
    $pendapatan = $row['total_uang'] ?? 0;
    ?>

    <!-- STATISTIK CARD -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #fff 0%, #FFF8E7 100%);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 small text-uppercase fw-semibold" style="color: #B8860B;">Total Buku</p>
                            <h2 class="mb-0 fw-bold" style="color: #5a3e1b;"><?= $buku; ?></h2>
                        </div>
                        <div class="rounded-circle p-3" style="background: #F5E6C8;">
                            <i class="fas fa-book fa-2x" style="color: #DAA520;"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge rounded-pill" style="background: #F5E6C8; color: #B8860B;"><i class="fas fa-database me-1"></i> Total koleksi</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #fff 0%, #FFF8E7 100%);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 small text-uppercase fw-semibold" style="color: #B8860B;">Kategori</p>
                            <h2 class="mb-0 fw-bold" style="color: #5a3e1b;"><?= $kategori; ?></h2>
                        </div>
                        <div class="rounded-circle p-3" style="background: #F5E6C8;">
                            <i class="fas fa-tags fa-2x" style="color: #DAA520;"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge rounded-pill" style="background: #F5E6C8; color: #B8860B;"><i class="fas fa-folder me-1"></i> Kelompok buku</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #fff 0%, #FFF8E7 100%);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 small text-uppercase fw-semibold" style="color: #B8860B;">User</p>
                            <h2 class="mb-0 fw-bold" style="color: #5a3e1b;"><?= $user; ?></h2>
                        </div>
                        <div class="rounded-circle p-3" style="background: #F5E6C8;">
                            <i class="fas fa-users fa-2x" style="color: #DAA520;"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge rounded-pill" style="background: #F5E6C8; color: #B8860B;"><i class="fas fa-user-check me-1"></i> Terdaftar</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #fff 0%, #FFF8E7 100%);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 small text-uppercase fw-semibold" style="color: #B8860B;">Pesanan</p>
                            <h2 class="mb-0 fw-bold" style="color: #5a3e1b;"><?= $pesanan; ?></h2>
                        </div>
                        <div class="rounded-circle p-3" style="background: #F5E6C8;">
                            <i class="fas fa-shopping-cart fa-2x" style="color: #DAA520;"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge rounded-pill" style="background: #F5E6C8; color: #B8860B;"><i class="fas fa-chart-line me-1"></i> Total transaksi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BARIS KEDUA: Total Pendapatan (tanpa statistik status pesanan) -->
    <div class="row g-4 mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #fff 0%, #FFF8E7 100%);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <p class="text-muted mb-1 small text-uppercase fw-semibold" style="color: #B8860B;">Total Pendapatan</p>
                            <h2 class="mb-0 fw-bold" style="color: #DAA520;">Rp <?= number_format($pendapatan,0,',','.'); ?></h2>
                        </div>
                        <div class="rounded-circle p-3" style="background: #F5E6C8;">
                            <i class="fas fa-money-bill-wave fa-2x" style="color: #DAA520;"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span style="color: #5a3e1b;">Target bulan ini</span>
                            <span style="color: #DAA520;">75%</span>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 10px; background: #e8dcc8;">
                            <div class="progress-bar" style="width: 75%; background: #DAA520; border-radius: 10px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PESANAN TERBARU (tanpa kolom Aksi) -->
    <div class="card border-0 shadow-sm rounded-4" style="background: linear-gradient(135deg, #fff 0%, #FFF8E7 100%);">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0" style="color: #5a3e1b;">Pesanan Terbaru</h5>
                    <p class="small mb-0" style="color: #B8860B;">5 pesanan terakhir yang masuk</p>
                </div>
                <button class="btn btn-sm rounded-pill px-3" style="background: #DAA520; color: white; border: none;" onclick="window.location.href='pesanan.php'">
                    Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: #F5E6C8;">
                        <tr>
                            <th class="border-0 py-3 px-4" style="color: #5a3e1b;">No</th>
                            <th class="border-0 py-3" style="color: #5a3e1b;">User</th>
                            <th class="border-0 py-3" style="color: #5a3e1b;">Total</th>
                            <th class="border-0 py-3" style="color: #5a3e1b;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($conn, "
                        SELECT pesanan.*, users.nama 
                        FROM pesanan 
                        JOIN users ON pesanan.user_id = users.id
                        ORDER BY pesanan.id DESC 
                        LIMIT 5
                    ");

                    while($d = mysqli_fetch_assoc($data)){
                        $statusColor = '';
                        $statusBg = '';
                        $statusIcon = 'fa-hourglass-half';
                        
                        if($d['status'] == 'Belum Dibayar'){
                            $statusColor = '#a0522d';
                            $statusBg = '#f5e6c8';
                            $statusIcon = 'fa-hourglass-half';
                        } elseif($d['status'] == 'Sudah Dibayar'){
                            $statusColor = '#B8860B';
                            $statusBg = '#F5E6C8';
                            $statusIcon = 'fa-check-circle';
                        } elseif($d['status'] == 'Ditolak'){
                            $statusColor = '#dc3545';
                            $statusBg = '#f8d7da';
                            $statusIcon = 'fa-times-circle';
                        } else {
                            $statusColor = '#DAA520';
                            $statusBg = '#f5f0e8';
                            $statusIcon = 'fa-clock';
                        }
                    ?>
                        <tr>
                            <td class="px-4">
                                <span class="fw-bold" style="color: #5a3e1b;"><?= $no++; ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle p-2 me-2 d-flex align-items-center justify-content-center" style="background: #F5E6C8; width: 32px; height: 32px;">
                                        <i class="fas fa-user" style="color: #DAA520; font-size: 12px;"></i>
                                    </div>
                                    <span style="color: #5a3e1b;"><?= htmlspecialchars($d['nama']); ?></span>
                                </div>
                            </td>
                            <td class="fw-semibold" style="color: #DAA520;">Rp <?= number_format($d['total'],0,',','.'); ?></td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2" style="background: <?= $statusBg; ?>; color: <?= $statusColor; ?>;">
                                    <i class="fas <?= $statusIcon; ?> me-1"></i>
                                    <?= $d['status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
function detailOrder(id) {
    window.location.href = 'detail_pesanan.php?id=' + id;
}

// Update time display
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    document.getElementById('timeDisplay').textContent = timeString;
}
updateTime();
setInterval(updateTime, 1000);
</script>

</body>
</html>