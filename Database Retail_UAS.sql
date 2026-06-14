-- Buat Database
CREATE DATABASE retail_db;
USE retail_db;

-- 1. Buat Tabel dim_produk 
CREATE TABLE dim_produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20),
    nama_produk VARCHAR(100),
    kategori VARCHAR(50),
    harga DECIMAL(10,2)
);

-- 2. Buat Tabel dim_pelanggan 
CREATE TABLE dim_pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    kode_pelanggan VARCHAR(20),
    nama_pelanggan VARCHAR(100),
    jenis_kelamin ENUM('L', 'P'),
    kota VARCHAR(50)
);

-- 3. Buat Tabel dim_waktu 
CREATE TABLE dim_waktu (
    id_waktu INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE,
    tahun INT,
    bulan INT,
    bulan_nama VARCHAR(20),
    kuartal INT
);

-- 4. Buat Tabel fact_penjualan 
CREATE TABLE fact_penjualan (
    id_penjualan INT AUTO_INCREMENT PRIMARY KEY,
    id_produk INT,
    id_pelanggan INT,
    id_waktu INT,
    jumlah INT,
    harga_satuan DECIMAL(10,2),
    total_harga DECIMAL(10,2),
    FOREIGN KEY (id_produk) REFERENCES dim_produk(id_produk),
    FOREIGN KEY (id_pelanggan) REFERENCES dim_pelanggan(id_pelanggan),
    FOREIGN KEY (id_waktu) REFERENCES dim_waktu(id_waktu)
);

-- ==========================================
-- POPULASI DATA (INSERT)
-- ==========================================

-- Insert dim_produk (16 Record) - KODE SUDAH DISESUAIKAN BERDASARKAN KATEGORI
INSERT INTO dim_produk (kode_produk, nama_produk, kategori, harga) VALUES
('ELE001', 'Laptop Asus', 'Elektronik', 8500000.00),
('AKS001', 'Mouse Logitech', 'Aksesoris', 150000.00),
('PAK001', 'Kemeja Flannel', 'Pakaian', 250000.00),
('MAK001', 'Kopi Arabica 1Kg', 'Makanan', 120000.00),
('AKS002', 'Keyboard Mechanical', 'Aksesoris', 750000.00),
('ELE002', 'Monitor Samsung 24 Inch', 'Elektronik', 1800000.00),
('PAK002', 'Tas Ransel Polo', 'Pakaian', 350000.00),
('MAK002', 'Mie Instan 1 Dus', 'Makanan', 105000.00),
('AKS003', 'Headset Gaming', 'Aksesoris', 450000.00),
('PAK003', 'Sepatu Sneakers', 'Pakaian', 550000.00),
('ELE003', 'Smartphone Xiaomi', 'Elektronik', 3200000.00),
('MAK003', 'Teh Celup 1 Box', 'Makanan', 25000.00),
('PAK004', 'Jaket Denim', 'Pakaian', 420000.00),
('AKS004', 'Flashdisk 64GB', 'Aksesoris', 85000.00),
('ELE004', 'Smart TV LG 32 Inch', 'Elektronik', 2500000.00),
('MAK004', 'Cokelat Batang', 'Makanan', 35000.00);

-- Insert dim_pelanggan (15 Record)
INSERT INTO dim_pelanggan (kode_pelanggan, nama_pelanggan, jenis_kelamin, kota) VALUES
('PLG001', 'Budi Santoso', 'L', 'Surabaya'),
('PLG002', 'Siti Aisyah', 'P', 'Sidoarjo'),
('PLG003', 'Agus Wijaya', 'L', 'Malang'),
('PLG004', 'Rina Melati', 'P', 'Gresik'),
('PLG005', 'Joko Anwar', 'L', 'Mojokerto'),
('PLG006', 'Dewi Lestari', 'P', 'Surabaya'),
('PLG007', 'Hendra Gunawan', 'L', 'Pasuruan'),
('PLG008', 'Maya Sari', 'P', 'Malang'),
('PLG009', 'Rizky Pratama', 'L', 'Sidoarjo'),
('PLG010', 'Fitriani', 'P', 'Gresik'),
('PLG011', 'Dedi Supriyadi', 'L', 'Probolinggo'),
('PLG012', 'Nisa Sabyan', 'P', 'Surabaya'),
('PLG013', 'Andi Hermawan', 'L', 'Mojokerto'),
('PLG014', 'Lestari Ayu', 'P', 'Pasuruan'),
('PLG015', 'Eko Prasetyo', 'L', 'Malang');

