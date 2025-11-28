<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// Ambil data barang untuk konfirmasi
$stmt = $mysqli->prepare("SELECT nama_barang, foto FROM barang WHERE id_barang = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$data = $res->fetch_assoc()) {
    die("Barang tidak ditemukan.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $foto = $data['foto'];

    if (!empty($foto) && file_exists(__DIR__ . '/uploads/' . $foto)) {
        unlink(__DIR__ . '/uploads/' . $foto);
    }

    $stmt = $mysqli->prepare("DELETE FROM barang WHERE id_barang = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        $error = "Gagal menghapus barang: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Hapus Barang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #d7ccc8 0%, #efebe9 100%);
            color: #4e342e;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.92);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            border: 2px solid #a1887f;
        }

        h2 {
            color: #6d4c41;
            margin-bottom: 20px;
            font-size: 2em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .error {
            color: #5d4037;
            background: #efebe9;
            border: 1px solid #bcaaa4;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        p {
            color: #8d6e63;
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        img {
            width: 120px;
            height: auto;
            border-radius: 10px;
            border: 2px solid #a1887f;
            margin-bottom: 10px;
        }

        .muted {
            color: #795548;
            font-style: italic;
            margin-bottom: 10px;
            display: block;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        button[type="submit"] {
            background: linear-gradient(45deg, #8d6e63, #6d4c41);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(93, 64, 55, 0.3);
            margin: 5px;
        }

        button[type="submit"]:hover {
            background: linear-gradient(45deg, #5d4037, #4e342e);
            transform: translateY(-2px);
        }

        .btn-kembali {
            background: linear-gradient(45deg, #a1887f, #bcaaa4);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(161, 136, 127, 0.3);
            margin: 5px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-kembali:hover {
            background: linear-gradient(45deg, #8d6e63, #a1887f);
            transform: translateY(-2px);
        }

        @media (max-width: 480px) {
            .container {
                padding: 20px;
            }

            h2 {
                font-size: 1.5em;
            }

            p {
                font-size: 1em;
            }

            img {
                width: 90px;
            }

            button[type="submit"],
            .btn-kembali {
                padding: 10px 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Hapus Barang</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Apakah Anda yakin ingin menghapus barang "<strong><?= htmlspecialchars($data['nama_barang']) ?></strong>"?</p>

        <?php if (!empty($data['foto']) && file_exists(__DIR__ . '/uploads/' . $data['foto'])): ?>
            <img src="uploads/<?= htmlspecialchars($data['foto']) ?>" alt="Foto Barang"><br>
        <?php else: ?>
            <span class="muted">(Tidak ada foto)</span>
        <?php endif; ?>

        <form method="POST">
            <button type="submit" name="confirm_delete">Ya, Hapus</button>
            <a href="index.php" class="btn-kembali">Kembali</a>
        </form>
    </div>
</body>

</html>