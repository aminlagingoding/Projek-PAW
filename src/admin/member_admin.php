<!DOCTYPE html>
<html lang="en">

<body>
    <?php
    session_start();
    if (!isset($_SESSION["username"]) || ($_SESSION["role"] != "admin" && $_SESSION["role"] != "member")) {
        echo "<h1 style='color: red;'>Akses Ditolak!</h1>";
        echo "<p>Anda tidak memiliki izin untuk mengakses halaman ini. Hanya admin dan member yang bisa mengakses halaman ini.</p>";
        echo "<br><a href='../pages/welcome.php'> Kembali ke Halaman Utama </a>";
        exit();
    }
    echo "<h1>Welcome, " . $_SESSION["username"] . "!</h1>";
    echo "<h2>Ini adalah halaman yang hanya bisa diakses oleh admin dan member (Halaman B)</h2>";
    ?>
    <br><a href='../pages/welcome.php'> Kembali ke Halaman Utama </a>

</body>

</html>