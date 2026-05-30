<?php

require 'config/database.php';

$id = $_GET['id'];

$siswa = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM siswa
WHERE id='$id'"
)
);

if(!$siswa){

die("
<h2 align='center'>
DOKUMEN TIDAK VALID
</h2>
");

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Verifikasi Dokumen</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>

DOKUMEN ASLI

</h3>

</div>

<div class="card-body">

<table class="table">

<tr>
<td>Nama</td>
<td><?= $siswa['nama'] ?></td>
</tr>

<tr>
<td>NIS</td>
<td><?= $siswa['nis'] ?></td>
</tr>

<tr>
<td>NISN</td>
<td><?= $siswa['nisn'] ?></td>
</tr>

<tr>
<td>Kelas</td>
<td><?= $siswa['kelas'] ?></td>
</tr>

<tr>
<td>Status</td>
<td>
<b class="text-success">
<?= $siswa['status'] ?>
</b>
</td>
</tr>

<tr>
<td>Nomor SKL</td>
<td>
<?= $siswa['nomor_skl'] ?>
</td>
</tr>

</table>

</div>

</div>

</div>

</body>
</html>