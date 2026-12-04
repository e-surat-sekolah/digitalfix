
<?php
session_start();
include "../config/koneksi.php";

// Memeriksa login siswa
if (!isset($_SESSION['siswa_id'])) {
    header("Location: ../login.php");
    exit;
}

$id_siswa = $_SESSION['siswa_id'];
$nama = $_SESSION['nama'];

// Menghitung seluruh surat siswa
$query_total = mysqli_prepare(
    $koneksi,
    "SELECT COUNT(*) AS total FROM surat WHERE siswa_id = ?"
);

mysqli_stmt_bind_param($query_total, "i", $id_siswa);
mysqli_stmt_execute($query_total);

$total_surat = mysqli_fetch_assoc(
    mysqli_stmt_get_result($query_total)
)['total'] ?? 0;

// Menghitung surat yang menunggu
$query_menunggu = mysqli_prepare(
    $koneksi,
    "SELECT COUNT(*) AS total FROM surat
     WHERE siswa_id = ? AND status = 'Menunggu'"
);

mysqli_stmt_bind_param($query_menunggu, "i", $id_siswa);
mysqli_stmt_execute($query_menunggu);

$total_menunggu = mysqli_fetch_assoc(
    mysqli_stmt_get_result($query_menunggu)
)['total'] ?? 0;

// Menghitung surat yang diproses
$query_diproses = mysqli_prepare(
    $koneksi,
    "SELECT COUNT(*) AS total FROM surat
     WHERE siswa_id = ? AND status = 'Diproses'"
);

mysqli_stmt_bind_param($query_diproses, "i", $id_siswa);
mysqli_stmt_execute($query_diproses);

$total_diproses = mysqli_fetch_assoc(
    mysqli_stmt_get_result($query_diproses)
)['total'] ?? 0;

// Menghitung surat yang selesai
$query_selesai = mysqli_prepare(
    $koneksi,
    "SELECT COUNT(*) AS total FROM surat
     WHERE siswa_id = ? AND status = 'Selesai'"
);

mysqli_stmt_bind_param($query_selesai, "i", $id_siswa);
mysqli_stmt_execute($query_selesai);

$total_selesai = mysqli_fetch_assoc(
    mysqli_stmt_get_result($query_selesai)
)['total'] ?? 0;

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Siswa - E-Surat Sekolah</title>

    <link rel="stylesheet" href="../css/dashboard.css">
</head>

<body>

<div class="sidebar">

    <h2>E-SURAT</h2>

    <a href="dashboard.php" class="active">Dashboard</a>

    <a href="pembuatan.php">Pembuatan Surat</a>

    <a href="status.php">Status Surat</a>

    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">
        Logout
    </a>

</div>

<div class="main-content">

    <div class="topbar">
        <h2>Dashboard Siswa</h2>
        <span>Selamat datang, <?php echo htmlspecialchars($nama); ?></span>
    </div>

    <div class="welcome">

        <h2>Selamat Datang di E-SURAT SEKOLAH</h2>

        <p>
            Halo, <?php echo htmlspecialchars($nama); ?>.
            Selamat datang di layanan pembuatan surat sekolah secara online.
        </p>

        <p>
            Silakan gunakan menu yang tersedia untuk membuat surat
            dan melihat perkembangan proses surat Anda.
        </p>

    </div>

    <h3 class="section-title">Ringkasan Surat Anda</h3>

    <div class="stats-container">

        <div class="stat-card">
            <h3>Total Surat</h3>
            <p><?php echo $total_surat; ?></p>
        </div>

        <div class="stat-card">
            <h3>Menunggu</h3>
            <p><?php echo $total_menunggu; ?></p>
        </div>

        <div class="stat-card">
            <h3>Diproses</h3>
            <p><?php echo $total_diproses; ?></p>
        </div>

        <div class="stat-card">
            <h3>Selesai</h3>
            <p><?php echo $total_selesai; ?></p>
        </div>

    </div>

    <div class="content-box">

        <h3>Layanan E-Surat Sekolah</h3>

        <p>
            Melalui website ini, siswa dapat melakukan pembuatan
            surat sekolah tanpa harus mengisi formulir secara manual.
        </p>

        <div class="menu-container">

            <div class="menu-card">
                <h3>Pembuatan Surat</h3>

                <p>
                    Isi formulir untuk membuat surat yang diperlukan.
                </p>

                <a href="pembuatan.php" class="btn">
                    Buat Surat
                </a>
            </div>

            <div class="menu-card">
                <h3>Status Surat</h3>

                <p>
                    Periksa status surat yang telah Anda buat.
                </p>

                <a href="status.php" class="btn">
                    Lihat Status
                </a>
            </div>

        </div>

    </div>

</div>

</body>
</html>
