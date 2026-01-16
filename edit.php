<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id_mahasiswa='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
        }
        .container {
            width: 400px;
            background: white;
            padding: 20px;
            margin: 80px auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #E9967A;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #E9967A;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #A52A2A;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Data Mahasiswa</h2>

    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?= $d['id_mahasiswa']; ?>">

        Nama
        <input type="text" name="nama" value="<?= $d['nama']; ?>" required>

        NIM
        <input type="text" name="nim" value="<?= $d['nim']; ?>" required>

        Jurusan
        <input type="text" name="jurusan" value="<?= $d['jurusan']; ?>" required>

        Semester
        <input type="text" name="semester" value="<?= $d['semester']; ?>" required>

        Alamat
        <textarea name="alamat" required><?= $d['alamat']; ?></textarea>

        <button type="submit">Update Data</button>
    </form>

    <a href="tampil.php">← Kembali ke Data Mahasiswa</a>
</div>

</body>
</html>