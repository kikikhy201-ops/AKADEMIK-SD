<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama_guru = $_POST['nama_guru'];
    $mapel = $_POST['mapel'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($conn,"INSERT INTO guru(nama_guru,mapel,no_hp)
    VALUES('$nama_guru','$mapel','$no_hp')");

    echo "Data Guru Berhasil Disimpan";
}
?>

<h2>Data Guru</h2>

<form method="post">

    Nama Guru :
    <input type="text" name="nama_guru"><br><br>

    Mata Pelajaran :
    <input type="text" name="mapel"><br><br>

    No HP :
    <input type="text" name="no_hp"><br><br>

    <input type="submit" name="simpan" value="Simpan">

</form>