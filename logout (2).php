
<?php
session_start();

unset(
    $_SESSION['siswa_id'],
    $_SESSION['nama'],
    $_SESSION['nisn']
);

session_destroy();

header("Location: ../login.php");
exit;
?>