-- Insert dim_waktu (32 Record: Nov 2025 - Jun 2026)
INSERT INTO dim_waktu (tanggal, tahun, bulan, bulan_nama, kuartal) VALUES
('2025-11-02', 2025, 11, 'November', 4),
('2025-11-10', 2025, 11, 'November', 4),
('2025-11-18', 2025, 11, 'November', 4),
('2025-11-25', 2025, 11, 'November', 4),
('2025-12-05', 2025, 12, 'Desember', 4),
('2025-12-12', 2025, 12, 'Desember', 4),
('2025-12-20', 2025, 12, 'Desember', 4),
('2025-12-24', 2025, 12, 'Desember', 4),
('2025-12-28', 2025, 12, 'Desember', 4),
('2026-01-05', 2026, 1, 'Januari', 1),
('2026-01-15', 2026, 1, 'Januari', 1),
('2026-01-22', 2026, 1, 'Januari', 1),
('2026-01-29', 2026, 1, 'Januari', 1),
('2026-02-04', 2026, 2, 'Februari', 1),
('2026-02-14', 2026, 2, 'Februari', 1),
('2026-02-20', 2026, 2, 'Februari', 1),
('2026-02-27', 2026, 2, 'Februari', 1),
('2026-03-03', 2026, 3, 'Maret', 1),
('2026-03-12', 2026, 3, 'Maret', 1),
('2026-03-20', 2026, 3, 'Maret', 1),
('2026-03-28', 2026, 3, 'Maret', 1),
('2026-04-05', 2026, 4, 'April', 2),
('2026-04-10', 2026, 4, 'April', 2),
('2026-04-18', 2026, 4, 'April', 2),
('2026-04-25', 2026, 4, 'April', 2),
('2026-05-02', 2026, 5, 'Mei', 2),
('2026-05-11', 2026, 5, 'Mei', 2),
('2026-05-19', 2026, 5, 'Mei', 2),
('2026-05-26', 2026, 5, 'Mei', 2),
('2026-06-01', 2026, 6, 'Juni', 2),
('2026-06-06', 2026, 6, 'Juni', 2),
('2026-06-10', 2026, 6, 'Juni', 2);

-- Insert fact_penjualan (40 Record)
INSERT INTO fact_penjualan (id_produk, id_pelanggan, id_waktu, jumlah, harga_satuan, total_harga) VALUES
(1, 1, 1, 1, 8500000.00, 8500000.00),
(2, 3, 2, 2, 150000.00, 300000.00),
(8, 5, 3, 5, 105000.00, 525000.00),
(14, 2, 4, 3, 85000.00, 255000.00),
(4, 7, 4, 2, 120000.00, 240000.00),
(1, 4, 5, 2, 8500000.00, 17000000.00),
(6, 6, 5, 1, 1800000.00, 1800000.00),
(11, 8, 6, 1, 3200000.00, 3200000.00),
(3, 9, 7, 4, 250000.00, 1000000.00),
(9, 10, 7, 2, 450000.00, 900000.00),
(10, 11, 8, 1, 550000.00, 550000.00),
(15, 12, 8, 1, 2500000.00, 2500000.00),
(7, 13, 9, 3, 350000.00, 1050000.00),
(16, 14, 9, 10, 35000.00, 350000.00),
(2, 15, 10, 2, 150000.00, 300000.00),
(5, 1, 11, 1, 750000.00, 750000.00),
(12, 2, 12, 5, 25000.00, 125000.00),
(13, 3, 13, 2, 420000.00, 840000.00),
(16, 4, 14, 8, 35000.00, 280000.00),
(7, 5, 15, 1, 350000.00, 350000.00),
(2, 6, 16, 1, 150000.00, 150000.00),
(4, 7, 17, 3, 120000.00, 360000.00),
(1, 8, 18, 1, 8500000.00, 8500000.00),
(8, 9, 19, 10, 105000.00, 1050000.00),
(9, 10, 20, 1, 450000.00, 450000.00),
(14, 11, 21, 5, 85000.00, 425000.00),
(6, 12, 21, 1, 1800000.00, 1800000.00),
(3, 13, 22, 5, 250000.00, 1250000.00),
(10, 14, 23, 2, 550000.00, 1100000.00),
(13, 15, 24, 3, 420000.00, 1260000.00),
(12, 1, 25, 10, 25000.00, 250000.00),
(4, 2, 25, 4, 120000.00, 480000.00),
(11, 3, 26, 1, 3200000.00, 3200000.00),
(15, 4, 27, 1, 2500000.00, 2500000.00),
(2, 5, 28, 3, 150000.00, 450000.00),
(7, 6, 29, 2, 350000.00, 700000.00),
(8, 7, 30, 5, 105000.00, 525000.00),
(14, 8, 31, 2, 85000.00, 170000.00),
(1, 9, 32, 1, 8500000.00, 8500000.00);

-- ==========================================
-- QUERY ANALISIS (SOAL 3)
-- ==========================================

-- 1. Total Penjualan Per Produk 
SELECT 
    p.nama_produk, 
    p.kategori,
    SUM(f.jumlah) AS total_barang_terjual, 
    SUM(f.total_harga) AS total_pendapatan
FROM fact_penjualan f
JOIN dim_produk p ON f.id_produk = p.id_produk
GROUP BY p.id_produk, p.nama_produk, p.kategori
ORDER BY total_pendapatan DESC;

-- 2. Tren Penjualan Per Bulan
SELECT 
    w.tahun,
    w.bulan_nama AS bulan, 
    SUM(f.total_harga) AS total_pendapatan
FROM fact_penjualan f
JOIN dim_waktu w ON f.id_waktu = w.id_waktu
GROUP BY w.tahun, w.bulan, w.bulan_nama
ORDER BY w.tahun ASC, w.bulan ASC;

-- 3. Pelanggan dengan Belanja Tertinggi
SELECT 
    pl.nama_pelanggan, 
    pl.kota,
    COUNT(f.id_penjualan) AS frekuensi_belanja,
    SUM(f.total_harga) AS total_belanja
FROM fact_penjualan f
JOIN dim_pelanggan pl ON f.id_pelanggan = pl.id_pelanggan
GROUP BY pl.id_pelanggan, pl.nama_pelanggan, pl.kota
ORDER BY total_belanja DESC;