<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
$semester = $_POST['semester'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi,
"UPDATE mahasiswa SET
 nama='$nama',
 nim='$nim',
 jurusan='$jurusan',
 semester='$semester',
 alamat='$alamat'
 WHERE id_mahasiswa='$id'"
);

header("location:tampil.php");
?>