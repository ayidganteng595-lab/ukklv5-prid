<?php
// logout.php
session_start();
session_unset();
session_destroy();
header('Location: login.php');
exit;
?>

<!-- CSS TAMBAHAN (DISATUKAN DALAM 1 FILE) -->
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .logout-box {
        background: white;
        padding: 25px 35px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        text-align: center;
        max-width: 360px;
        animation: fadeIn 0.6s ease;
    }

    h2 {
        color: #2a5298;
        font-weight: bold;
        margin-bottom: 10px;
    }

    p {
        margin: 0;
        font-size: 14px;
        color: #555;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="logout-box">
    <h2>Logout Berhasil</h2>
    <p>Mengarahkan kembali ke halaman login...</p>
</div>