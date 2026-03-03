<?php
// include database connection file
include 'koneksi.php';
    $nidn = $_POST['nidn'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jabatan = $_POST['jabatan'];
    $ruangan = $_POST['ruangan'];
    $result = mysqli_query($koneksi, "UPDATE dosen SET nama='$nama',alamat='$alamat',jabatan='$jabatan',ruangan='$ruangan' 
    WHERE nidn='$nidn'");

if ($result) {
    echo "<script>
            alert('Data berhasil diupdate!');
            window.location.href='dosen.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal mengupdate data!');
            window.location.href='dosen.php';
          </script>";
}
?>