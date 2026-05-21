<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $id_pelanggan   = $_POST['id_pelanggan'];
    $kode_mobil     = $_POST['kode_mobil'];
    $tanggal_sewa   = $_POST['tanggal_sewa']; // Sesuai nama input di form
    $lama_sewa      = $_POST['lama_sewa'];
    $status_sewa    = "Berjalan"; // Default status

    // Query INSERT sesuai struktur gambar image_2060f5.png
    $query = "INSERT INTO transaksi_sewa (id_pelanggan, kode_mobil, tanggal_sewa, lama_sewa, status_sewa) 
              VALUES ('$id_pelanggan', '$kode_mobil', '$tanggal_sewa', '$lama_sewa', '$status_sewa')";

    if (mysqli_query($conn, $query)) {
        // Jika berhasil, ubah status mobil menjadi 'tidak tersedia'
        mysqli_query($conn, "UPDATE mobil SET status_mobil='tidak tersedia' WHERE kode_mobil='$kode_mobil'");
        
        echo "<script>alert('Transaksi Berhasil!'); window.location='transaksi.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>