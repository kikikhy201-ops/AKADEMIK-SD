<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nis   = $_POST['nis'];
    $nama  = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jk    = $_POST['jk'];

    mysqli_query($conn,"INSERT INTO siswa(nis,nama_siswa,kelas,jk)
    VALUES('$nis','$nama','$kelas','$jk')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
</head>
<body>

<h2>Data Siswa</h2>

<form method="post">

    NIS :
    <input type="text" name="nis"><br><br>

    Nama Siswa :
    <input type="text" name="nama"><br><br>

    Kelas :
    <input type="text" name="kelas"><br><br>

    Jenis Kelamin :
    <select name="jk">
        <option>Laki-laki</option>
        <option>Perempuan</option>
    </select><br><br>

    <button type="submit" name="simpan">Simpan</button>

</form>

<hr>

<h3>Data Siswa</h3>

<table border="1" cellpadding="5">
<tr>
    <th>NIS</th>
    <th>Nama Siswa</th>
    <th>Kelas</th>
    <th>Jenis Kelamin</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM siswa");

while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?php echo $d['nis']; ?></td>
    <td><?php echo $d['nama_siswa']; ?></td>
    <td><?php echo $d['kelas']; ?></td>
    <td><?php echo $d['jk']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>