<?php
session_start();

// Jika belum konfirmasi, tampilkan alert
if (!isset($_GET['confirm'])) {
    echo "<script>
        if (confirm('Apakah Anda yakin ingin logout?')) {
            window.location.href = 'logout.php?confirm=yes';
        } else {
            window.location.href = 'dashboard.php';
        }
    </script>";
    exit();
}

// Jika sudah konfirmasi yes, proses logout
if ($_GET['confirm'] == 'yes') {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}
