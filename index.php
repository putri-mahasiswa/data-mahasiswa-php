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
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Data Mahasiswa</h2>

    <form action="simpan.php" method="post">
        Nama
        <input type="text" name="nama" required>

        NIM
        <input type="text" name="nim" required>

        Jurusan
        <input type="text" name="jurusan" required>

        Semester
        <input type="text" name="semester" required>

        Alamat
        <textarea name="alamat" required></textarea>

        <button type="submit">Simpan</button>
    </form>

    <a href="tampil.php">Lihat Data Mahasiswa</a>
</div>

</body>
</html>