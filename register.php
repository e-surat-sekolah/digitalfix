
<?php
session_start();
include "config/koneksi.php";

// Jika siswa sudah login
if (isset($_SESSION['siswa_id'])) {
    header("Location: siswa/dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['register'])) {

    $nama = trim($_POST['nama']);
    $nisn = trim($_POST['nisn']);
    $kelas = trim($_POST['kelas']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if (
        $nama == "" || $nisn == "" ||
        $kelas == "" || $password == "" ||
        $konfirmasi == ""
    ) {
        $error = "Semua data wajib diisi!";

    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak sama!";

    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";

    } else {

        // Memeriksa NISN
        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id FROM siswa WHERE nisn = ?"
        );

        mysqli_stmt_bind_param($cek, "s", $nisn);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {

            $error = "NISN sudah terdaftar!";

        } else {

            // Mengamankan password
            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Menyimpan data siswa
            $query = "INSERT INTO siswa
                      (nama, nisn, kelas, password)
                      VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($koneksi, $query);

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $nama,
                $nisn,
                $kelas,
                $password_hash
            );

            if (mysqli_stmt_execute($stmt)) {

                header("Location: login.php?daftar=berhasil");
                exit;

            } else {
                $error = "Pendaftaran gagal!";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($cek);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register Siswa - E-Surat Sekolah</title>

    <link rel="stylesheet" href="css/register.css">
</head>

<body>

<div class="register-container">

    <div class="register-box">

        <h2>E-SURAT SEKOLAH</h2>

        <p>Buat akun siswa untuk menggunakan layanan surat sekolah</p>

        <?php if ($error != "") { ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST" action="">

            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama"
                placeholder="Masukkan nama lengkap"
                value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>"
                required
            >

            <label>NISN</label>
            <input
                type="text"
                name="nisn"
                placeholder="Masukkan NISN"
                value="<?php echo htmlspecialchars($_POST['nisn'] ?? ''); ?>"
                required
            >

            <label>Kelas</label>
            <input
                type="text"
                name="kelas"
                placeholder="Contoh: XII IPA 1"
                value="<?php echo htmlspecialchars($_POST['kelas'] ?? ''); ?>"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Minimal 6 karakter"
                required
            >

            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="konfirmasi"
                placeholder="Masukkan ulang password"
                required
            >

            <button type="submit" name="register">
                DAFTAR AKUN
            </button>

        </form>

        <div class="login-link">
            Sudah memiliki akun?
            <a href="login.php">Login di sini</a>
        </div>

    </div>

</div>

</body>
</html>
