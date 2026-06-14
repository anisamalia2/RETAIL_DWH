<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];
    $timestamp = strtotime($tanggal);
    
    $tahun = date('Y', $timestamp);
    $bulan = date('m', $timestamp);
    
    $bulan_array = ['1'=>'Januari','2'=>'Februari','3'=>'Maret','4'=>'April','5'=>'Mei','6'=>'Juni','7'=>'Juli','8'=>'Agustus','9'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
    $bulan_nama = $bulan_array[(int)$bulan];
    $kuartal = ceil($bulan / 3);

    $cek = mysqli_query($conn, "SELECT * FROM dim_waktu WHERE tanggal='$tanggal'");
    if(mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Tanggal sudah ada di database!');</script>";
    } else {
        mysqli_query($conn, "INSERT INTO dim_waktu (tanggal, tahun, bulan, bulan_nama, kuartal) VALUES ('$tanggal', '$tahun', '$bulan', '$bulan_nama', '$kuartal')");
        header("Location: dim_waktu.php");
    }
}

$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
$query_total = mysqli_query($conn, "SELECT id_waktu FROM dim_waktu");
$jumlah_data = mysqli_num_rows($query_total);
$total_halaman = ceil($jumlah_data / $batas);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Waktu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> 
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;} 
        .card { border-radius: 12px; border: none; margin-bottom: 24px;} 
        .pagination-modern .page-link { border: none; color: #495057; border-radius: 8px; margin: 0 4px; font-weight: 500; transition: all 0.2s; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; }
        .pagination-modern .page-item.active .page-link { background-color: #0d6efd; color: #fff; box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3); }
        .pagination-modern .page-link:hover:not(.disabled):not(.active) { background-color: #e2e6ea; color: #0d6efd; transform: translateY(-1px); }
        .pagination-modern .page-item.disabled .page-link { color: #adb5bd; background-color: transparent; cursor: not-allowed; }
        .navbar-custom { transition: transform 0.4s ease-in-out, padding 0.3s ease-in-out; padding-top: 1rem; padding-bottom: 1rem; }
        .navbar-custom.nav-hidden { transform: translateY(-100%); }
        .navbar-custom.scrolled { padding-top: 0.6rem; padding-bottom: 0.6rem; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-chart-line me-2"></i>DW Retail</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="dim_pelanggan.php">Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link" href="dim_produk.php">Produk</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="dim_waktu.php">Waktu</a></li>
                    <li class="nav-item"><a class="nav-link" href="transaksi.php">Tabel Fakta</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container d-flex flex-column" style="padding-top: 100px; padding-bottom: 60px; min-height: 100vh;">
        <div class="flex-grow-1">
            <div class="alert alert-warning alert-dismissible fade show shadow-sm text-dark border-0" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <strong>Perhatian:</strong> Pastikan Anda telah menambahkan (Generate) Data Waktu di sini sebelum melakukan input Transaksi baru.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
                <h4 class="fw-bold text-secondary m-0">Data Waktu</h4>
                <button class="btn btn-info text-white rounded-pill shadow-sm fw-bold px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-calendar-plus me-2"></i> Generate Hari Baru
                </button>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle m-0" style="table-layout: fixed; width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 15%;">ID Waktu</th>
                                <th style="width: 25%;">Tanggal</th>
                                <th style="width: 25%;">Bulan</th>
                                <th style="width: 15%;">Tahun</th>
                                <th style="width: 20%;">Kuartal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $waktu = mysqli_query($conn, "SELECT * FROM dim_waktu ORDER BY tanggal DESC LIMIT $halaman_awal, $batas");
                            while($w = mysqli_fetch_assoc($waktu)): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-muted">#<?= $w['id_waktu'] ?></td>
                                <td class="fw-medium text-truncate"><i class="far fa-calendar-alt text-info me-2"></i><?= $w['tanggal'] ?></td>
                                <td class="text-truncate"><?= $w['bulan_nama'] ?></td>
                                <td><span class="badge bg-secondary"><?= $w['tahun'] ?></span></td>
                                <td><span class="badge bg-dark">Q<?= $w['kuartal'] ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if($jumlah_data > 0): ?>
            <div class="d-flex flex-column align-items-center mt-4">
                <?php if($total_halaman > 1): ?>
                <nav>
                    <ul class="pagination pagination-modern mb-2">
                        <li class="page-item <?= ($halaman <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= ($halaman <= 1) ? '#' : '?halaman='.($halaman - 1) ?>"><i class="fas fa-chevron-left"></i></a>
                        </li>
                        
                        <?php
                        $start_page = max(1, $halaman - 1);
                        $end_page = min($total_halaman, $halaman + 1);

                        if ($start_page > 1) {
                            echo '<li class="page-item"><a class="page-link" href="?halaman=1">1</a></li>';
                            if ($start_page > 2) {
                                echo '<li class="page-item disabled"><a class="page-link">...</a></li>';
                            }
                        }

                        for ($x = $start_page; $x <= $end_page; $x++) {
                            $active = ($halaman == $x) ? 'active' : '';
                            echo '<li class="page-item ' . $active . '"><a class="page-link" href="?halaman=' . $x . '">' . $x . '</a></li>';
                        }

                        if ($end_page < $total_halaman) {
                            if ($end_page < $total_halaman - 1) {
                                echo '<li class="page-item disabled"><a class="page-link">...</a></li>';
                            }
                            echo '<li class="page-item"><a class="page-link" href="?halaman=' . $total_halaman . '">' . $total_halaman . '</a></li>';
                        }
                        ?>

                        <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= ($halaman >= $total_halaman) ? '#' : '?halaman='.($halaman + 1) ?>"><i class="fas fa-chevron-right"></i></a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>
                <div class="text-muted small fw-bold">
                    <?= $halaman_awal + 1 ?> - <?= min($halaman_awal + $batas, $jumlah_data) ?> dari total <?= $jumlah_data ?> data yang ada
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-info text-white border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-calendar-day me-2"></i>Tambah Hari Operasional</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Pilih Tanggal</label>
                            <input type="date" name="tanggal" class="form-control form-control-lg" required>
                            <small class="text-muted mt-2 d-block">*Sistem otomatis mengekstrak Bulan, Tahun, dan Kuartal</small>
                        </div>
                        <button type="submit" name="simpan" class="btn btn-info text-white w-100 rounded-pill fw-bold">Simpan Hari</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let lastScrollTop = 0;
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-custom');
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            if (scrollTop > 50) navbar.classList.add('scrolled'); else navbar.classList.remove('scrolled');
            if (scrollTop > lastScrollTop && scrollTop > 100) navbar.classList.add('nav-hidden'); else navbar.classList.remove('nav-hidden');
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; 
        });
    </script>
</body>
</html>