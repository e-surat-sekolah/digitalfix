
<?php
session_start();

// Jika admin sudah login
if (isset($_SESSION['admin_login'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

// Proses login admin
if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Akun admin demo
    $admin_username = "admin";
    $admin_password = "admin123";

    if (
        $username === $admin_username &&
        $password === $admin_password
    ) {

        session_regenerate_id(true);

        $_SESSION['admin_login'] = true;
        $_SESSION['admin_nama'] = "Administrator";

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - E-Surat Sekolah</title>

    <link rel="stylesheet" href="../css/login_admin.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h2>E-SURAT SEKOLAH</h2>

        <p>Silakan login sebagai administrator</p>

        <?php if ($error != "") { ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST" action="">

            <label>Username</label>

            <input
                type="text"
                name="username"
                placeholder="Masukkan username"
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
                LOGIN ADMIN
            </button>

        </form>

        <div class="back-link">
            <a href="../login.php">Kembali ke Login Siswa</a>
        </div>

    </div>

</div>

</body>
</html>
