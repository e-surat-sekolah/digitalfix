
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
    "SELECT nama, nisn, kelas FROM siswa WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$siswa = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$siswa) {
    die("Data siswa tidak ditemukan.");
}

$error = "";

if (isset($_POST['buat_surat'])) {
    $jenis = $_POST['jenis_surat'] ?? '';
    $tempat = trim($_POST['tempat_lahir'] ?? '');
    $lahir = $_POST['tanggal_lahir'] ?? '';
    $alamat = trim($_POST['alamat'] ?? '');
    $wali = trim($_POST['nama_wali'] ?? '');
    $tujuan = trim($_POST['tujuan'] ?? '');
    $keperluan = trim($_POST['keperluan'] ?? '');
    $tanggal = $_POST['tanggal_surat'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    $pilihan = [
        'Surat Keterangan Aktif Sekolah',
        'Surat Izin',
        'Surat Rekomendasi',
        'Surat Keterangan Siswa',
        'Surat Keterangan Lainnya'
    ];

    if (
        !in_array($jenis, $pilihan, true) ||
        $tempat === '' || $lahir === '' ||
        $alamat === '' || $wali === '' ||
        $tujuan === '' || $keperluan === '' ||
        $tanggal === ''
    ) {
        $error = "Mohon lengkapi semua data wajib.";
    } else {
        $sql = "INSERT INTO surat
            (siswa_id, jenis_surat, nama, nisn, kelas,
             tempat_lahir, tanggal_lahir, alamat, nama_wali,
             tujuan, keperluan, tanggal_surat, keterangan)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "issssssssssss",
            $id,
            $jenis,
            $siswa['nama'],
            $siswa['nisn'],
            $siswa['kelas'],
            $tempat,
            $lahir,
            $alamat,
            $wali,
            $tujuan,
            $keperluan,
            $tanggal,
            $keterangan
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: status.php?berhasil=1");
            exit;
        } else {
            $error = "Gagal menyimpan data surat.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembuatan Surat</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>E-SURAT</h2>
    <p>Sistem Pembuatan Surat Sekolah</p>
    <a href="dashboard.php">Dashboard</a>
    <a class="active" href="pembuatan.php">Pembuatan Surat</a>
    <a href="status.php">Status Surat</a>
    <a class="logout-menu" href="logout.php">Logout</a>
</div>

<div class="main-content">
    <div class="topbar">
        <h2>Formulir Pembuatan Surat</h2>
    </div>

    <div class="form-box">
        <h3>Identitas Siswa</h3>

        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Nama Lengkap</label>
            <input type="text" value="<?= htmlspecialchars($siswa['nama']); ?>" readonly>

            <label>NISN</label>
            <input type="text" value="<?= htmlspecialchars($siswa['nisn']); ?>" readonly>

            <label>Kelas</label>
            <input type="text" value="<?= htmlspecialchars($siswa['kelas']); ?>" readonly>

            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" required>

            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" required>

            <label>Alamat Lengkap</label>
            <textarea name="alamat" rows="3" required></textarea>

            <label>Nama Orang Tua / Wali</label>
            <input type="text" name="nama_wali" required>

            <h3>Informasi Surat</h3>

            <label>Jenis Surat</label>
            <select name="jenis_surat" required>
                <option value="">-- Pilih Jenis Surat --</option>
                <option>Surat Keterangan Aktif Sekolah</option>
                <option>Surat Izin</option>
                <option>Surat Rekomendasi</option>
                <option>Surat Keterangan Siswa</option>
                <option>Surat Keterangan Lainnya</option>
            </select>

            <label>Tujuan Surat</label>
            <input type="text" name="tujuan" required>

            <label>Keperluan Surat</label>
            <textarea name="keperluan" rows="4" required></textarea>

            <label>Tanggal Surat yang Diminta</label>
            <input type="date" name="tanggal_surat" required>

            <label>Keterangan Tambahan</label>
            <textarea name="keterangan" rows="3"></textarea>

            <button type="submit" name="buat_surat">Simpan Pembuatan Surat</button>
            <a class="btn-secondary" href="dashboard.php">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
