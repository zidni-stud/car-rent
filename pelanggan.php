<?php 
include 'navbar.php'; 
include 'koneksi.php'; 

// --- PROSES SIMPAN DATA (Agar jadi satu file lebih praktis) ---
if (isset($_POST['btn_simpan'])) {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $no_ktp  = mysqli_real_escape_string($conn, $_POST['no_ktp']);

    $sql = "INSERT INTO pelanggan (nama, alamat, no_telp, no_ktp) VALUES ('$nama', '$alamat', '$no_telp', '$no_ktp')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data pelanggan berhasil ditambahkan!'); window.location.href='pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h4 class="fw-bold mb-0"><i class="bi bi-people-fill text-primary"></i> Manajemen Pelanggan</h4>
                </div>
                <div class="col text-end">
                    <button class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-person-plus-fill"></i> Tambah Pelanggan
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="tabelPelanggan" class="table table-hover align-middle" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">ID</th>
                            <th>Nama Lengkap</th>
                            <th width="35%">Alamat</th>
                            <th>No. Telp</th>
                            <th>No. KTP</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
                        while($p = mysqli_fetch_array($query)){
                        ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border"><?php echo $p['id_pelanggan']; ?></span></td>
                            <td class="fw-semibold"><?php echo $p['nama']; ?></td>
                            <td class="text-muted small"><?php echo $p['alamat']; ?></td>
                            <td>
                                <a href="https://wa.me/<?php echo $p['no_telp']; ?>" target="_blank" class="text-decoration-none">
                                    <i class="bi bi-whatsapp text-success"></i> <?php echo $p['no_telp']; ?>
                                </a>
                            </td>
                            <td><code><?php echo $p['no_ktp']; ?></code></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-outline-secondary btn-sm border-0" title="Edit"><i class="bi bi-pencil-square"></i></button>
                                    <button class="btn btn-outline-danger btn-sm border-0" title="Hapus"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTambahLabel">Tambah Pelanggan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap pelanggan" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control" placeholder="08xxxx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. KTP</label>
                        <input type="text" name="no_ktp" class="form-control" placeholder="16 digit No. KTP" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="btn_simpan" class="btn btn-primary">Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {
    $('#tabelPelanggan').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        },
        "pageLength": 10
    });
});
</script>