
<?php
session_start();

if (isset($_SESSION['siswa_id'])) {
    header("Location: siswa/dashboard.php");
    exit;
}

if (isset($_SESSION['admin_login'])) {
    header("Location: admin/dashboard.php");
    exit;
}

header("Location: login.php");
exit;
?>
