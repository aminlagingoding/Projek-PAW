<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/welcome.css">
    <script src="D:\XAMPP\htdocs\Praktikum-7\assets\js\time.js"></script>
    <title>Welcome Page</title>
</head>

<body>
    <?php
    session_start();
    if (!isset($_SESSION["username"])) {
        header("Location: login.html");
        exit();
    }
    ?>
    <div class="container">
        <div class="header-section">
            <h1 id="greeting">
                <?php echo htmlspecialchars($_SESSION["username"]) . "!"; ?>
            </h1>
            <p id="current-time"></p>
        </div>

        <div class="profile-section">
            <div class="profile-card">
                <div class="profile-avatar">
                    <span class="avatar-icon">👤</span>
                    <span class="badge">Active</span>
                </div>
                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($_SESSION["username"]); ?></h2>
                    <p class="email"><?php echo htmlspecialchars($_SESSION["username"]); ?>@gmail.com</p>
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn btn-primary btn-full" onclick="openChangeUsernameModal()">✎ Ubah Username</button>

                <div class="action-row">
                    <button class="btn btn-logout" onclick="window.location.href='../auth/logout.php'">↪ Logout</button>
                    <button class="btn btn-delete" onclick="openDeleteAccountModal()">🗑 Hapus Akun</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk Ubah Username -->
    <div id="changeUsernameModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeChangeUsernameModal()">&times;</span>
            <h2>Ubah Username</h2>
            <form action="../../account/update_username.php" method="POST">
                <div class="form-group">
                    <label>Username Saat Ini:</label>
                    <input type="text" value="<?php echo htmlspecialchars($_SESSION["username"]); ?>" readonly class="input-readonly">
                </div>
                <div class="form-group">
                    <label>Username Baru:</label>
                    <input type="text" name="new_username" placeholder="Masukkan username baru" required>
                </div>
                <div class="form-group">
                    <label>Password (untuk konfirmasi):</label>
                    <input type="password" name="password" placeholder="Masukkan password Anda" required>
                </div>
                <div class="modal-buttons">
                    <button type="submit" name="update_username" class="btn btn-primary">Ubah Username</button>
                    <button type="button" class="btn btn-secondary" onclick="closeChangeUsernameModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal untuk Hapus Akun -->
    <div id="deleteAccountModal" class="modal">
        <div class="modal-content warning">
            <span class="close" onclick="closeDeleteAccountModal()">&times;</span>
            <h2>⚠️ Hapus Akun Permanen</h2>
            <p class="warning-text">Tindakan ini tidak dapat dibatalkan. Semua data akun Anda akan dihapus secara permanen.</p>
            <form action="../../account/delete_account.php" method="POST">
                <div class="form-group">
                    <label>Password (untuk konfirmasi):</label>
                    <input type="password" name="password" placeholder="Masukkan password Anda" required>
                </div>
                <div class="modal-buttons">
                    <button type="submit" name="delete_account" class="btn btn-danger">Ya, Hapus Akun</button>
                    <button type="button" class="btn btn-secondary" onclick="closeDeleteAccountModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Change Username Modal
        function openChangeUsernameModal() {
            document.getElementById("changeUsernameModal").style.display = "flex";
        }

        function closeChangeUsernameModal() {
            document.getElementById("changeUsernameModal").style.display = "none";
        }

        // Delete Account Modal
        function openDeleteAccountModal() {
            document.getElementById("deleteAccountModal").style.display = "flex";
        }

        function closeDeleteAccountModal() {
            document.getElementById("deleteAccountModal").style.display = "none";
        }

        // Close modal ketika klik di luar modal
        window.onclick = function(event) {
            const changeUsernameModal = document.getElementById("changeUsernameModal");
            const deleteAccountModal = document.getElementById("deleteAccountModal");

            if (event.target == changeUsernameModal) {
                changeUsernameModal.style.display = "none";
            }
            if (event.target == deleteAccountModal) {
                deleteAccountModal.style.display = "none";
            }
        }

        const currTime = () => {
        const time = new Date();
        const hours = time.getHours();
        const minutes = time.getMinutes();
        const seconds = time.getSeconds();

        document.getElementById("current-time").textContent = `${hours}:${minutes}:${seconds}`;
        }
        setInterval(currTime, 1000);
        currTime();

        const greetTime = () => {
            const time = new Date();
            const hours = time.getHours();
            const minutes = time.getMinutes();
            let greeting;

            if (hours < 11) {
                greeting = "Selamat Pagi"
            } else if (hours >=  11 && hours < 14) {
                greetingd ="Selamat Siang"
            } else if (hours >= 14 && hours < 18) { 
                greeting = "Selamat Sore"
            } else {
                greeting = "Selamat Malam"
            }

            document.getElementById("greeting").textContent = greeting;
        };
        greetTime();
    </script>
</body>

</html>