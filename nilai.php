<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nis = $_POST['nis'];
    $mapel = $_POST['mapel'];
    $nilai = $_POST['nilai'];
    $semester = $_POST['semester'];

    mysqli_query($conn,"INSERT INTO nilai(nis,mapel,nilai,semester)
    VALUES('$nis','$mapel','$nilai','$semester')");

    echo "Data Nilai Berhasil Disimpan";
}
?>

<h2>Data Nilai Siswa</h2>

<form method="post">

    NIS :
    <input type="text" name="nis"><br><br>

    Mata Pelajaran :
    <input type="text" name="