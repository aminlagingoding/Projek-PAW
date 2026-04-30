<?php
session_start();
require '../src/config/connectDb.php';

if (!isset($_SESSION["username"])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_username"])) {
    $current_username = $_SESSION["username"];
    $new_username = $_POST["new_username"];
    $password = $_POST["password"];

    // Validasi input
    if (empty($new_username) || empty($password)) {
        echo "<script>
            alert('Username baru dan password harus diisi!');
            window.history.back();
        </script>";
        exit();
    }

    try {
        // Verifikasi password saat ini
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
        $stmt->bindParam(':username', $current_username);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        if ($stmt->rowCount() == 0) {
            echo "<script>
                alert('Password salah!');
                window.history.back();
            </script>";
            exit();
        }

        // Cek apakah username baru sudah ada
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $new_username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "<script>
                alert('Username sudah digunakan!');
                window.history.back();
            </script>";
            exit();
        }

        // Update username
        $stmt = $conn->prepare("UPDATE users SET username = :new_username WHERE username = :old_username");
        $stmt->bindParam(':new_username', $new_username);
        $stmt->bindParam(':old_username', $current_username);
        $stmt->execute();

        // Update session
        $_SESSION["username"] = $new_username;
        setcookie("username", $new_username, time() + 3600, "/");

        echo "<script>
            alert('Username berhasil diubah!');
            window.location.href = '../src/pages/welcome.php';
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
