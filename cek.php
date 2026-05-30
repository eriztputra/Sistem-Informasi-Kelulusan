<?php

include 'config/database.php';

$nisn = $_POST['nisn'];

$tanggal_lahir =
$_POST['tanggal_lahir'];

$data = mysqli_query(
$conn,
"SELECT * FROM siswa

WHERE nisn='$nisn'

AND tanggal_lahir='$tanggal_lahir'"
);

$siswa =
mysqli_fetch_assoc($data);

if(!$siswa){

echo "

<div style='
padding:20px;
font-family:Arial'>

Data tidak ditemukan

</div>

";

exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>

Hasil Kelulusan

</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/kelulusan.css">

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-8 mt-5">

<div class="card kelulusan-card p-4">

<h2 class="text-center">

HASIL KELULUSAN

</h2>

<hr>

<table class="table">

<tr>

<td>NIS</td>

<td>

<?= $siswa['nis'] ?>

</td>

</tr>

<tr>

<td>NISN</td>

<td>

<?= $siswa['nisn'] ?>

</td>

</tr>

<tr>

<td>Nama</td>

<td>

<?= $siswa['nama'] ?>

</td>

</tr>

<tr>

<td>Kelas</td>

<td>

<?= $siswa['kelas'] ?>

</td>

</tr>

</table>

<?php if(
$siswa['status']=='LULUS'
): ?>

<div class="lulus text-center">

<h1>

SELAMAT

</h1>

<h2>

ANDA DINYATAKAN LULUS

</h2>

</div>

<?php else: ?>

<div class="tidak-lulus text-center">

<h1>

MOHON MAAF

</h1>

<h2>

ANDA TIDAK LULUS

</h2>

</div>

<?php endif; ?>

<br>

<a
href="index.php"
class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

</div>

</body>

</html>