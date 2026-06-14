<?php
include 'koneksi.php';

// Fitur Hapus
if(isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM fact_penjualan WHERE id_penjualan='$_GET[hapus]'");
    echo "<script>window.location='transaksi.php';</script>";
}

// Fitur Tambah
if (isset($_POST['simpan'])) {
    $id_produk = $_POST['id_produk'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal_input = $_POST['tanggal_input']; 
    $jumlah = $_POST['jumlah'];
    $harga_satuan = $_POST['harga_satuan'];
    $total_harga = $_POST['total_harga'];

    $cek_waktu = mysqli_query($conn, "SELECT id_waktu FROM dim_waktu WHERE tanggal = '$tanggal_input'");
    if (mysqli_num_rows($cek_waktu) > 0) {
        $id_waktu = mysqli_fetch_assoc($cek_waktu)['id_waktu'];
        mysqli_query($conn, "INSERT INTO fact_penjualan (id_produk, id_pelanggan, id_waktu, jumlah, harga_satuan, total_harga) 
                             VALUES ('$id_produk', '$id_pelanggan', '$id_waktu', '$jumlah', '$harga_satuan', '$total_harga')");
        echo "<script>window.location='transaksi.php';</script>";
    } else {
        echo "<script>alert('GAGAL! Tanggal {$tanggal_input} belum terdaftar di Data Waktu. Silakan tambahkan dulu di Menu Waktu.');</script>";
    }
}

// Fitur Edit (Update)
if (isset($_POST['edit'])) {
    $id_penjualan = $_POST['id_penjualan'];
    $id_produk = $_POST['id_produk'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal_input = $_POST['tanggal_input']; 
    $jumlah = $_POST['jumlah'];
    $harga_satuan = $_POST['harga_satuan'];
    $total_harga = $_POST['total_harga'];

    $cek_waktu = mysqli_query($conn, "SELECT id_waktu FROM dim_waktu WHERE tanggal = '$tanggal_input'");
    if (mysqli_num_rows($cek_waktu) > 0) {
        $id_waktu = mysqli_fetch_assoc($cek_waktu)['id_waktu'];
        mysqli_query($conn, "UPDATE fact_penjualan SET id_produk='$id_produk', id_pelanggan='$id_pelanggan', id_waktu='$id_waktu', jumlah='$jumlah', harga_satuan='$harga_satuan', total_harga='$total_harga' WHERE id_penjualan='$id_penjualan'");
        echo "<script>window.location='transaksi.php';</script>";
    } else {
        echo "<script>alert('GAGAL! Tanggal {$tanggal_input} belum terdaftar di Data Waktu. Silakan tambahkan dulu di Menu Waktu.');</script>";
    }
}

$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
$query_total = mysqli_query($conn, "SELECT id_penjualan FROM fact_penjualan");
$jumlah_data = mysqli_num_rows($query_total);
$total_halaman = ceil($jumlah_data / $batas);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tabel Fakta Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style> 
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;} 
        .card { border-radius: 12px; border: none; margin-bottom: 24px;} 
        
        .select2-container .select2-selection--single { height: 42px; padding-top: 6px; border: 1px solid #ced4da; border-radius: 0.5rem; }
        .select2-dropdown { border-radius: 0.5rem; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15); border: 1px solid #dee2e6; }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: #0d6efd; border-radius: 0.25rem; }
        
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
                    <li class="nav-item"><a class="nav-link" href="dim_waktu.php">Waktu</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="transaksi.php">Tabel Fakta</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container d-flex flex-column" style="padding-top: 100px; padding-bottom: 60px; min-height: 100vh;">
        <div class="flex-grow-1">
            <div class="alert alert-warning alert-dismissible fade show shadow-sm text-dark border-0" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> Pastikan tanggal yang diinput sudah didaftarkan pada menu <strong>Data Waktu</strong>.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
                <h4 class="fw-bold text-secondary m-0">Data Transaksi Penjualan</h4>
                <button class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-plus me-2"></i> Tambah Transaksi
                </button>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle m-0" style="table-layout: fixed; width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 15%;">Tanggal</th>
                                <th style="width: 25%;">Pelanggan</th>
                                <th style="width: 25%;">Produk</th>
                                <th class="text-center" style="width: 10%;">Qty</th>
                                <th style="width: 15%;">Total Harga</th>
                                <th class="text-center" style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $fakta = mysqli_query($conn, "SELECT f.*, w.tanggal, p.nama_produk, pl.nama_pelanggan 
                                                          FROM fact_penjualan f 
                                                          JOIN dim_waktu w ON f.id_waktu = w.id_waktu
                                                          JOIN dim_produk p ON f.id_produk = p.id_produk
                                                          JOIN dim_pelanggan pl ON f.id_pelanggan = pl.id_pelanggan
                                                          ORDER BY f.id_penjualan DESC LIMIT $halaman_awal, $batas");
                            while($row = mysqli_fetch_assoc($fakta)): ?>
                            <tr>
                                <td class="ps-4 text-truncate"><i class="far fa-calendar-alt text-muted me-2"></i><?= $row['tanggal'] ?></td>
                                <td class="fw-medium text-dark text-truncate"><?= $row['nama_pelanggan'] ?></td>
                                <td class="text-truncate"><?= $row['nama_produk'] ?></td>
                                <td class="text-center"><span class="badge bg-secondary"><?= $row['jumlah'] ?></span></td>
                                <td class="fw-bold text-success text-truncate">Rp <?= number_format($row['total_harga'],0,',','.') ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light text-primary rounded-circle me-1" data-bs-toggle="modal" data-bs-target="#modalEdit"
                                        data-id="<?= $row['id_penjualan'] ?>" data-tgl="<?= $row['tanggal'] ?>" 
                                        data-pelanggan="<?= $row['id_pelanggan'] ?>" data-produk="<?= $row['id_produk'] ?>"
                                        data-qty="<?= $row['jumlah'] ?>" data-harga="<?= $row['harga_satuan'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="hapusData('<?= $row['id_penjualan'] ?>')" class="btn btn-sm btn-light text-danger rounded-circle"><i class="fas fa-trash"></i></button>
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
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-cart-plus me-2"></i>Transaksi Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tanggal Transaksi</label>
                            <input type="date" name="tanggal_input" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold w-100">Cari Pelanggan</label>
                            <select name="id_pelanggan" class="form-select select2-search" style="width:100%" required>
                                <option value="">-- Ketik Nama Pelanggan --</option>
                                <?php
                                $plg = mysqli_query($conn, "SELECT * FROM dim_pelanggan");
                                while($p = mysqli_fetch_assoc($plg)) echo "<option value='{$p['id_pelanggan']}'>{$p['nama_pelanggan']} ({$p['kota']})</option>";
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold w-100">Cari Produk</label>
                            <select name="id_produk" id="produk" class="form-select select2-search" style="width:100%" onchange="hitungOtomatis()" required>
                                <option value="" data-harga="0">-- Ketik Nama Produk --</option>
                                <?php
                                $prd = mysqli_query($conn, "SELECT * FROM dim_produk");
                                while($p = mysqli_fetch_assoc($prd)) echo "<option value='{$p['id_produk']}' data-harga='{$p['harga']}'>{$p['nama_produk']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Qty</label>
                                <input type="number" name="jumlah" id="jumlah" class="form-control" value="1" min="1" oninput="hitungOtomatis()" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Harga Satuan</label>
                                <input type="number" name="harga_satuan" id="harga_satuan" class="form-control bg-light" readonly>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-danger">Total Harga</label>
                            <input type="number" name="total_harga" id="total_harga" class="form-control text-danger fw-bold bg-light" readonly>
                        </div>
                        <button type="submit" name="simpan" class="btn btn-primary w-100 rounded-pill fw-bold">Simpan Transaksi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning text-dark border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form method="POST">
                        <input type="hidden" name="id_penjualan" id="edit_id">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tanggal Transaksi</label>
                            <input type="date" name="tanggal_input" id="edit_tgl" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold w-100">Ubah Pelanggan</label>
                            <select name="id_pelanggan" id="edit_pelanggan" class="form-select select2-search-edit" style="width:100%" required>
                                <option value="">-- Ketik Nama Pelanggan --</option>
                                <?php
                                $plg2 = mysqli_query($conn, "SELECT * FROM dim_pelanggan");
                                while($p2 = mysqli_fetch_assoc($plg2)) echo "<option value='{$p2['id_pelanggan']}'>{$p2['nama_pelanggan']} ({$p2['kota']})</option>";
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold w-100">Ubah Produk</label>
                            <select name="id_produk" id="edit_produk" class="form-select select2-search-edit" style="width:100%" onchange="hitungOtomatisEdit()" required>
                                <option value="" data-harga="0">-- Ketik Nama Produk --</option>
                                <?php
                                $prd2 = mysqli_query($conn, "SELECT * FROM dim_produk");
                                while($p2 = mysqli_fetch_assoc($prd2)) echo "<option value='{$p2['id_produk']}' data-harga='{$p2['harga']}'>{$p2['nama_produk']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Qty</label>
                                <input type="number" name="jumlah" id="edit_jumlah" class="form-control" min="1" oninput="hitungOtomatisEdit()" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Harga Satuan</label>
                                <input type="number" name="harga_satuan" id="edit_harga_satuan" class="form-control bg-light" readonly>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-danger">Total Harga</label>
                            <input type="number" name="total_harga" id="edit_total_harga" class="form-control text-danger fw-bold bg-light" readonly>
                        </div>
                        <button type="submit" name="edit" class="btn btn-warning w-100 rounded-pill fw-bold">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('.select2-search').select2({ dropdownParent: $('#modalTambah') });
            $('.select2-search-edit').select2({ dropdownParent: $('#modalEdit') });
        });

        const modalEdit = document.getElementById('modalEdit');
        if (modalEdit) {
            modalEdit.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                document.getElementById('edit_id').value = button.getAttribute('data-id');
                document.getElementById('edit_tgl').value = button.getAttribute('data-tgl');
                document.getElementById('edit_jumlah').value = button.getAttribute('data-qty');
                document.getElementById('edit_harga_satuan').value = button.getAttribute('data-harga');
                document.getElementById('edit_total_harga').value = button.getAttribute('data-qty') * button.getAttribute('data-harga');
                
                $('#edit_pelanggan').val(button.getAttribute('data-pelanggan')).trigger('change');
                $('#edit_produk').val(button.getAttribute('data-produk')).trigger('change.select2'); 
            });
        }

        function hitungOtomatis() {
            const select = document.getElementById("produk");
            if(select.selectedIndex === -1) return;
            const harga = select.options[select.selectedIndex].getAttribute("data-harga");
            const qty = document.getElementById("jumlah").value;
            document.getElementById("harga_satuan").value = harga;
            document.getElementById("total_harga").value = harga * qty;
        }

        function hitungOtomatisEdit() {
            const select = document.getElementById("edit_produk");
            if(select.selectedIndex === -1) return;
            const harga = select.options[select.selectedIndex].getAttribute("data-harga");
            const qty = document.getElementById("edit_jumlah").value;
            document.getElementById("edit_harga_satuan").value = harga;
            document.getElementById("edit_total_harga").value = harga * qty;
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
                title: 'Hapus transaksi?', text: "Data tidak bisa dikembalikan!",
                icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) { window.location.href = '?hapus=' + id; }
            })
        }
    </script>
</body>
</html>