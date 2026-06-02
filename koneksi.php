<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "sisteminformasih_akademik"
);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>