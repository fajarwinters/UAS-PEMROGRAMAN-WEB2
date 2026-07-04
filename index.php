<?php
$conn = mysqli_connect("localhost","root","","paspor");

$pesan = "";
$warna = "";

if(isset($_POST['daftar'])){
    $no = $_POST['no'];
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];

    $hari = date('l', strtotime($tanggal));
    $jam = date('H:i:s');

    $cek = mysqli_query($conn,"SELECT COUNT(*) as total FROM daftar WHERE tanggal='$tanggal'");
    $data = mysqli_fetch_assoc($cek);

    if($data['total'] >= 5){
        $pesan="Kuota tanggal tersebut sudah penuh!";
        $warna="danger";
    }else{
        mysqli_query($conn,"INSERT INTO daftar VALUES('','$no','$nama','$tanggal','$hari','$jam')");
        $pesan="Pendaftaran berhasil!";
        $warna="success";
    }
}

if(isset($_POST['ulang'])){
    $nama=$_POST['nama'];
    $ktp=$_POST['ktp'];
    $kk=$_POST['kk'];
    $ijazah=$_POST['ijazah'];

    if($ktp=='ada' && $kk=='ada' && $ijazah=='ada'){
        $ket="OK";
        $q=mysqli_query($conn,"SELECT MAX(no_antrian) as max FROM daftar_ulang");
        $d=mysqli_fetch_assoc($q);
        $antrian=$d['max']+1;
    }else{
        $ket="Tidak";
        $antrian=0;
    }

    mysqli_query($conn,"INSERT INTO daftar_ulang VALUES('','$nama','$ktp','$kk','$ijazah','$ket','$antrian')");
    $pesan="Daftar ulang berhasil!";
    $warna="primary";
}

if(isset($_POST['urus'])){
    $antrian=$_POST['antrian'];
    $nama=$_POST['nama'];
    $berkas=$_POST['berkas'];

    if($berkas=="lengkap"){
        $status="Diterima";
        $bayar=355000;
    }else{
        $status="Ditolak";
        $bayar=0;
    }

    mysqli_query($conn,"INSERT INTO pengurusan VALUES('','$antrian','$nama','$berkas','$status','$bayar')");
    $pesan="Pengurusan selesai!";
    $warna="warning";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<title>Sistem Pengajuan Paspor</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
font-family:Poppins;
background:linear-gradient(120deg,#2193b0,#6dd5ed);
}

.card{
border:none;
border-radius:18px;
box-shadow:0 10px 25px rgba(0,0,0,.15);
transition:.3s;
}

.card:hover{
transform:translateY(-5px);
}

.btn{
border-radius:30px;
}

.table{
border-radius:15px;
overflow:hidden;
}

h2{
font-weight:bold;
}

.title{
color:white;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container py-5">

<h2 class="text-center title mb-4">
<i class="fa-solid fa-passport"></i>
SISTEM PENGAJUAN PASPOR
</h2>

<?php
if($pesan!=""){
?>
<div class="alert alert-<?= $warna ?>">
<?= $pesan ?>
</div>
<?php } ?>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card">

<div class="card-header bg-primary text-white">
<i class="fa fa-user-plus"></i>
Pendaftaran
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>No Pendaftaran</label>
<input class="form-control" name="no" required>
</div>

<div class="mb-3">
<label>Nama</label>
<input class="form-control" name="nama" required>
</div>

<div class="mb-3">
<label>Tanggal</label>
<input class="form-control" type="date" name="tanggal" required>
</div>

<button class="btn btn-primary w-100" name="daftar">
<i class="fa fa-save"></i>
Simpan
</button>

</form>

</div>
</div>
</div>

<div class="col-md-4 mb-4">

<div class="card">

<div class="card-header bg-success text-white">
<i class="fa fa-repeat"></i>
Daftar Ulang
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input class="form-control" name="nama">
</div>

<div class="mb-3">
<label>KTP</label>
<select class="form-select" name="ktp">
<option>ada</option>
<option>tidak</option>
</select>
</div>

<div class="mb-3">
<label>KK</label>
<select class="form-select" name="kk">
<option>ada</option>
<option>tidak</option>
</select>
</div>

<div class="mb-3">
<label>Ijazah</label>
<select class="form-select" name="ijazah">
<option>ada</option>
<option>tidak</option>
</select>
</div>

<button class="btn btn-success w-100" name="ulang">
<i class="fa fa-check"></i>
Proses
</button>

</form>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card">

<div class="card-header bg-warning">
<i class="fa fa-folder-open"></i>
Pengurusan
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>No Antrian</label>
<input class="form-control" type="number" name="antrian">
</div>

<div class="mb-3">
<label>Nama</label>
<input class="form-control" name="nama">
</div>

<div class="mb-3">
<label>Berkas</label>

<select class="form-select" name="berkas">
<option>lengkap</option>
<option>tidak</option>
</select>

</div>

<button class="btn btn-warning w-100" name="urus">
<i class="fa fa-folder"></i>
Proses
</button>

</form>

</div>

</div>

</div>

</div>

<div class="card">

<div class="card-header bg-dark text-white">
<i class="fa fa-table"></i>
Data Pendaftaran
</div>

<div class="card-body table-responsive">

<table class="table table-hover table-bordered align-middle">

<thead class="table-primary">

<tr>

<th>No</th>
<th>Nama</th>
<th>Tanggal</th>
<th>Hari</th>
<th>Jam</th>

</tr>

</thead>

<tbody>

<?php
$data=mysqli_query($conn,"SELECT * FROM daftar");

while($d=mysqli_fetch_array($data)){
?>

<tr>

<td>
<span class="badge bg-primary">
<?= $d['no_daftar'] ?>
</span>
</td>

<td><?= $d['nama'] ?></td>

<td><?= $d['tanggal'] ?></td>

<td><?= $d['hari'] ?></td>

<td><?= $d['jam'] ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>