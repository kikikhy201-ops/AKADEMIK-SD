<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama_kelas = $_POST['nama_kelas'];
    $wali_kelas = $_POST['wali_kelas'];

    mysqli_query($conn,"INSERT INTO kelas(nama_kelas,wali_kelas)
    VALUES('$nama_kelas','$wali_kelas')");

    echo "Data Kelas Berhasil Disimpan";
}
?>

<h2>Data Kelas</h2>

<form method="post">

    Nama Kelas :
    <input type="text" name="nama_kelas"><br><br>

    Wali Kelas :
    <input type="text" name="wali_kelas"><br><br>

    <input type="submit" name="simpan" value="Simpan">

</form>