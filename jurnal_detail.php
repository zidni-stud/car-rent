<?php 
include 'navbar.php'; 
include 'koneksi.php'; 

// 1. Cek apakah ada ID yang dikirim melalui URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_sumber = mysqli_real_escape_string($conn, $_GET['id']); // Tambahkan pengaman SQL Injection
} else {
    // Jika tidak ada ID, arahkan kembali ke jurnal umum atau beri pesan
    echo "<div class='container mt-5'><div class='alert alert-danger rounded-4 border-0 shadow-sm'>Pilih data jurnal terlebih dahulu dari halaman Jurnal Umum.</div></div>";
    exit;
}

// 2. Query Detail Jurnal
// Menampilkan baris Debit di atas baru disusul baris Kredit agar sesuai standar penjurnalan
$sql_d = "SELECT * FROM jurnal WHERE id_sumber = '$id_sumber' ORDER BY Debit DESC, id_jurnal ASC";
$res_d = mysqli_query($conn, $sql_d);

// Cek jika query gagal karena kolom tidak ditemukan
if (!$res_d) {
    die("<div class='container mt-5'><div class='alert alert-warning rounded-4 border-0 shadow-sm'>Terjadi kesalahan database: " . mysqli_error($conn) . "</div></div>");
}
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Detail Jurnal</h3>
        <a href="jurnal_umum.php" class="btn btn-outline-secondary rounded-3 btn-sm px-3">← Kembali</a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0"> <table class="table table-bordered mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Kode Akun</th>
                        <th>Keterangan</th>
                        <th>Debit</th>
                        <th>Kredit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($res_d) > 0) {
                        while($d = mysqli_fetch_assoc($res_d)){ 
                            // PERBAIKAN: Deteksi indentasi teks visual untuk baris Kredit
                            $indent = ($d['Kredit'] > 0) ? 'ps-5 text-muted' : 'fw-bold';
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $d['kode_akun']; ?></td>
                        <td class="<?php echo $indent; ?>"><?php echo $d['keterangan']; ?></td>
                        
                        <td class="text-end text-success">
                            <?php echo ($d['Debit'] > 0) ? 'Rp ' . number_format($d['Debit'], 0, ',', '.') : '-'; ?>
                        </td>
                        
                        <td class="text-end text-danger">
                            <?php echo ($d['Kredit'] > 0) ? 'Rp ' . number_format($d['Kredit'], 0, ',', '.') : '-'; ?>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center p-4 text-muted'>Data detail entri jurnal tidak ditemukan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>