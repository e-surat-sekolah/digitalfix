
<?php
session_start();

if (!isset($_SESSION['siswa_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/koneksi.php";

$id = (int) $_SESSION['siswa_id'];

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM surat WHERE siswa_id = ? ORDER BY id DESC"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Surat</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>E-SURAT</h2>
    <p>Sistem Pembuatan Surat Sekolah</p>
    <a href="dashboard.php">Dashboard</a>
    <a href="pembuatan.php">Pembuatan Surat</a>
    <a class="active" href="status.php">Status Surat</a>
    <a class="logout-menu" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="topbar">
        <h2>Status Pembuatan Surat</h2>
    </div>

    <?php if (isset($_GET['berhasil'])): ?>
        <div class="success">
            Data surat berhasil disimpan.
        </div>
    <?php endif; ?>

    <div class="content-box">
        <h3>Daftar Surat Saya</h3>

        <div class="table-container">
            <table>
                <tr>
                    <th>No</th>
                    <th>Jenis Surat</th>
                    <th>Tanggal</th>
                    <th>Nomor Surat</th>
                    <th>Status</th>
                </tr>

                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($data = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($data['jenis_surat']); ?></td>
                            <td><?= htmlspecialchars($data['tanggal_surat']); ?></td>
                            <td><?= htmlspecialchars($data['nomor_surat'] ?? '-'); ?></td>
                            <td><?= htmlspecialchars($data['status']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">Belum ada surat yang dibuat.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
