<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';

// ❗ Gunakan aturan dari helpers.php → cek login benar
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Query cek user
    $stmt = $mysqli->prepare("SELECT id, password FROM user WHERE username = ?");
    if ($stmt === false) {
        die("Gagal prepare query: " . $mysqli->error);
    }

    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {

        // ❗ Jika password di database BELUM di-hash
        if ($password === $row['password']) {

            // Set session agar helpers.php bisa mendeteksi login
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $username;

            header('Location: index.php');
            exit;
        }

        // ❗ Jika password SUDAH hash (kalau nanti kamu mau)
        /*
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $username;
            header('Location: index.php');
            exit;
        }
        */
    }

    // Jika username tidak ditemukan ATAU password salah
    $error = "Username atau password salah.";
    $stmt->close();
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login - Inventaris</title>

    <style>
        /* =============== CSS ASLIMU (TIDAK DIUBAH SATUPUN) =============== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #ffb3ba 0%, #bae1ff 100%);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            border: 2px solid #ffb3ba;
        }

        h2 {
            color: #ff69b4;
            margin-bottom: 20px;
            font-size: 2em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .error {
            color: #d63384;
            background: #fce4ec;
            border: 1px solid #f8bbd9;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            color: #4fc3f7;
            margin-bottom: 5px;
            font-weight: bold;
            text-align: left;
        }

        input[type="text"],
        input[type="password"] {
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #bae1ff;
            border-radius: 15px;
            font-size: 1em;
            outline: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 10px rgba(255, 105, 180, 0.5);
        }

        button[type="submit"] {
            background: linear-gradient(45deg, #ff69b4, #ffb3ba);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(255, 105, 180, 0.3);
        }

        button[type="submit"]:hover {
            background: linear-gradient(45deg, #4fc3f7, #bae1ff);
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(79, 195, 247, 0.4);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

        @media (max-width: 480px) {
            .container {
                padding: 20px;
                margin: 20px;
            }

            h2 {
                font-size: 1.5em;
            }

            input[type="text"],
            input[type="password"] {
                padding: 10px;
            }

            button[type="submit"] {
                padding: 10px 15px;
            }
        }

        /* =============== CSS TAMBAHAN COKLAT MUDA GEMES =============== */
        /* CSS ini menimpa style lama tanpa menghapus aslinya */
        body {
            background: linear-gradient(135deg, #f7e9d7 0%, #f4d7b8 100%);
            color: #4e3b31;
        }

        .container {
            background: rgba(255, 248, 240, 0.95);
            border: 2px solid #e8c7a1;
            box-shadow: 0 10px 30px rgba(90, 60, 40, 0.2);
        }

        h2 {
            color: #a67555;
        }

        label {
            color: #b08564;
        }

        input[type="text"],
        input[type="password"] {
            border: 2px solid #e8c7a1;
            background: #fff9f3;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #c1906d;
            box-shadow: 0 0 10px rgba(150, 100, 70, 0.4);
        }

        button[type="submit"] {
            background: linear-gradient(45deg, #c1906d, #e0b593);
            box-shadow: 0 5px 15px rgba(150, 100, 70, 0.3);
        }

        button[type="submit"]:hover {
            background: linear-gradient(45deg, #a67555, #d9a576);
        }
    </style>

</head>

<body>

    <div class="container">
        <h2>Login</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </div>

</body>

</html>