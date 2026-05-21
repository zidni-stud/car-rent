<?php 
include 'navbar.php'; 
include 'koneksi.php'; 

/**
 * Catatan untuk Database Anda:
 * Berdasarkan struktur yang Anda tunjukkan:
 * - Nama kolom gambar adalah 'Gambar' (G Kapital)
 * - Ada kolom 'nopol' untuk nomor polisi
 * - Tarif menggunakan tipe data decimal
 */
?>

<div class="container mt-5">
    <!-- Bagian Header & Statistik -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold"><i class="bi bi-car-front-fill text-primary"></i> Daftar Armada Mobil</h2>
            <p class="text-muted">Pilih armada terbaik untuk perjalanan Anda bersama PT INDOMAX</p>
        </div>
        <div class="col-md-4 text-md-end">
            <?php 
                // Mengambil total unit dengan query yang efisien
                $sql_count = "SELECT COUNT(*) as total FROM mobil";
                $res_count = mysqli_query($conn, $sql_count);
                $data_count = mysqli_fetch_assoc($res_count);
            ?>
            <span class="badge bg-info p-2 text-dark shadow-sm">
                <i class="bi bi-collection-fill"></i> Total: <?php echo $data_count['total']; ?> Unit
            </span>
        </div>
    </div>

    <!-- Bagian Grid Mobil -->
    <div class="row">
        <?php
        // Query untuk mengambil semua data mobil
        $query = mysqli_query($conn, "SELECT * FROM mobil");
        
        if (mysqli_num_rows($query) > 0) {
            while($row = mysqli_fetch_array($query)) {
                // Menentukan warna badge berdasarkan status
                $status_class = ($row['status_mobil'] == 'tersedia') ? 'bg-success' : 'bg-danger';
                $status_text = ucfirst($row['status_mobil']);
                
                // Menangani Gambar (Menggunakan index 'Gambar' sesuai database Anda)
                $nama_file = $row['Gambar']; 
                $path_gambar = "IMG/" . $nama_file;
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden hover-card">
                
                <!-- 1. VISUAL GAMBAR -->
                <div class="position-relative overflow-hidden bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                    <!-- Badge Status Melayang -->
                    <div class="position-absolute top-0 end-0 m-3" style="z-index: 2;">
                        <span class="badge <?php echo $status_class; ?> shadow-sm px-3 py-2 rounded-pill">
                            <?php echo $status_text; ?>
                        </span>
                    </div>

                    <?php if (!empty($nama_file) && file_exists($path_gambar)): ?>
                        <img src="<?php echo $path_gambar; ?>" 
                             class="img-fluid w-100 h-100" 
                             style="object-fit: cover;" 
                             alt="<?php echo $row['merk']; ?>"
                             loading="lazy">
                    <?php else: ?>
                        <div class="text-center text-secondary">
                            <i class="bi bi-image display-1"></i>
                            <p class="small mb-0">Foto tidak tersedia</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 2. DETAIL MOBIL -->
                <div class="card-body d-flex flex-column">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="card-title fw-bold mb-1"><?php echo $row['merk']; ?></h5>
                            <small class="badge bg-light text-dark border"><?php echo $row['nopol']; ?></small>
                        </div>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-tag-fill me-1"></i> <?php echo $row['jenis']; ?> • <?php echo $row['kode_mobil']; ?>
                        </p>
                    </div>
                    
                    <!-- Bagian Harga & Tombol (Selalu di bawah) -->
                    <div class="mt-auto pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.7rem;">TARIF HARIAN</small>
                                <span class="text-primary fw-bold fs-4">Rp <?php echo number_format($row['tarif_per_hari'], 0, ',', '.'); ?></span>
                            </div>
                            
                            <?php if($row['status_mobil'] == 'tersedia'): ?>
                                <a href="transaksi.php?kode=<?php echo $row['kode_mobil']; ?>" class="btn btn-primary rounded-pill px-4 fw-bold">Sewa</a>
                            <?php else: ?>
                                <button class="btn btn-secondary rounded-pill px-4" disabled>Booked</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <?php 
            } 
        } else {
            // Tampilan jika data kosong
            echo '
            <div class="col-12 text-center my-5 py-5">
                <i class="bi bi-inboxes text-muted display-1"></i>
                <h4 class="mt-3 text-muted">Belum ada armada yang terdaftar di sistem.</h4>
            </div>';
        }
        ?>
    </div>
</div>

<style>
    /* Mengatur efek kartu saat disentuh kursor */
    .hover-card {
        transition: all 0.3s cubic-bezier(.25,.8,.25,1);
    }
    .hover-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }
    
    /* Animasi zoom gambar saat card di-hover */
    .hover-card:hover img {
        transform: scale(1.08);
        transition: transform 0.6s ease;
    }

    .card-title {
        color: #2d3436;
        font-size: 1.15rem;
    }

    .bg-info {
        background-color: #e3f2fd !important;
        border: 1px solid #bbdefb;
    }
</style>