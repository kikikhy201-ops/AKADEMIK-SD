<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];

    mysqli_query($conn,"INSERT INTO absensi(nama_siswa,kelas,tanggal,keterangan)
    VALUES('$nama_siswa','$kelas','$tanggal','$keterangan')");

    echo "Data Absensi Berhasil Disimpan";
}
?>

<h2>Data Absensi Siswa</h2>

<form method="post">

    Nama Siswa :
    <input type="