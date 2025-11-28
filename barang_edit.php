<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// ambil data lama
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id_barang = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) die("Barang tidak ditemukan");

$error = "";

// kalau tombol update ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama_barang']);
    $jenis = trim($_POST['jenis_barang']);
    $kode  = trim($_POST['kode_barang']);
    $jumlah = (int)$_POST['jumlah'];
    $tanggal = $_POST['tanggal_masuk'];

    $stmt = $mysqli->prepare("UPDATE barang SET 
        nama_barang = ?, 
        jenis_barang = ?, 
        kode_barang = ?, 
        jumlah = ?, 
        tanggal_masuk = ?
        WHERE id_barang = ?");
    $stmt->bind_param("sssisi", $nama, $jenis, $kode, $jumlah, $tanggal, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal update: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>

    <style>
        body {
            background: #d7ccc8;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            width: 420px;
            background: #bcaaa4;
            padding: 25px;
            border-radius: 15px;
            border: 2px solid #8d6e63;
        }

        h2 {
            text-align: center;
            color: #3e2723;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #4e342e;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 2px solid #8d6e63;
            border-radius: 10px;
            margin-bottom: 15px;
            background: #efebe9;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #6d4c41;
            color: white;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 5px;
        }

        button:hover {
            background: #5d4037;
        }

        .error {
            background: #cc8e74;
            padding: 10px;
            border-radius: 8px;
            color: #3e2723;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>Edit Barang</h2>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" required
                value="<?= htmlspecialchars($data['nama_barang']) ?>">

            <label>Jenis Barang</label>
            <input type="text" name="jenis_barang" required
                value="<?= htmlspecialchars($data['jenis_barang']) ?>">

            <label>Kode Barang</label>
            <input type="text" name="kode_barang" required
                value="<?= htmlspecialchars($data['kode_barang']) ?>">

            <label>Jumlah</label>
            <input type="number" name="jumlah" required
                value="<?= $data['jumlah'] ?>">

            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" required
                value="<?= $data['tanggal_masuk'] ?>">

            <button type="submit">Update</button>
            <button type="button" onclick="window.location.href='index.php'">Kembali</button>
        </form>
    </div>

</body>

</html>