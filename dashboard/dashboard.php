<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];

include 'koneksi.php';

// Hitung total mahasiswa
$q_mhs = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM mahasiswa");
$d_mhs = mysqli_fetch_assoc($q_mhs);
$total_mhs = $d_mhs['total'];

// Hitung total dosen
$q_dosen = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM dosen");
$d_dosen = mysqli_fetch_assoc($q_dosen);
$total_dosen = $d_dosen['total'];

// Hitung total pegawai
$q_pegawai = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pegawai");
$d_pegawai = mysqli_fetch_assoc($q_pegawai);
$total_pegawai = $d_pegawai['total'];

// Hitung total pegawai
$q_calon_mhs = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM calon_mhs");
$d_calon_mhs = mysqli_fetch_assoc($q_calon_mhs);
$total_calon_mhs = $d_calon_mhs['total'];
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <title>Dashboard</title>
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
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light fixed-top fw-bold" style="background-color: #22bad8ff;">
    <div class="container-fluid">
      <a class="navbar-brand text-white" href="#">SELAMAT DATANG <?php echo $_SESSION['username']; ?></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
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

    <!-- Content -->
    <div class="col-md-10 p-5 pt-4">
      <h3><i class="fas fa-tachometer-alt me-2"></i> Dashboard</h3>
      <hr>

      <!-- Dashboard Cards -->
      <div class="row text-white">
        <div class="col-md-3">
          <div class="card mb-3" style="background-color: #09a0f2ff;">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-user-graduate me-2"></i>Mahasiswa</h5>
              <p class="card-text">Total: <?= $total_mhs ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card mb-3" style="background-color: #05aef1ff;">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-chalkboard-teacher me-2"></i>Dosen</h5>
              <p class="card-text">Total: <?= $total_dosen ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card mb-3" style="background-color: #38c4fcff;">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-users me-2"></i>Pegawai</h5>
              <p class="card-text">Total: <?= $total_pegawai ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card mb-3" style="background-color: #5bcefbff">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-users me-2"></i>Calon Mahasiswa</h5>
              <p class="card-text">Total: <?= $total_calon_mhs ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>