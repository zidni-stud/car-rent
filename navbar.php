<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <span class="fs-4 me-2">🚗</span>
      <strong>INDOMAX <span class="text-info">RENTAL</span></strong>
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link px-3" href="index.php">
            <i class="bi bi-speedometer2 me-1"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3" href="mobil.php">
            <i class="bi bi-car-front me-1"></i> Mobil
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3" href="supir.php">
             <i class="bi bi-person-badge me-1"></i> Supir
         </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3" href="pelanggan.php">
            <i class="bi bi-people me-1"></i> Pelanggan
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3" href="transaksi.php">
            <i class="bi bi-card-list me-1"></i> Transaksi
          </a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-info fw-bold px-3" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-wallet2 me-1"></i> Akuntansi
          </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow-lg border-0 mt-2" aria-labelledby="navbarDropdown">
            <li><h6 class="dropdown-header text-uppercase small opacity-75">Kas & Pembayaran</h6></li>
            <li>
                <a class="dropdown-item py-2" href="pembayaran.php">
                    <i class="bi bi-plus-circle-fill me-2 text-success"></i>Input Pembayaran
                </a>
            </li>
            <li>
                <a class="dropdown-item py-2" href="riwayat_pembayaran.php">
                    <i class="bi bi-clock-history me-2 text-warning"></i>Riwayat Pembayaran
                </a>
            </li>
            
            <li><hr class="dropdown-divider opacity-25"></li>
            
            <li><h6 class="dropdown-header text-uppercase small opacity-75">Laporan Keuangan</h6></li>
            <li>
                <a class="dropdown-item py-2" href="jurnal_umum.php">
                    <i class="bi bi-journal-check me-2 text-info"></i>Jurnal Umum
                </a>
            </li>
            <li>
                <a class="dropdown-item py-2" href="jurnal_detail.php">
                    <i class="bi bi-search-heart me-2 text-info"></i>Detail Jurnal
                </a>
            </li>
            
            <li><hr class="dropdown-divider opacity-25"></li>
            
            <li><h6 class="dropdown-header text-uppercase small opacity-75">Dokumen</h6></li>
            <li>
                <a class="dropdown-item py-2" href="cetak_kwitansi.php">
                    <i class="bi bi-printer-fill me-2 text-danger"></i>Cetak Invoice / Kwitansi
                </a>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    /* Sedikit sentuhan agar navbar terlihat lebih profesional */
    .nav-link:hover {
        color: #0dcaf0 !important;
        transition: 0.3s;
    }
    .dropdown-item:hover {
        background-color: #2c3034 !important;
    }
    .dropdown-menu {
        border-radius: 12px;
    }
</style>