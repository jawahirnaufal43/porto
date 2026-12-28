<?php
$conn = mysqli_connect("localhost", "root", "", "db_sederhana");

if (!$conn) {
    die("Gagal konek ke database: " . mysqli_connect_error());
}
?>