<?php
include 'koneksi.php';

// FITUR OLAP (SLICE)
$filter_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$where_kategori = "";
if ($filter_kategori != '') {
    $where_kategori = "WHERE p.kategori = '$filter_kategori'";
}

// Data Kartu Ringkasan (Summary)
$q_summary = mysqli_query($conn, "SELECT SUM(f.total_harga) AS total_rev, SUM(f.jumlah) AS total_item, COUNT(f.id_penjualan) AS total_trx 
                                  FROM fact_penjualan f JOIN dim_produk p ON f.id_produk = p.id_produk $where_kategori");
$summary = mysqli_fetch_assoc($q_summary);
$total_revenue = $summary['total_rev'] ? $summary['total_rev'] : 0;
$total_item = $summary['total_item'] ? $summary['total_item'] : 0;
$total_trx = $summary['total_trx'] ? $summary['total_trx'] : 0;

// Query 1: Total Penjualan Per Produk
$q1 = mysqli_query($conn, "SELECT p.nama_produk, SUM(f.jumlah) AS total_terjual, SUM(f.total_harga) AS total_pendapatan 
       FROM fact_penjualan f JOIN dim_produk p ON f.id_produk = p.id_produk 
       $where_kategori GROUP BY p.id_produk, p.nama_produk ORDER BY total_pendapatan DESC");
$label_produk = []; $data_produk = []; $data_qty = [];
while ($row = mysqli_fetch_assoc($q1)) {
    $label_produk[] = $row['nama_produk'];
    $data_produk[] = $row['total_pendapatan'];
    $data_qty[] = $row['total_terjual']; // Tambahan untuk menyimpan qty per produk
}

// Query 2: Tren Penjualan Per Bulan
$q2 = mysqli_query($conn, "SELECT w.bulan_nama, w.tahun, SUM(f.total_harga) AS total_pendapatan 
       FROM fact_penjualan f JOIN dim_waktu w ON f.id_waktu = w.id_waktu 
       JOIN dim_produk p ON f.id_produk = p.id_produk 
       $where_kategori GROUP BY w.tahun, w.bulan, w.bulan_nama ORDER BY w.tahun ASC, w.bulan ASC");
$label_bulan = []; $data_tren = [];
while ($row = mysqli_fetch_assoc($q2)) {
    $label_bulan[] = $row['bulan_nama'] . ' ' . $row['tahun'];
    $data_tren[] = $row['total_pendapatan'];
}

// Query 3: Pelanggan Tertinggi
$q3 = mysqli_query($conn, "SELECT pl.nama_pelanggan, pl.kota, COUNT(f.id_penjualan) AS jumlah_transaksi, SUM(f.total_harga) AS total_belanja 
       FROM fact_penjualan f JOIN dim_pelanggan pl ON f.id_pelanggan = pl.id_pelanggan 
       JOIN dim_produk p ON f.id_produk = p.id_produk
       $where_kategori GROUP BY pl.id_pelanggan, pl.nama_pelanggan, pl.kota ORDER BY total_belanja DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Analitik DW</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style> 
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; } 
        .card { border-radius: 12px; border: none; }
        .icon-box { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        
        .navbar-custom {
            transition: transform 0.4s ease-in-out, background-color 0.4s ease-in-out, padding 0.4s ease-in-out;
            background-color: transparent !important;
            padding-top: 1.5rem; padding-bottom: 1.5rem; width: 100%;
        }
        .navbar-custom.scrolled {
            background-color: #0d6efd !important;
            padding-top: 0.8rem; padding-bottom: 0.8rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .navbar-custom.nav-hidden { transform: translateY(-100%); }
        .bg-top-gradient {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            height: 250px; width: 100%; position: absolute; top: 0; z-index: -1;
            border-bottom-left-radius: 30px; border-bottom-right-radius: 30px;
        }

        .select-modern-dashboard {
            border-radius: 2rem; padding: 0.6rem 2rem 0.6rem 1.2rem; border: none; background-color: #fff;
            color: #495057; font-weight: 600; box-shadow: 0 4px 6px rgba(0,0,0,0.06); transition: all 0.3s ease;
            appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 1rem center; background-size: 16px 12px;
        }
        .select-modern-dashboard:focus { outline: none; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transform: translateY(-1px); }
    </style>
</head>
<body>

    <div class="bg-top-gradient"></div>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-chart-line me-2"></i>DW Retail</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active fw-bold" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="dim_pelanggan.php">Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link" href="dim_produk.php">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="dim_waktu.php">Waktu</a></li>
                    <li class="nav-item"><a class="nav-link" href="transaksi.php">Tabel Fakta</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 120px; padding-bottom: 60px;">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h3 class="fw-bold text-white m-0"><i class="fas fa-chart-pie me-2"></i>Dashboard</h3>
            <form method="GET" action="index.php" class="d-flex align-items-center">
                <select name="kategori" class="select-modern-dashboard" style="width:220px; cursor:pointer;" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <option value="Elektronik" <?= $filter_kategori == 'Elektronik' ? 'selected' : '' ?>>Elektronik</option>
                    <option value="Aksesoris" <?= $filter_kategori == 'Aksesoris' ? 'selected' : '' ?>>Aksesoris</option>
                    <option value="Pakaian" <?= $filter_kategori == 'Pakaian' ? 'selected' : '' ?>>Pakaian</option>
                    <option value="Makanan" <?= $filter_kategori == 'Makanan' ? 'selected' : '' ?>>Makanan</option>
                </select>
            </form>
        </div>

        <div class="row mb-5">
            <div class="col-md-4">
                <div class="card shadow h-100 border-0">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="icon-box bg-success text-white bg-opacity-75 me-4"><i class="fas fa-wallet"></i></div>
                        <div>
                            <p class="text-muted small fw-bold mb-1">Total Pendapatan</p>
                            <h4 class="fw-bold m-0 text-success">Rp <?= number_format($total_revenue, 0, ',', '.') ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow h-100 border-0">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="icon-box bg-primary text-white bg-opacity-75 me-4"><i class="fas fa-box-open"></i></div>
                        <div>
                            <p class="text-muted small fw-bold mb-1">Item Terjual</p>
                            <h4 class="fw-bold m-0 text-primary"><?= $total_item ?> Unit</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow h-100 border-0">
                    <div class="card-body d-flex align-items-center p-4">
                        <div class="icon-box bg-warning text-dark bg-opacity-75 me-4"><i class="fas fa-receipt"></i></div>
                        <div>
                            <p class="text-muted small fw-bold mb-1">Total Transaksi</p>
                            <h4 class="fw-bold m-0 text-warning"><?= $total_trx ?> Nota</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 pb-0 fw-bold text-secondary">Pendapatan Per Produk</div>
                    <div class="card-body"><canvas id="chartProduk"></canvas></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-4 pb-0 fw-bold text-secondary">Tren Penjualan Bulanan</div>
                    <div class="card-body"><canvas id="chartTren"></canvas></div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-5">
            <div class="card-header bg-white border-0 pt-4 pb-2 fw-bold text-secondary">
                <i class="fas fa-crown text-warning me-2"></i>Top 5 Pelanggan
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle m-0" style="table-layout: fixed; width: 100%;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 8%;">No</th>
                            <th style="width: 32%;">Nama Pelanggan</th>
                            <th style="width: 20%;">Kota</th>
                            <th style="width: 20%; text-align: center;">Jumlah Transaksi</th>
                            <th style="width: 20%;">Total Belanja</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($q3)): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-muted"><?= $no++ ?></td>
                            <td class="fw-medium text-primary text-truncate"><?= $row['nama_pelanggan'] ?></td>
                            <td class="text-truncate"><i class="fas fa-map-marker-alt text-danger me-1"></i> <?= $row['kota'] ?></td>
                            <td style="text-align: center;" class="fw-bold text-dark"><?= $row['jumlah_transaksi'] ?>x Belanja</td>
                            <td class="fw-bold text-success text-truncate">Rp <?= number_format($row['total_belanja'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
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

        // Chart Produk: Menampilkan Pendapatan di grafik, dan Total Terjual di Tooltip (Sesuai Soal)
        new Chart(document.getElementById('chartProduk'), {
            type: 'bar',
            data: { 
                labels: <?= json_encode($label_produk) ?>, 
                datasets: [{ 
                    label: 'Pendapatan (Rp)', 
                    data: <?= json_encode($data_produk) ?>, 
                    backgroundColor: 'rgba(13, 110, 253, 0.7)', 
                    borderRadius: 5,
                    qtyData: <?= json_encode($data_qty) ?> // Array custom untuk qty
                }] 
            },
            options: { 
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            afterLabel: function(context) {
                                return 'Total Terjual: ' + context.dataset.qtyData[context.dataIndex] + ' Unit';
                            }
                        }
                    }
                } 
            }
        });

        new Chart(document.getElementById('chartTren'), {
            type: 'line',
            data: { labels: <?= json_encode($label_bulan) ?>, datasets: [{ label: 'Pendapatan Bulanan (Rp)', data: <?= json_encode($data_tren) ?>, borderColor: '#198754', backgroundColor: 'rgba(25, 135, 84, 0.2)', borderWidth: 2, fill: true, tension: 0.4, pointRadius: 4, pointBackgroundColor: '#198754' }] },
            options: { plugins: { legend: { display: false } } }
        });
    </script>
</body>
</html>