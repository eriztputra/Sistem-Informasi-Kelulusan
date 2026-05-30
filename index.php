<?php

include 'config/database.php';

$sekolah = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM sekolah LIMIT 1"
)
);

$pengaturan = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM pengaturan LIMIT 1"
)
);

$siswa = null;
$pesan = '';

if(isset($_POST['cari'])){

    $nis = trim($_POST['nis']);

    $query = mysqli_query(
    $conn,
    "SELECT * FROM siswa
    WHERE nis='$nis'"
    );

    if(mysqli_num_rows($query) > 0){

        $siswa = mysqli_fetch_assoc($query);

    }else{

        $pesan = "
        <div class='alert alert-danger'>
        NIS tidak ditemukan.
        </div>
        ";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<title>
Pengumuman Kelulusan
</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card-kelulusan{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 25px rgba(0,0,0,.1);
}

.logo{
    max-width:120px;
}

.foto{
    width:150px;
    height:180px;
    object-fit:cover;
    border-radius:10px;
}

.status-lulus{
    background:#198754;
    color:white;
    padding:10px 20px;
    border-radius:10px;
    font-weight:bold;
}

.status-tidak{
    background:#dc3545;
    color:white;
    padding:10px 20px;
    border-radius:10px;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card card-kelulusan">

<div class="card-body text-center">

<?php if(!empty($sekolah['logo'])): ?>

<img
src="uploads/logo/<?= $sekolah['logo'] ?>"
class="logo mb-3">

<?php endif; ?>

<h2>

<?= $sekolah['nama_sekolah'] ?>

</h2>

<p>

<?= $sekolah['alamat'] ?>

</p>

<hr>

<h4>

PENGUMUMAN KELULUSAN

</h4>

<?php

$tanggal_pengumuman =
strtotime($pengaturan['tanggal_pengumuman']);

if(time() < $tanggal_pengumuman){

?>

<div class="alert alert-warning mt-3">

Pengumuman belum dibuka.

<br>

Tanggal Pengumuman:

<b>

<?= date(
'd F Y H:i',
$tanggal_pengumuman
) ?>

</b>

</div>

<?php } else { ?>

<form method="post">

<div class="input-group mt-4">

<input
type="text"
name="nis"
class="form-control form-control-lg"
placeholder="Masukkan NIS"
required>

<button
type="submit"
name="cari"
class="btn btn-primary">

Cari

</button>

</div>

</form>

<?= $pesan ?>

<?php if($siswa): ?>

<hr>

<?php

$foto =
!empty($siswa['foto'])
?
"uploads/siswa/".$siswa['foto']
:
"assets/img/no-image.png";

?>

<img
src="<?= $foto ?>"
class="foto mb-3">

<h4>

<?= $siswa['nama'] ?>

</h4>

<table class="table table-bordered mt-3">

<tr>
<th width="200">NIS</th>
<td><?= $siswa['nis'] ?></td>
</tr>

<tr>
<th>NISN</th>
<td><?= $siswa['nisn'] ?></td>
</tr>

<tr>
<th>Kelas</th>
<td><?= $siswa['kelas'] ?></td>
</tr>

<tr>
<th>Nomor SKL</th>
<td><?= $siswa['nomor_skl'] ?></td>
</tr>

</table>

<?php if($siswa['status']=='LULUS'): ?>

<div class="status-lulus">

SELAMAT ANDA DINYATAKAN LULUS

</div>

<?php else: ?>

<div class="status-tidak">

ANDA DINYATAKAN TIDAK LULUS

</div>

<?php endif; ?>

<br><br>

<a
href="admin/cetak_skl.php?id=<?= $siswa['id'] ?>"
target="_blank"
class="btn btn-success">

🖨 Cetak SKL

</a>

<?php endif; ?>

<?php } ?>

</div>

</div>

</div>

</div>

</div>

</body>
</html>