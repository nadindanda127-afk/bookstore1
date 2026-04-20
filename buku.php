<?php 
include "../config/koneksi.php";

// ================= TAMBAH =================
if(isset($_POST['tambah'])){
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    $nama_baru = '';

    if($gambar){
        $nama_baru = time().'_'.$gambar;
        move_uploaded_file($tmp, "../upload/".$nama_baru);
    }

    mysqli_query($conn, "INSERT INTO buku 
        (judul, penulis, harga, kategori_id, gambar) 
        VALUES ('$judul','$penulis','$harga','$kategori','$nama_baru')");
    header("Location: buku.php");
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    // hapus gambar juga
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM buku WHERE id='$id'"));
    if($data['gambar']){
        unlink("../upload/".$data['gambar']);
    }

    mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");
    header("Location: buku.php");
}

// ================= AMBIL DATA EDIT =================
$edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'"));
}

// ================= UPDATE =================
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    $gambar = $_FILES['gambar']['name'];

    if($gambar){
        $tmp = $_FILES['gambar']['tmp_name'];
        $nama_baru = time().'_'.$gambar;

        move_uploaded_file($tmp, "../upload/".$nama_baru);

        mysqli_query($conn, "UPDATE buku SET 
            judul='$judul',
            penulis='$penulis',
            harga='$harga',
            kategori_id='$kategori',
            gambar='$nama_baru'
            WHERE id='$id'
        ");
    } else {
        mysqli_query($conn, "UPDATE buku SET 
            judul='$judul',
            penulis='$penulis',
            harga='$harga',
            kategori_id='$kategori'
            WHERE id='$id'
        ");
    }

    header("Location: buku.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Dreams Books</title>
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

        /* Form focus */
        .form-control:focus, .form-select:focus {
            border-color: #DAA520;
            box-shadow: 0 0 0 0.2rem rgba(218, 165, 32, 0.25);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            transition: all 0.2s ease;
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
        <a href="dashboard.php" class="menu-item">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="buku.php" class="menu-item active">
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
        <i class="fas fa-chalkboard-user me-2"></i>Data <span>Buku</span>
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

    <!-- FORM TAMBAH/EDIT BUKU -->
    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: linear-gradient(135deg, #fff 0%, #FFF8E7 100%);">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0" style="color: #5a3e1b;">
                <i class="fas fa-<?= $edit ? 'edit' : 'plus-circle'; ?> me-2" style="color: #DAA520;"></i>
                <?= $edit ? 'Edit Buku' : 'Tambah Buku'; ?>
            </h5>
            <p class="small mb-0" style="color: #B8860B;"><?= $edit ? 'Ubah data buku yang dipilih' : 'Isi form berikut untuk menambahkan buku baru'; ?></p>
        </div>
        <div class="card-body p-4">
            <form method="POST" enctype="multipart/form-data">
                <?php if($edit){ ?>
                    <input type="hidden" name="id" value="<?= $edit['id']; ?>">
                <?php } ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="color: #5a3e1b;">
                            <i class="fas fa-book me-1" style="color: #DAA520;"></i> Judul Buku
                        </label>
                        <input type="text" name="judul" class="form-control rounded-3" 
                               style="border-color: #e8dcc8; background: #fef8e7;"
                               value="<?= $edit['judul'] ?? '' ?>" placeholder="Masukkan judul buku" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="color: #5a3e1b;">
                            <i class="fas fa-user-edit me-1" style="color: #DAA520;"></i> Penulis
                        </label>
                        <input type="text" name="penulis" class="form-control rounded-3"
                               style="border-color: #e8dcc8; background: #fef8e7;"
                               value="<?= $edit['penulis'] ?? '' ?>" placeholder="Masukkan nama penulis" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="color: #5a3e1b;">
                            <i class="fas fa-money-bill-wave me-1" style="color: #DAA520;"></i> Harga
                        </label>
                        <input type="number" name="harga" class="form-control rounded-3"
                               style="border-color: #e8dcc8; background: #fef8e7;"
                               value="<?= $edit['harga'] ?? '' ?>" placeholder="Masukkan harga buku" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="color: #5a3e1b;">
                            <i class="fas fa-tag me-1" style="color: #DAA520;"></i> Kategori
                        </label>
                        <select name="kategori" class="form-select rounded-3" 
                                style="border-color: #e8dcc8; background: #fef8e7;" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php
                            $kat = mysqli_query($conn, "SELECT * FROM kategori");
                            while($k = mysqli_fetch_assoc($kat)){
                                $selected = ($edit && $edit['kategori_id'] == $k['id']) ? 'selected' : '';
                                echo "<option value='".$k['id']."' $selected>".$k['nama_kategori']."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold" style="color: #5a3e1b;">
                            <i class="fas fa-image me-1" style="color: #DAA520;"></i> Gambar Buku
                        </label>
                        <input type="file" name="gambar" class="form-control rounded-3"
                               style="border-color: #e8dcc8; background: #fef8e7;">
                        <small class="text-muted">Format: JPG, PNG, JPEG (Maks 2MB)</small>
                    </div>

                    <?php if($edit && $edit['gambar']){ ?>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #5a3e1b;">Gambar Saat Ini</label>
                            <div>
                                <img src="../upload/<?= $edit['gambar']; ?>" width="100" class="rounded-3 shadow-sm">
                            </div>
                        </div>
                    <?php } ?>

                    <div class="col-12 mt-3">
                        <?php if($edit){ ?>
                            <button type="submit" name="update" class="btn px-4 py-2 rounded-pill" 
                                    style="background: #DAA520; color: white; border: none;">
                                <i class="fas fa-save me-2"></i> Update Buku
                            </button>
                            <a href="buku.php" class="btn px-4 py-2 rounded-pill" 
                               style="background: #e8dcc8; color: #5a3e1b; border: none;">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                        <?php } else { ?>
                            <button type="submit" name="tambah" class="btn px-4 py-2 rounded-pill" 
                                    style="background: #DAA520; color: white; border: none;">
                                <i class="fas fa-save me-2"></i> Simpan Buku
                            </button>
                        <?php } ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL LIST BUKU -->
    <div class="card border-0 shadow-sm rounded-4" style="background: linear-gradient(135deg, #fff 0%, #FFF8E7 100%);">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0" style="color: #5a3e1b;">
                        <i class="fas fa-table-list me-2" style="color: #DAA520;"></i>
                        List Buku
                    </h5>
                    <p class="small mb-0" style="color: #B8860B;">Semua data buku yang tersedia</p>
                </div>
                <button class="btn btn-sm rounded-pill px-3" style="background: #DAA520; color: white; border: none;" onclick="window.location.href='buku.php'">
                    <i class="fas fa-sync-alt me-1"></i> Refresh
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: #F5E6C8;">
                        <tr>
                            <th class="border-0 py-3 px-4" style="color: #5a3e1b; font-weight: 600;">No</th>
                            <th class="border-0 py-3" style="color: #5a3e1b; font-weight: 600;">Gambar</th>
                            <th class="border-0 py-3" style="color: #5a3e1b; font-weight: 600;">Judul</th>
                            <th class="border-0 py-3" style="color: #5a3e1b; font-weight: 600;">Penulis</th>
                            <th class="border-0 py-3" style="color: #5a3e1b; font-weight: 600;">Harga</th>
                            <th class="border-0 py-3" style="color: #5a3e1b; font-weight: 600;">Kategori</th>
                            <th class="border-0 py-3 px-4" style="color: #5a3e1b; font-weight: 600;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($conn, "
                        SELECT buku.*, kategori.nama_kategori 
                        FROM buku 
                        JOIN kategori ON buku.kategori_id = kategori.id
                        ORDER BY buku.id DESC
                    ");

                    if(mysqli_num_rows($data) > 0){
                        while($d = mysqli_fetch_assoc($data)){
                    ?>
                        <tr>
                            <td class="px-4">
                                <span class="fw-bold" style="color: #5a3e1b;"><?= $no++; ?></span>
                            </td>
                            <td>
                                <?php if($d['gambar']){ ?>
                                    <img src="../upload/<?= $d['gambar']; ?>" width="55" height="55" 
                                         style="object-fit: cover; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                <?php } else { ?>
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                         style="background: #F5E6C8; width: 55px; height: 55px;">
                                        <i class="fas fa-book" style="color: #DAA520; font-size: 20px;"></i>
                                    </div>
                                <?php } ?>
                            </td>
                            <td class="fw-semibold" style="color: #5a3e1b;"><?= $d['judul']; ?></td>
                            <td style="color: #5a3e1b;"><?= $d['penulis']; ?></td>
                            <td style="color: #DAA520; font-weight: 600;">Rp <?= number_format($d['harga'],0,',','.'); ?></td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2" style="background: #F5E6C8; color: #B8860B;">
                                    <i class="fas fa-tag me-1"></i> <?= $d['nama_kategori']; ?>
                                </span>
                            </td>
                            <td class="px-4">
                                <a href="?edit=<?= $d['id']; ?>" class="btn btn-sm rounded-circle me-1" 
                                   style="background: #F5E6C8; color: #DAA520; border: none; width: 35px; height: 35px;" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?hapus=<?= $d['id']; ?>" class="btn btn-sm rounded-circle" 
                                   style="background: #F5E6C8; color: #dc3545; border: none; width: 35px; height: 35px;" 
                                   title="Hapus" onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else { 
                    ?>
                        <tr>
                            <td colspan="7" class="text-center py-5" style="color: #B8860B;">
                                <i class="fas fa-book-open fa-3x mb-3 d-block" style="color: #e8dcc8;"></i>
                                Belum ada data buku. Silakan tambah buku baru!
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