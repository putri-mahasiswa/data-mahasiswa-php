<?php
include 'koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
        }
        .container {
            width: 90%;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background:	#E9967A;
            color: white;
            padding: 10px;
        }
        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .btn {
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        .edit {
            background: #5F9EA0;
        }
        .hapus {
            background: #A52A2A;
        }
        .back {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color:	#E9967A;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Mahasiswa Universitas</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Semester</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['nim']; ?></td>
            <td><?= $d['jurusan']; ?></td>
            <td><?= $d['semester']; ?></td>
            <td><?= $d['alamat']; ?></td>
            <td>
                <a class="btn edit" href="edit.php?id=<?= $d['id_mahasiswa']; ?>">Edit</a>
                <a class="btn hapus" href="hapus.php?id=<?= $d['id_mahasiswa']; ?>"
                   onclick="return confirm('Yakin mau hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <a class="back" href="index.php">← Kembali ke Form</a>
</div>

</body>
</html>