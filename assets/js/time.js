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
        document.addEventListener('DOMContentLoaded', () => {
            const currTime = () => {
                const time = new Date();
                const hours = String(time.getHours()).padStart(2, '0');
                const minutes = String(time.getMinutes()).padStart(2, '0');
                const seconds = String(time.getSeconds()).padStart(2, '0');

                const el = document.getElementById('current-time');
                if (!el) return; // jika elemen belum ada atau id salah, hentikan tanpa error

                el.textContent = `${hours}:${minutes}:${seconds}`;
            };

            // tampilkan segera dan perbarui tiap detik
            currTime();
            setInterval(currTime, 1000);
        });
        }
        setInterval(currTime, 1000);
        currTime();