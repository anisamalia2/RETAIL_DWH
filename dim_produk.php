<?php
include 'koneksi.php';

// Fitur Hapus
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $cek_relasi = mysqli_query($conn, "SELECT id_produk FROM fact_penjualan WHERE id_produk='$id'");
    if(mysqli_num_rows($cek_relasi) > 0) {
        echo "<script>alert('GAGAL! Produk ini tidak bisa dihapus karena sudah memiliki riwayat transaksi.'); window.location='dim_produk.php';</script>";
    } else {
        mysqli_query($conn, "DELETE FROM dim_produk WHERE id_produk='$id'");
        echo "<script>window.location='dim_produk.php';</script>";
    }
}

// Fitur Tambah
if(isset($_POST['simpan'])) {
    $nama = $_POST['nama_produk'];
    $kat = $_POST['kategori'];
    $harga = $_POST['harga'];

    $prefix = strtoupper(substr($kat, 0, 3)); 
    $q_kode = mysqli_query($conn, "SELECT MAX(kode_produk) as maks FROM dim_produk WHERE kode_produk LIKE '$prefix%'");
    $data_kode = mysqli_fetch_assoc($q_kode);
    
    if($data_kode['maks'] == null){ $kode_baru = $prefix . "001"; } 
    else { $urutan = (int) substr($data_kode['maks'], 3, 3) + 1; $kode_baru = $prefix . sprintf("%03s", $urutan); }

    mysqli_query($conn, "INSERT INTO dim_produk (kode_produk, nama_produk, kategori, harga) VALUES ('$kode_baru', '$nama', '$kat', '$harga')");
    header("Location: dim_produk.php");
}

// Fitur Edit
if(isset($_POST['edit'])) {
    $id = $_POST['id_produk'];
    $nama = $_POST['nama_produk'];
    $kat = $_POST['kategori'];
    $harga = $_POST['harga'];
    mysqli_query($conn, "UPDATE dim_produk SET nama_produk='$nama', kategori='$kat', harga='$harga' WHERE id_produk='$id'");
    
    $filter_kat = isset($_GET['filter_kat']) ? $_GET['filter_kat'] : '';
    header("Location: dim_produk.php?filter_kat=" . urlencode($filter_kat));
}

$filter_kat = isset($_GET['filter_kat']) ? $_GET['filter_kat'] : '';
$where_kat = $filter_kat ? "WHERE kategori='$filter_kat'" : "";

