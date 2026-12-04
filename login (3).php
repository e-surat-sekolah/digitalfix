
<?php
session_start();
include "config/koneksi.php";

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['siswa_id'])) {
    header("Location: siswa/dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {

    $nisn = trim($_POST['nisn']);
    $password = $_POST['password'];

    $query = "SELECT * FROM siswa WHERE nisn = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param($stmt, "s", $nisn);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($hasil) > 0) {

        $siswa = mysqli_fetch_assoc($hasil);

        if (password_verify($password, $siswa['password'])) {

            session_regenerate_id(true);

            $_SESSION['siswa_id'] = $siswa['id'];
            $_SESSION['nama'] = $siswa['nama'];
            $_SESSION['nisn'] = $siswa['nisn'];

            header("Location: siswa/dashboard.php");
            exit;

        } else {
            $error = "Password yang Anda masukkan salah!";
        }

    } else {
        $error = "NISN tidak ditemukan!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - E-Surat Sekolah</title>

    <link rel="stylesheet" href="css/login.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h2>E-SURAT SEKOLAH</h2>
        <p>Silakan login menggunakan akun siswa</p>

        <?php if ($error != "") { ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST" action="">

            <label>NISN</label>
            <input
                type="text"
                name="nisn"
                placeholder="Masukkan NISN"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit" name="login">
                LOGIN
            </button>

        </form>

        <div class="register-link">
            Belum mempunyai akun?
            <a href="register.php">Daftar Sekarang</a>
        </div>

        <div class="admin-link">
            <a href="admin/login.php">Login sebagai Admin</a>
        </div>

    </div>

</div>

</body>
</html>