<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_barang   = trim($_POST['nama_barang']);
    $jenis_barang  = trim($_POST['jenis_barang']);
    $kode_barang   = trim($_POST['kode_barang']);
    $jumlah        = (int)$_POST['jumlah'];
    $tanggal_masuk = $_POST['tanggal_masuk'];

    $foto = null;

    // Upload foto
    if (!empty($_FILES['foto']['name'])) {
        $upload_dir = __DIR__ . '/uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $foto = 'foto_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
        $target_file = $upload_dir . $foto;

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($ext, $allowed)) {
            $error = "Format foto harus JPG/PNG/GIF.";
        } else {
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                $error = "Gagal upload foto.";
            }
        }
    }

    if ($error === '') {

        // FIX: tambah field tersedia
        $tersedia = $jumlah;

        $stmt = $mysqli->prepare("INSERT INTO barang 
            (nama_barang, Jenis_barang, kode_barang, jumlah, tanggal_masuk, foto, tersedia)
            VALUES (?, ?, ?, ?, ?, ?, ?)");

        if (!$stmt) die("Query error: " . $mysqli->error);

        $stmt->bind_param(
            "sssissi",
            $nama_barang,
            $jenis_barang,
            $kode_barang,
            $jumlah,
            $tanggal_masuk,
            $foto,
            $tersedia
        );

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Tambah Barang</title>

    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Tema coklat */
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #d7ccc8 0%, #bcaaa4 100%);
            color: #3e2723;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        body>* {
            background: rgba(255, 248, 240, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(62, 39, 35, 0.3);
            padding: 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            border: 2px solid #a1887f;
        }

        h2 {
            color: #5d4037;
            margin-bottom: 20px;
            font-size: 2em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* Error */
        p[style*="color:red"] {
            color: #6d4c41;
            background: #efebe9;
            border: 1px solid #a1887f;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        /* Label */
        label {
            color: #6d4c41;
            margin-bottom: 5px;
            font-weight: bold;
            text-align: left;
        }

        /* Input */
        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"] {
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #a1887f;
            border-radius: 15px;
            font-size: 1em;
            outline: none;
            transition: .3s ease;
            background: #fdfdfb;
            color: #4e342e;
        }

        input:focus {
            border-color: #6d4c41;
            box-shadow: 0 0 10px rgba(109, 76, 65, .5);
        }

        /* Button */
        button {
            background: linear-gradient(45deg, #8d6e63, #a1887f);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: .3s ease;
            box-shadow: 0 5px 15px rgba(93, 64, 55, .3);
            margin: 5px;
        }

        button:hover {
            background: linear-gradient(45deg, #6d4c41, #8d6e63);
            transform: translateY(-2px);
        }

        button:active {
            transform: translateY(0);
        }

        @media (max-width:480px) {
            body>* {
                padding: 20px;
                margin: 20px;
            }
        }
    </style>
</head>

<body>

    <h2>Tambah Barang</h2>

    <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" required>

        <label>Jenis Barang</label>
        <input type="text" name="jenis_barang" required>

        <label>Kode Barang</label>
        <input type="text" name="kode_barang" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" required>

        <label>Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" required>

        <label>Foto Barang</label>
        <input type="file" name="foto" accept="image/*">

        <button type="submit">Simpan</button>
        <button type="button" onclick="window.location.href='index.php'">Kembali</button>
    </form>

</body>

</html>