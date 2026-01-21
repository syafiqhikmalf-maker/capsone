<?php
include 'config/koneksi.php';

$gejala = $_POST['gejala'];
$tingkat = $_POST['tingkat'];
$durasi = $_POST['durasi'];

$query = "
SELECT p.nama_penyakit, SUM(a.bobot) AS total_bobot
FROM aturan a
JOIN penyakit p ON a.id_penyakit = p.id_penyakit
WHERE a.id_gejala = '$gejala'
AND a.tingkat_keparahan = '$tingkat'
AND a.durasi_gejala = '$durasi'
GROUP BY p.nama_penyakit
ORDER BY total_bobot DESC
LIMIT 1
";

$result = pg_query($conn, $query);
$data = pg_fetch_assoc($result);

echo "Diagnosa: " . $data['nama_penyakit'];
?>
