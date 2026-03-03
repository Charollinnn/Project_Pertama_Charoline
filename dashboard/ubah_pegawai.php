<?php
// include database connection file
include 'koneksi.php';
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $bagian = $_POST['bagian'];
    $result = mysqli_query($koneksi, "UPDATE pegawai SET nama='$nama',bagian='$bagian' WHERE nik='$nik'");

if ($result) {
    echo "<script>
            alert('Data berhasil diupdate!');
            window.location.href='pegawai.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal mengupdate data!');
            window.location.href='pegawai.php';
          </script>";
}
?>