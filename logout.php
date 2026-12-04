
<?php
session_start();

unset(
    $_SESSION['admin_login'],
    $_SESSION['admin_nama']
);

session_destroy();

header("Location: login.php");
exit;
?>
