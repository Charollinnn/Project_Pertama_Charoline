<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];
?>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="admin.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>ADMINISTRATOR</title>
    <style>
        .nav-link:hover {
            background-color: #a2efffff;
            color: white !important;
        }

        .btn-success {
            background-color: #09a0f2ff !important;
            border-color: #09a0f2ff !important;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" style="background-color: #22bad8ff;">
        <div class="container-fluid">
            <a class="navbar-brand text-white fw-bold" href="#">SELAMAT DATANG <?php echo $_SESSION['username']; ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria
                label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <div class="ms-auto d-flex align-items-center">
                    <div class="icon">
                        <i class="fas fa-envelope-square me-2 btn btn-success"></i>
                        <i class="fas fa-bell-slash me-2 btn btn-success"></i>
                        <i class="fas fa-user-circle me-2 btn btn-success"></i> <!-- Profil User Icon -->
                        <a class="fas fa-sign-out-alt me-2 btn btn-success" href="logout.php"></a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <div class="row g-0 mt-5">
        <!-- Sidebar -->
        <div class="col-md-2 bg-info mt-2 pt-4" style="background-color: #05ccf4ff; min-height: 93vh;">
            <ul class="nav flex-column ms-3 mb-5">
                <li class="nav-item">
                    <a class="nav-link active text-white" href="dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <hr class="bg-secondary">
                </li>

                <?php if ($role === 'mahasiswa' || $role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="mahasiswa.php">
                            <i class="fas fa-user-graduate me-2"></i>Daftar Mahasiswa
                        </a>
                        <hr class="bg-secondary">
                    </li>
                <?php endif; ?>

                <?php if ($role === 'dosen' || $role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="dosen.php">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Daftar Dosen
                        </a>
                        <hr class="bg-secondary">
                    </li>
                <?php endif; ?>

                <?php if ($role === 'pegawai' || $role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="pegawai.php">
                            <i class="fas fa-users me-2"></i>Daftar Pegawai
                        </a>
                        <hr class="bg-secondary">
                    </li>
                <?php endif; ?>

                <?php if ($role === 'calon_mhs' || $role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="calon_mhs.php">
                            <i class="fas fa-book me-2"></i>Daftar Calon Mahasiswa
                        </a>
                        <hr class="bg-secondary">
                    </li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="col-md-10 p-5 pt-4">
            <h3><i class="fas fa-user-graduate me-2"></i> Daftar Calon Mahasiswa</h3>
            <hr>
            <button type="button" class="btn mb-3 fw-bold" style="background-color: #1ad7f5ff;" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
                <i class="fas fa-plus-circle me-2"></i>TAMBAH CALON MAHASISWA
            </button>
            <!-- Modal Tambah Data -->
            <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="tambahDataLabel">Tambah Data Calon Mahasiswa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="tambah.php" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="nis" class="form-label">NIS</label>
                                    <input type="text" class="form-control" id="nis" name="nis" required>
                                </div>
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama" required>
                                </div>
                                <div class="mb-3">
                                    <label for="jk" class="form-label">Jenis Kelamin</label>
                                    <select class="form-select" id="jk" name="jk" required>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="telepon" class="form-label">Telepon</label>
                                    <input type="text" class="form-control" id="telepon" name="telepon" required>
                                </div>
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea class="form-control" id="alamat" name="alamat" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="foto" class="form-label">Foto</label>
                                    <input type="file" class="form-control" id="foto" name="foto" required>
                                </div>
                                <div class="mb-3">
                                    <label for="file_pendukung" class="form-label">File Pendukung</label>
                                    <input type="file" class="form-control" id="file_pendukung" name="file_pendukung" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal Edit Data -->
            <div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editDataLabel">Edit Data Calon Mahasiswa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="ubah.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" id="edit-nis" name="nis">
                                <div class="mb-3">
                                    <label for="editNama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="editNama" name="nama" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editJk" class="form-label">Jenis Kelamin</label>
                                    <select class="form-select" id="editJk" name="jk" required>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="editTelepon" class="form-label">Telepon</label>
                                    <input type="text" class="form-control" id="editTelepon" name="telepon" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editAlamat" class="form-label">Alamat</label>
                                    <textarea class="form-control" id="editAlamat" name="alamat" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Foto Saat Ini</label><br>
                                    <img id="editFotoPreview" alt="Foto" src="" class="mb-3 border rounded" width="150">
                                    <label for="editFoto" class="form-label">Ganti Foto</label>
                                    <input type="file" class="form-control" id="editFoto" name="foto">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">File Pendukung Saat Ini</label>
                                    <a id="editFilePendukungLink" href="#" target="_blank" class="btn btn-primary mb-3">Lihat File</a><br>
                                    <label for="editFilePendukung" class="form-label">Ganti File Pendukung</label>
                                    <input type="file" class="form-control" id="editFilePendukung" name="file_pendukung">
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <table class="table table-striped table-bordered text-center">
                <thead>
                    <tr>
                        <th scope="col">NIS</th>
                        <th scope="col">NAMA</th>
                        <th scope="col">JENIS KELAMIN</th>
                        <th scope="col">TELEPON</th>
                        <th scope="col">ALAMAT</th>
                        <th scope="col">FOTO</th>
                        <th scope="col">FILE PENDUKUNG</th>
                        <th scope="col">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'koneksi.php';
                    $query = mysqli_query($koneksi, "SELECT * FROM calon_mhs");
                    while ($data = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><?= $data['nis']; ?></td>
                            <td><?= $data['nama']; ?></td>
                            <td><?= $data['jk']; ?></td>
                            <td><?= $data['telepon']; ?></td>
                            <td><?= $data['alamat']; ?></td>
                            <td><img src="uploads/<?= $data['foto']; ?>" alt="Foto" width="100"></td>
                            <td><a href="uploads/<?= $data['file_pendukung']; ?>" class="btn btn-primary btn-sm" target="_blank">Download</a></td>
                            <td>
                                <button type="button" class="btn btn-warning btn-sm btn-edit"
                                    data-nis="<?= $data['nis']; ?>"
                                    data-nama="<?= $data['nama']; ?>"
                                    data-jk="<?= $data['jk']; ?>"
                                    data-telepon="<?= $data['telepon']; ?>"
                                    data-alamat="<?= $data['alamat']; ?>"
                                    data-foto="<?= $data['foto']; ?>"
                                    data-file_pendukung="<?= $data['file_pendukung']; ?>">
                                    Edit
                                </button>
                                <a href="hapus.php?nis=<?= $data['nis']; ?>" class="btn btn-danger btn-sm" onclick="return 
                                        confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.querySelectorAll('.btn-edit').forEach(button => {
                button.addEventListener('click', function () {

                    document.getElementById('edit-nis').value = this.dataset.nis;
                    document.getElementById('editNama').value = this.dataset.nama;
                    document.getElementById('editJk').value = this.dataset.jk;
                    document.getElementById('editTelepon').value = this.dataset.telepon;
                    document.getElementById('editAlamat').value = this.dataset.alamat;

                    const fotoPath = this.dataset.foto ? `uploads/${this.dataset.foto}` : '';
                    const fotoPreview = document.getElementById('editFotoPreview');
                    fotoPreview.src = fotoPath;
                    fotoPreview.style.display = fotoPath ? 'block' : 'none';

                    const filePath = this.dataset.file_pendukung ? `uploads/${this.dataset.file_pendukung}` : '';
                    const filePreview = document.getElementById('editFilePendukungLink');
                    filePreview.href = filePath;
                    filePreview.style.display = filePath ? 'inline-block' : 'none';

                    new bootstrap.Modal(document.getElementById('editDataModal')).show();
                });
            });
        </script>

</body>

</html>