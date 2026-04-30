<?php
session_start();
require '../src/config/connectDb.php';

if (!isset($_SESSION["username"])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_account"])) {
    $username = $_SESSION["username"];
    $password = $_POST["password"];

    // Validasi input
    if (empty($password)) {
        echo "<script>
            alert('Password harus diisi!');
            window.history.back();
        </script>";
        exit();
    }

    try {
        // Verifikasi password
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        if ($stmt->rowCount() == 0) {
            echo "<script>
                alert('Password salah! Akun tidak dapat dihapus.');
                window.history.back();
            </script>";
            exit();
        }

        // Delete akun
        $stmt = $conn->prepare("DELETE FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        // Destroy session
        session_destroy();
        setcookie("username", "", time() - 3600, "/");
        setcookie("role", "", time() - 3600, "/");

        echo "<script>
            alert('Akun Anda telah dihapus!');
            window.location.href = '../src/pages/login.html';
        </script>";
        exit();
    } catch (PDOException $e) {
        echo "<script>
            alert('Error: " . $e->getMessage() . "');
            window.history.back();
        </script>";
        exit();
    }
}
