<!DOCTYPE html>
<html lang="en">

<body>
    <?php
    session_start();
    if (!isset($_SESSION["username"]) || $_SESSION["role"] != "admin") {
        echo "<h1 style='color: red;'>Akses Ditolak!</h1>";
        echo "<p>Anda tidak memiliki izin untuk mengakses halaman ini. Hanya admin yang bisa mengakses halaman ini.</p>";
        echo "<br><a href='../pages/welcome.php'> Kembali ke Halaman Utama </a>";
        exit();
    }
    echo "<h1>Welcome, " . $_SESSION["username"] . "!</h1>";
    echo "<h2>Ini adalah halaman admin yang hanya bisa diakses oleh admin (Halaman A)</h2>";
    ?>
    <br><a href='../pages/welcome.php'> Kembali ke Halaman Utama </a>
</body>

</html>