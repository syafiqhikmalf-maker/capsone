<?php
$conn = pg_connect("host=localhost dbname=sistem_pakar user=postgres password=PASSWORDKAMU");

if (!$conn) {
    die("Koneksi gagal");
}
?>
