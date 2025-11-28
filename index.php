<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$result = $mysqli->query("SELECT * FROM barang ORDER BY tanggal_masuk DESC");
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Inventaris Barang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #5d3a1a 0%, #d2b48c 100%);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: rgba(160, 120, 80, 0.9);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 1200px;
            text-align: center;
            border: 2px solid #deb887;
            overflow-x: auto;
        }

        h1 {
            color: #ffe4c4;
            margin-bottom: 20px;
            font-size: 2.5em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        p {
            color: #f5deb3;
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        th,
        td {
            border: 1px solid #c19a6b;
            padding: 12px;
            vertical-align: top;
            text-align: left;
        }

        th {
            background: linear-gradient(45deg, #5d3a1a, #8b5a2b);
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #f5f5dc;
        }

        tr:hover {
            background: #ecd9c6;
        }

        img.thumb {
            width: 80px;
            height: auto;
            border-radius: 10px;
            border: 2px solid #deb887;
        }

        .muted {
            color: gray;
            font-style: italic;
        }

        .btn {
            padding: 8px 12px;
            margin: 2px;
            text-decoration: none;
            border-radius: 15px;
            color: white;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s ease;
            display: inline-block;
        }

        .btn-edit {
            background: linear-gradient(45deg, #8b4513, #cd853f);
        }

        .btn-delete {
            background: linear-gradient(45deg, #a0522d, #d2691e);
        }

        .btn-pinjam {
            background: linear-gradient(45deg, #c19a6b, #e6c8a2);
        }

        .btn-kembali {
            background: linear-gradient(45deg, #b8860b, #daa520);
        }

        .btn-kembali:hover {
            background: linear-gradient(45deg, #a67600, #b8860b);
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Inventaris Barang</h1>

        <p>Hallo Selamatt Datangg</p>

        <p>
            <a href="barang_add.php" class="btn btn-edit">Tambah Barang</a> |
            <a href="transaksi.php" class="btn btn-pinjam">Lihat Transaksi</a> |
            <a href="logout.php" class="btn btn-delete">Logout</a>
        </p>

        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>ID Barang</th>
                    <th>Nama Barang</th>
                    <th>Jenis Barang</th>
                    <th>Kode Barang</th>
                    <th>Jumlah</th>
                    <th>Tersedia</th>
                    <th>Tanggal Masuk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if (!empty($row['foto']) && file_exists("uploads/" . $row['foto'])): ?>
                                <img src="uploads/<?= htmlspecialchars($row['foto']) ?>" class="thumb">
                            <?php else: ?>
                                <span class="muted">(Tidak ada foto)</span>
                            <?php endif; ?>
                        </td>

                        <td><?= $row['id_barang'] ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_barang']) ?></td>
                        <td><?= htmlspecialchars($row['kode_barang']) ?></td>
                        <td><?= $row['jumlah'] ?></td>
                        <td><?= $row['tersedia'] ?></td>
                        <td><?= $row['tanggal_masuk'] ?></td>

                        <td>
                            <a href="barang_edit.php?id=<?= $row['id_barang'] ?>" class="btn btn-edit">Edit</a>
                            <a href="barang_delete.php?id=<?= $row['id_barang'] ?>" class="btn btn-delete" onclick="return confirm('Hapus barang?')">Hapus</a>
                            <a href="pinjam.php?id=<?= $row['id_barang'] ?>" class="btn btn-pinjam">Pinjam</a>
                            <a href="pengembalian.php?id=<?= $row['id_barang'] ?>" class="btn btn-kembali">Kembalikan</a>
                        </td>
                    </tr>
                <?php endwhile; ?>

            </tbody>
        </table>

    </div>
</body>

</html>