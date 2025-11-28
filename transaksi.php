<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$query = "
    SELECT t.id_transaksi, b.nama_barang, t.peminjam, t.jenis, t.jumlah, t.catatan, t.tanggal
    FROM transaksi t
    JOIN barang b ON t.barang_id = b.id_barang
    ORDER BY t.tanggal DESC
";
$result = $mysqli->query($query);
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Riwayat Transaksi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #d7ccc8 0%, #efebe9 100%);
            /* coklat muda */
            color: #4e342e;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 40px;
            width: 100%;
            max-width: 1200px;
            text-align: center;
            border: 2px solid #a1887f;
            /* coklat */
            overflow-x: auto;
        }

        h1 {
            color: #6d4c41;
            margin-bottom: 20px;
            font-size: 2.5em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        p {
            color: #8d6e63;
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            border: 1px solid #a1887f;
            /* coklat */
            padding: 12px;
            vertical-align: top;
            text-align: left;
        }

        th {
            background: linear-gradient(45deg, #6d4c41, #8d6e63);
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #efebe9;
            /* coklat muda */
        }

        tr:hover {
            background: #d7ccc8;
            /* hover coklat */
        }

        .pinjam {
            color: #5d4037;
            font-weight: bold;
        }

        .kembali {
            color: #8d6e63;
            font-weight: bold;
        }

        .button {
            padding: 10px 15px;
            margin: 5px;
            text-decoration: none;
            border-radius: 15px;
            color: white;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s ease;
            display: inline-block;
            background: linear-gradient(45deg, #6d4c41, #8d6e63);
        }

        .button:hover {
            background: linear-gradient(45deg, #4e342e, #6d4c41);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 10px;
            }

            h1 {
                font-size: 2em;
            }

            th,
            td {
                padding: 8px;
                font-size: 0.9em;
            }

            .button {
                padding: 8px 12px;
                font-size: 0.9em;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Riwayat Transaksi</h1>

        <p><a class="button" href="index.php">Kembali ke Inventaris</a></p>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Peminjam</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Catatan</th>
                <th>Tanggal</th>
            </tr>
            <?php
            $no = 1;
            while ($row = $result->fetch_assoc()):
                $jenisClass = $row['jenis'] === 'pinjam' ? 'pinjam' : 'kembali';
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($row['peminjam']) ?></td>
                    <td class="<?= $jenisClass ?>"><?= htmlspecialchars($row['jenis']) ?></td>
                    <td><?= (int)$row['jumlah'] ?></td>
                    <td><?= htmlspecialchars($row['catatan']) ?></td>
                    <td><?= $row['tanggal'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>