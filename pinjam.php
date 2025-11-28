<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id_barang = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) die("Barang tidak ditemukan.");

$nama_barang = preg_replace('/^www\.?/i', '', trim($data['nama_barang']));
$nama_barang = str_replace(':', '', $nama_barang);

$tersedia = (int)$data['tersedia'];
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peminjam = trim($_POST['peminjam']);
    $jumlah   = (int)$_POST['jumlah'];
    $catatan  = trim($_POST['catatan']);
    $tanggal  = trim($_POST['tanggal']);

    if ($peminjam === '' || $jumlah <= 0 || $tanggal === '') {
        $error = "Isi semua data dengan benar.";
    } elseif ($jumlah > $tersedia) {
        $error = "Jumlah melebihi stok tersedia.";
    } else {
        $stmt = $mysqli->prepare("
            INSERT INTO transaksi (barang_id, peminjam, jenis, jumlah, catatan, tanggal)
            VALUES (?, ?, 'pinjam', ?, ?, ?)
        ");
        $stmt->bind_param('isiss', $id, $peminjam, $jumlah, $catatan, $tanggal);

        if ($stmt->execute()) {
            $stmt2 = $mysqli->prepare("UPDATE barang SET tersedia = tersedia - ? WHERE id_barang = ?");
            $stmt2->bind_param('ii', $jumlah, $id);
            $stmt2->execute();
            $success = "Barang berhasil dipinjam.";
            $tersedia -= $jumlah;
        } else {
            $error = "Gagal menyimpan transaksi: " . $mysqli->error;
        }
    }
}
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Pinjam Barang</title>

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* BODY – tema coklat aesthetic */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #d2b48c 0%, #f5deb3 100%);
            color: #4e342e;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Card container */
        body>* {
            background: #fffaf0;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(80, 52, 30, 0.15);
            padding: 35px;
            width: 100%;
            max-width: 520px;
            text-align: center;
            border: 2px solid #d2b48c;
        }

        /* Judul */
        h2 {
            color: #6d4c41;
            font-size: 2em;
            margin-bottom: 18px;
            text-shadow: 1px 1px 2px rgba(80, 52, 30, 0.2);
        }

        /* Pesan error */
        p[style*="color:red"] {
            color: #8b0000;
            background: #ffebee;
            border: 1px solid #ef9a9a;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* Pesan sukses */
        p[style*="color:green"] {
            color: #2e7d32;
            background: #e8f5e9;
            border: 1px solid #a5d6a7;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* Stok tersedia text */
        p {
            color: #6d4c41;
            font-size: 1.1em;
            margin-bottom: 20px;
        }

        /* Form */
        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            color: #6d4c41;
            margin-bottom: 5px;
            text-align: left;
        }

        /* Input & textarea */
        input[type="text"],
        input[type="number"],
        input[type="date"],
        textarea {
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #d7ccc8;
            border-radius: 12px;
            font-size: 1em;
            background: #fff8e1;
            outline: none;
            transition: all 0.3s ease;
        }

        input:focus,
        textarea:focus {
            border-color: #a1887f;
            box-shadow: 0 0 10px rgba(161, 136, 127, 0.4);
            background: #fff3e0;
        }

        /* Textarea */
        textarea {
            resize: vertical;
            min-height: 80px;
        }

        /* Buttons */
        button[type="submit"],
        button[type="button"] {
            background: linear-gradient(45deg, #8d6e63, #a1887f);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            margin: 5px 0;
            box-shadow: 0 5px 15px rgba(71, 51, 44, 0.3);
            transition: all 0.3s ease;
        }

        button:hover {
            background: linear-gradient(45deg, #6d4c41, #8d6e63);
            transform: translateY(-2px);
        }

        button:active {
            transform: translateY(0);
        }

        /* Mobile */
        @media (max-width: 480px) {
            body>* {
                padding: 20px;
            }
        }
    </style>

</head>

<body>

    <h2>Pinjam Barang <?= htmlspecialchars($nama_barang) ?></h2>

    <?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
    <?php if ($success) echo "<p style='color:green'>$success</p>"; ?>

    <p>Stok tersedia: <?= $tersedia ?></p>

    <form method="post">
        <label>Nama Peminjam</label>
        <input type="text" name="peminjam" required value="<?= htmlspecialchars($_POST['peminjam'] ?? '') ?>">

        <label>Jumlah</label>
        <input type="number" name="jumlah" min="1" <?= $tersedia > 0 ? "max='$tersedia'" : "" ?> required value="<?= htmlspecialchars($_POST['jumlah'] ?? 1) ?>">

        <label>Catatan</label>
        <textarea name="catatan"><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>

        <label>Tanggal Pinjam</label>
        <input type="date" name="tanggal" required value="<?= htmlspecialchars($_POST['tanggal'] ?? date('Y-m-d')) ?>">

        <button type="submit">Pinjam</button>
        <button type="button" onclick="window.location.href='index.php'">Kembali</button>
    </form>

</body>

</html>