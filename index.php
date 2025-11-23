<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

// Ambil semua barang
$result = $mysqli->query("SELECT * FROM barang ORDER BY tanggal_masuk DESC");
if (!$result) {
    die("Query gagal: " . $mysqli->error);
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventaris Barang</title>
    <link rel="stylesheet" href="assets/style.css">

    <style>
        /* Reset dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

        .container {
            background: rgba(255, 248, 240, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(62, 39, 35, 0.3);
            padding: 40px;
            width: 100%;
            max-width: 1200px;
            text-align: center;
            border: 2px solid #a1887f;
            overflow-x: auto;
        }

        h1 {
            color: #5d4037;
            margin-bottom: 20px;
            font-size: 2.5em;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        p {
            color: #6d4c41;
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(93, 64, 55, 0.2);
        }

        th, td {
            border: 1px solid #a1887f;
            padding: 12px;
            text-align: left;
        }

        th {
            background: linear-gradient(45deg, #8d6e63, #a1887f);
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #efebe9;
        }

        tr:hover {
            background: #d7ccc8;
        }

        img.thumb {
            width: 80px;
            border-radius: 10px;
            border: 2px solid #a1887f;
        }

        .muted {
            color: #795548;
            font-style: italic;
        }

        .btn {
            padding: 8px 12px;
            margin: 2px;
            text-decoration: none;
            border-radius: 15px;
            color: white;
            font-weight: bold;
            transition: .2s ease;
            display: inline-block;
        }

        .btn-edit {
            background: linear-gradient(45deg, #8d6e63, #a1887f);
        }

        .btn-delete {
            background: linear-gradient(45deg, #5d4037, #8d6e63);
        }

        .btn-pinjam {
            background: linear-gradient(45deg, #a1887f, #d7ccc8);
            color: #3e2723;
        }

        .btn-kembali {
            background: linear-gradient(45deg, #6d4c41, #a1887f);
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        @media(max-width: 768px){
            .container {
                padding:20px;
                margin:10px;
            }
            th, td {
                padding:8px;
                font-size:0.9em;
            }
            img.thumb {
                width:60px;
            }
            .btn {
                padding:6px 10px;
                font-size:0.9em;
            }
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
        <?php while ($row = $result->fetch_assoc()):
            $id       = $row['id_barang'] ?? '';
            $nama     = $row['nama_barang'] ?? '';
            $jenis    = $row['Jenis_barang'] ?? '';
            $kode     = $row['kode_barang'] ?? '';
            $jumlah   = (int)($row['jumlah'] ?? 0);
            $tersedia = isset($row['tersedia']) ? (int)$row['tersedia'] : $jumlah;
            $tanggal  = $row['tanggal_masuk'] ?? '';
            $foto     = $row['foto'] ?? null;
        ?>
            <tr>
                <td>
                    <?php if (!empty($foto) && file_exists(__DIR__ . "/uploads/" . $foto)): ?>
                        <img src="uploads/<?= htmlspecialchars($foto) ?>" class="thumb" alt="">
                    <?php else: ?>
                        <span class="muted">(Tidak ada foto)</span>
                    <?php endif; ?>
                </td>

                <td><?= htmlspecialchars($id) ?></td>
                <td><?= htmlspecialchars($nama) ?></td>
                <td><?= htmlspecialchars($jenis) ?></td>
                <td><?= htmlspecialchars($kode) ?></td>
                <td><?= $jumlah ?></td>
                <td><?= $tersedia ?></td>
                <td><?= htmlspecialchars($tanggal) ?></td>

                <td>
                    <a href="barang_edit.php?id=<?= urlencode($id) ?>" class="btn btn-edit">Edit</a>
                    <a href="barang_delete.php?id=<?= urlencode($id) ?>" class="btn btn-delete" onclick="return confirm('Hapus barang?')">Hapus</a>
                    <a href="pinjam.php?id=<?= urlencode($id) ?>" class="btn btn-pinjam">Pinjam</a>

                    <?php if ($jumlah > $tersedia): ?>
                        <a href="kembalikan.php?id=<?= urlencode($id) ?>" class="btn btn-kembali">Kembalikan</a>
                    <?php else: ?>
                        <span class="muted">-</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>
</body>
</html>
