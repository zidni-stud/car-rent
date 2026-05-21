<?php 
include 'navbar.php'; 
include 'koneksi.php'; 
?>

<div class="container mt-5">
    <h3 class="mb-4 fw-bold">Jurnal Umum</h3>
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Ref</th>
                        <th>Debit</th>
                        <th>Kredit</th>
                        <th>Aksi</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query data jurnal
                    $sql_j = "SELECT * FROM jurnal ORDER BY tanggal DESC, id_jurnal ASC";
                    $res_j = mysqli_query($conn, $sql_j);
                    
                    while($j = mysqli_fetch_assoc($res_j)){
                        // Menggunakan 'Kredit' (K kapital) sesuai database
                        $indent = ($j['Kredit'] > 0) ? 'ps-5 text-muted' : 'fw-bold';
                    ?>
                    <tr>
                        <td class="text-center"><?php echo date('d/m/Y', strtotime($j['tanggal'])); ?></td>
                        <td class="<?php echo $indent; ?>"><?php echo $j['keterangan']; ?></td>
                        <td class="text-center"><?php echo $j['kode_akun']; ?></td>
                        
                        <td class="text-end">
                            <?php 
                            // Menggunakan 'Debit' (D kapital)
                            echo ($j['Debit'] > 0) ? 'Rp '.number_format($j['Debit'], 0, ',', '.') : '-'; 
                            ?>
                        </td>
                        
                        <td class="text-end">
                            <?php 
                            // Menggunakan 'Kredit' (K kapital)
                            echo ($j['Kredit'] > 0) ? 'Rp '.number_format($j['Kredit'], 0, ',', '.') : '-'; 
                            ?>
                        </td>

                        <td class="text-center">
                            <a href="jurnal_detail.php?id=<?php echo $j['id_sumber']; ?>" class="btn btn-sm btn-primary rounded-3 px-3">
                                Detail
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>