
<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";

function jumlahSurat($koneksi, $status = null) {
    if ($status === null) {
        $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM surat");
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT COUNT(*) AS total FROM surat WHERE status = ?"
        );
        mysqli_stmt_bind_param($stmt, "s", $status);
        mysqli_stmt_execute($stmt);
        $query = mysqli_stmt_get_result($stmt);
    }

    return mysqli_fetch_assoc($query)['total'] ?? 0;
}

$total = jumlahSurat($koneksi);
$menunggu = jumlahSurat($koneksi, "Menunggu");
$diproses = jumlahSurat($koneksi, "Diproses");
$selesai = jumlahSurat($koneksi, "Selesai");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>E-SURAT</h2>
    <p>Sistem Pembuatan Surat Sekolah</p>

    <a class="active" href="dashboard.php">Dashboard</a>
    <a href="data_surat.php">Data Surat</a>
    <a class="logout-menu" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="topbar">
        <h2>Dashboard Admin</h2>
        <span><?= htmlspecialchars($_SESSION['admin_nama']); ?></span>
    </div>

    <div class="welcome">
        <h1>Selamat Datang, Admin!</h1>
        <p>
            Kelola pembuatan surat siswa, periksa data,
            perbarui status, dan cetak surat resmi.
        </p>
    </div>

    <div class="stats-container">
        <div class="stat-card">
            <h3>Total Surat</h3>
            <h1><?= $total; ?></h1>
        </div>

        <div class="stat-card">
            <h3>Menunggu</h3>
            <h1><?= $menunggu; ?></h1>
        </div>

        <div class="stat-card">
            <h3>Diproses</h3>
            <h1><?= $diproses; ?></h1>
        </div>

        <div class="stat-card">
            <h3>Selesai</h3>
            <h1><?= $selesai; ?></h1>
        </div>
    </div>

    <div class="content-box">
        <h3>Pengelolaan Surat</h3>
        <p>
            Tekan tombol di bawah untuk melihat data surat siswa
            dan mengelola proses penerbitan surat.
        </p>
        <a href="data_surat.php" class="btn">Kelola Data Surat</a>
    </div>
</div>

</body>
</html>
