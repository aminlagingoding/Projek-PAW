<?php
session_start();
require '../config/connectDb.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Validasi input
    if (empty($username) || empty($email) || empty($password)) {
        $_SESSION["error"] = "Semua field harus diisi!";
        header("Location: ../pages/Register.html");
        exit();
    }

    if ($password !== $confirm_password) {
        $_SESSION["error"] = "Password tidak cocok!";
        header("Location: ../pages/Register.html");
        exit();
    }

    try {
        // Cek apakah username sudah ada
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $_SESSION["error"] = "Username sudah terdaftar!";
            header("Location: ../pages/Register.html");
            exit();
        }

        // Insert user baru
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        $_SESSION["success"] = "Registrasi berhasil! Silakan login.";
        header("Location: ../pages/login.html");
        exit();
    } catch (PDOException $e) {
        $_SESSION["error"] = "Error: " . $e->getMessage();
        header("Location: ../pages/Register.html");
        exit();
    }
}
