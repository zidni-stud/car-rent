<?php 
include 'navbar.php'; 
include 'koneksi.php'; 
?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-4 bg-primary text-white">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold mb-0"><i class="bi bi-wallet2"></i> Riwayat Pembayaran</h3>
                        <p class="mb-0 opacity-75">Log masuk keuangan PT INDOMAX</p>
                    </div>
                    <?php 
                    $query_total = mysqli_query($conn, "SELECT SUM(jumlah_bayar) as total FROM pembayaran");
                    $res_total = mysqli_fetch_assoc($query_total);
                    $total_masuk = $res_total['total'] ?? 0;
                    ?>
                    <div class="text-end">
                        <small class="d-block opacity-75">Total Kas Masuk</small>
                        <h2 class="fw-bold mb-0">Rp <?php echo number_format($total_masuk, 0, ',', '.'); ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">Daftar Transaksi Masuk</h5>
                <a href="pembayaran.php" class="btn btn-primary btn-sm rounded-3">
                    <i class="bi bi-plus-lg"></i> Input Baru
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID Bayar</th>
                            <th>Info Transaksi</th>
                            <th>Tanggal Bayar</th>
                            <th>Metode</th>
                            <th>Jumlah Bayar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT p.*, pl.nama 
                                FROM pembayaran p
                                JOIN transaksi_sewa t ON p.id_sewa = t.id_sewa
                                JOIN pelanggan pl ON t.id_pelanggan = pl.id_pelanggan
                                ORDER BY p.id_pembayaran DESC";
                        
                        $query = mysqli_query($conn, $sql);
                        
                        if ($query && mysqli_num_rows($query) > 0) {
                            while($d = mysqli_fetch_array($query)){
                                $metode_badge = ($d['metode_pembayaran'] == 'Transfer') ? 'bg-info text-dark' : 'bg-secondary text-white';
                        ?>
                        <tr>
                            <td class="ps-4 text-muted small">#PYM-<?php echo $d['id_pembayaran']; ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo $d['nama']; ?></div>
                                <small class="text-muted">ID Sewa: #SRV-<?php echo $d['id_sewa']; ?></small>
                            </td>
                            <td><?php echo date('d M Y', strtotime($d['tanggal_bayar'])); ?></td>
                            <td>
                                <span class="badge <?php echo $metode_badge; ?> rounded-pill px-3">
                                    <?php echo $d['metode_pembayaran']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-success">
                                    Rp <?php echo number_format($d['jumlah_bayar'], 0, ',', '.'); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="cetak_kwitansi.php?id=<?php echo $d['id_pembayaran']; ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                    <i class="bi bi-printer"></i> Kwitansi
                                </a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                            // PERBAIKAN TANDA PETIK DI SINI
                            echo "<tr><td colspan='6' class='text-center py-5 text-muted'>
                                    <i class='bi bi-inbox fs-1 d-block mb-2'></i>
                                    Belum ada data pembayaran masuk.
                                  </td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white text-center py-3">
            <small class="text-muted">Menampilkan semua riwayat pembayaran PT INDOMAX</small>
        </div>
    </div>
</div>