$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
$query_total = mysqli_query($conn, "SELECT id_produk FROM dim_produk $where_kat");
$jumlah_data = mysqli_num_rows($query_total);
$total_halaman = ceil($jumlah_data / $batas);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style> 
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;} 
        .card { border-radius: 12px; border: none; margin-bottom: 24px;} 
        .pagination-modern .page-link { border: none; color: #495057; border-radius: 8px; margin: 0 4px; font-weight: 500; transition: all 0.2s; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; }
        .pagination-modern .page-item.active .page-link { background-color: #0d6efd; color: #fff; box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3); }
        .pagination-modern .page-link:hover:not(.disabled):not(.active) { background-color: #e2e6ea; color: #0d6efd; transform: translateY(-1px); }
        .pagination-modern .page-item.disabled .page-link { color: #adb5bd; background-color: transparent; cursor: not-allowed; }
        
        .form-select-modern { border-radius: 2rem; padding: 0.5rem 1.2rem; border: 1px solid #ced4da; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .form-select-modern:focus { border-color: #86b7fe; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25); }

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
                    <li class="nav-item"><a class="nav-link active fw-bold" href="dim_produk.php">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="dim_waktu.php">Waktu</a></li>
                    <li class="nav-item"><a class="nav-link" href="transaksi.php">Tabel Fakta</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container d-flex flex-column" style="padding-top: 100px; padding-bottom: 60px; min-height: 100vh;">
        <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <h4 class="fw-bold text-secondary m-0 me-4">Data Produk</h4>
                    <form method="GET" action="dim_produk.php" class="d-flex align-items-center">
                        <select name="filter_kat" class="form-select form-select-modern text-secondary fw-bold" onchange="this.form.submit()" style="width: 200px;">
                            <option value="">Semua Kategori</option>
                            <option value="Elektronik" <?= $filter_kat == 'Elektronik' ? 'selected' : '' ?>>Elektronik</option>
                            <option value="Aksesoris" <?= $filter_kat == 'Aksesoris' ? 'selected' : '' ?>>Aksesoris</option>
                            <option value="Pakaian" <?= $filter_kat == 'Pakaian' ? 'selected' : '' ?>>Pakaian</option>
                            <option value="Makanan" <?= $filter_kat == 'Makanan' ? 'selected' : '' ?>>Makanan</option>
                        </select>
                    </form>
                </div>
                <button class="btn btn-success rounded-pill shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-plus me-2"></i> Tambah Produk
                </button>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle m-0" style="table-layout: fixed; width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 15%;">Kode</th>
                                <th style="width: 35%;">Nama Produk</th>
                                <th style="width: 20%;">Kategori</th>
                                <th style="width: 15%;">Harga</th>
                                <th class="text-center" style="width: 15%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $data = mysqli_query($conn, "SELECT * FROM dim_produk $where_kat ORDER BY id_produk DESC LIMIT $halaman_awal, $batas");
                            while($row = mysqli_fetch_assoc($data)): 
                                $badge_color = 'bg-secondary';
                                if($row['kategori'] == 'Elektronik') $badge_color = 'bg-primary';
                                elseif($row['kategori'] == 'Aksesoris') $badge_color = 'bg-warning text-dark';
                                elseif($row['kategori'] == 'Pakaian') $badge_color = 'bg-success';
                                elseif($row['kategori'] == 'Makanan') $badge_color = 'bg-danger';
                            ?>
                            <tr>
                                <td class="ps-4 fw-bold text-muted"><?= $row['kode_produk'] ?></td>
                                <td class="fw-medium text-truncate"><?= $row['nama_produk'] ?></td>
                                <td><span class="badge <?= $badge_color ?>"><?= $row['kategori'] ?></span></td>
                                <td class="text-truncate">Rp <?= number_format($row['harga'],0,',','.') ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light text-primary rounded-circle me-1" data-bs-toggle="modal" data-bs-target="#modalEdit" 
                                        data-id="<?= $row['id_produk'] ?>" data-kode="<?= $row['kode_produk'] ?>" data-nama="<?= $row['nama_produk'] ?>" 
                                        data-kat="<?= $row['kategori'] ?>" data-harga="<?= $row['harga'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="hapusData('<?= $row['id_produk'] ?>')" class="btn btn-sm btn-light text-danger rounded-circle"><i class="fas fa-trash"></i></button>
                                </td>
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
                    <?php $url_param = "?filter_kat=".urlencode($filter_kat)."&halaman="; ?>
                    <ul class="pagination pagination-modern mb-2">
                        <li class="page-item <?= ($halaman <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= ($halaman <= 1) ? '#' : $url_param.($halaman - 1) ?>"><i class="fas fa-chevron-left"></i></a>
                        </li>
                        
                        <?php
                        $start_page = max(1, $halaman - 1);
                        $end_page = min($total_halaman, $halaman + 1);

                        if ($start_page > 1) {
                            echo '<li class="page-item"><a class="page-link" href="'.$url_param.'1">1</a></li>';
                            if ($start_page > 2) {
                                echo '<li class="page-item disabled"><a class="page-link">...</a></li>';
                            }
                        }

                        for ($x = $start_page; $x <= $end_page; $x++) {
                            $active = ($halaman == $x) ? 'active' : '';
                            echo '<li class="page-item ' . $active . '"><a class="page-link" href="'.$url_param.$x.'">' . $x . '</a></li>';
                        }

                        if ($end_page < $total_halaman) {
                            if ($end_page < $total_halaman - 1) {
                                echo '<li class="page-item disabled"><a class="page-link">...</a></li>';
                            }
                            echo '<li class="page-item"><a class="page-link" href="'.$url_param.$total_halaman.'">' . $total_halaman . '</a></li>';
                        }
                        ?>

                        <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= ($halaman >= $total_halaman) ? '#' : $url_param.($halaman + 1) ?>"><i class="fas fa-chevron-right"></i></a>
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
                <div class="modal-header bg-success text-white border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-box me-2"></i>Produk Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form method="POST">
                        <div class="alert alert-light border small text-muted">
                            <i class="fas fa-info-circle me-1"></i> Kode digenerate otomatis berdasarkan Kategori.
                        </div>
                        <div class="mb-3"><label class="form-label small fw-bold">Nama Produk</label><input type="text" name="nama_produk" class="form-control" required></div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kategori</label>
                            <select name="kategori" class="form-select" style="border-radius: 0.5rem;" required>
                                <option value="Elektronik">Elektronik</option><option value="Aksesoris">Aksesoris</option>
                                <option value="Pakaian">Pakaian</option><option value="Makanan">Makanan</option>
                            </select>
                        </div>
                        <div class="mb-4"><label class="form-label small fw-bold">Harga Satuan (Rp)</label><input type="number" name="harga" class="form-control" required></div>
                        <button type="submit" name="simpan" class="btn btn-success w-100 rounded-pill fw-bold">Simpan Produk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form method="POST">
                        <input type="hidden" name="id_produk" id="edit_id">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kode Produk</label>
                            <input type="text" class="form-control bg-light" id="edit_kode" readonly>
                        </div>
                        <div class="mb-3"><label class="form-label small fw-bold">Nama Produk</label><input type="text" name="nama_produk" id="edit_nama" class="form-control" required></div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kategori</label>
                            <select name="kategori" id="edit_kat" class="form-select" style="border-radius: 0.5rem;" required>
                                <option value="Elektronik">Elektronik</option><option value="Aksesoris">Aksesoris</option>
                                <option value="Pakaian">Pakaian</option><option value="Makanan">Makanan</option>
                            </select>
                        </div>
                        <div class="mb-4"><label class="form-label small fw-bold">Harga Satuan (Rp)</label><input type="number" name="harga" id="edit_harga" class="form-control" required></div>
                        <button type="submit" name="edit" class="btn btn-primary w-100 rounded-pill fw-bold">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modalEdit = document.getElementById('modalEdit');
        if (modalEdit) {
            modalEdit.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                document.getElementById('edit_id').value = button.getAttribute('data-id');
                document.getElementById('edit_kode').value = button.getAttribute('data-kode');
                document.getElementById('edit_nama').value = button.getAttribute('data-nama');
                document.getElementById('edit_kat').value = button.getAttribute('data-kat');
                document.getElementById('edit_harga').value = button.getAttribute('data-harga');
            });
        }

        let lastScrollTop = 0;
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-custom');
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            if (scrollTop > 50) navbar.classList.add('scrolled'); else navbar.classList.remove('scrolled');
            if (scrollTop > lastScrollTop && scrollTop > 100) navbar.classList.add('nav-hidden'); else navbar.classList.remove('nav-hidden');
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; 
        });

        function hapusData(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?', text: "Data produk ini akan dihapus secara permanen!",
                icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) { window.location.href = '?hapus=' + id; }
            })
        }
    </script>
</body>
</html>