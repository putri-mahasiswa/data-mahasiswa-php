<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
$semester = $_POST['semester'];
$alamat = $_POST['alamat'];

$query = "INSERT INTO mahasiswa (nama, nim, jurusan, semester, alamat)
          VALUES ('$nama', '$nim', '$jurusan', '$semester', '$alamat')";

mysqli_query($koneksi, $query);

header("location:index.php");
?>