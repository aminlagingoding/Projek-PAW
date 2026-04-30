<?php
session_start();
require '../config/connectDb.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verifikasi password (gunakan password_verify jika password di-hash)
            if ($password === $user['password']) {
                $_SESSION["username"] = $username;
                $_SESSION["loggedin"] = true;

                setcookie("username", $username, time() + 3600, "/");

                header("Location: ../pages/welcome.php");
                exit();
            } else {
                echo "<h1 style='color: red;'>Login Gagal!</h1>";
                echo "<p>Username atau password salah. Silakan coba lagi.</p>";
                echo "<br><a href='../pages/login.html'> Kembali ke Halaman Login </a>";
                exit();
            }
        } else {
            echo "<h1 style='color: red;'>Login Gagal!</h1>";
            echo "<p>Username tidak ditemukan. Silakan coba lagi.</p>";
            echo "<br><a href='../pages/login.html'> Kembali ke Halaman Login </a>";
            exit();
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit();
    }
}
