<?php include 'navbar.php'; ?>
<?php include 'koneksi.php'; 
// Mengambil ringkasan data untuk statistik dashboard
$total_mobil = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mobil"));
$total_transaksi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM transaksi_sewa"));
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah_bayar) as total FROM pembayaran"))['total'];
?>

<div class="container mt-5">
    <!-- Header Section -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">🚗 RENTAL MOBIL PT INDOMAX</h1>
        <p class="text-muted">Sistem Informasi Pengelolaan Armada dan Akuntansi Terpadu</p>
    </div>

    <!-- Statistik Cards (Dashboard Style Umum) -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow-sm border-0">
                <div class="card-body">
                    <h5>Total Armada</h5>
                    <h2 class="fw-bold"><?php echo $total_mobil; ?> Unit</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white shadow-sm border-0">
                <div class="card-body">
                    <h5>Transaksi Selesai</h5>
                    <h2 class="fw-bold"><?php echo $total_transaksi; ?> Data</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark shadow-sm border-0">
                <div class="card-body">
                    <h5>Total Pendapatan</h5>
                    <h2 class="fw-bold">Rp <?php echo number_format($total_pendapatan); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Menu Cards -->
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <div class="row text-center">
                        <!-- Menu Transaksi -->
                        <div class="col-md-3">
                            <a href="transaksi.php" class="text-decoration-none text-dark">
                                <div class="p-4 border rounded hover-shadow">
                                    <i class="bi bi-cart-check fs-1 text-primary"></i>
                                    <h5 class="mt-3">Transaksi</h5>
                                </div>
                            </a>
                        </div>
                        <!-- Menu Pembayaran -->
                        <div class="col-md-3">
                            <a href="pembayaran.php" class="text-decoration-none text-dark">
                                <div class="p-4 border rounded hover-shadow">
                                    <i class="bi bi-cash-stack fs-1 text-success"></i>
                                    <h5 class="mt-3">Pembayaran</h5>
                                </div>
                            </a>
                        </div>
                        <!-- Menu Akuntansi (Jurnal) -->
                        <div class="col-md-3">
                            <a href="jurnal_umum.php" class="text-decoration-none text-dark">
                                <div class="p-4 border rounded hover-shadow">
                                    <i class="bi bi-book fs-1 text-info"></i>
                                    <h5 class="mt-3">Jurnal Umum</h5>
                                </div>
                            </a>
                        </div>
                        <!-- Menu Invoice -->
                        <div class="col-md-3">
                            <a href="cetak_kwitansi.php" class="text-decoration-none text-dark">
                                <div class="p-4 border rounded hover-shadow">
                                    <i class="bi bi-file-earmark-text fs-1 text-danger"></i>
                                    <h5 class="mt-3">Invoice</h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-shadow:hover {
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        transition: 0.3s;
        background-color: #f8f9fa;
    }
</style>