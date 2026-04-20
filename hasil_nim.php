<?php
session_start();

$conn = mysqli_connect("localhost","root","","pmb_db");

if(!$conn){
    die("Koneksi gagal: ".mysqli_connect_error());
}

$email = $_SESSION['email'] ?? '';

if(!$email){
    header("Location: login.php");
    exit;
}

// ambil data user
$query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' LIMIT 1");
$user = mysqli_fetch_assoc($query);

if(!$user){
    die("User tidak ditemukan");
}

$user_id = $user['id'];

// =======================
// UPLOAD FOTO
// =======================
if(isset($_FILES['foto']) && !empty($_FILES['foto']['name'])){

    $uploadDir = "uploads/";

    if(!is_dir($uploadDir)){
        mkdir($uploadDir, 0777, true);
    }

    $namaFile = time() . "_" . $_FILES['foto']['name'];
    $tmp      = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp, $uploadDir.$namaFile);

    mysqli_query($conn,"
        UPDATE users SET foto='$namaFile'
        WHERE id='$user_id'
    ");

    header("Location: hasil_nim.php");
    exit;
}

// =======================
// GENERATE NIM OTOMATIS (VERSI FINAL LU)
// =======================
if(empty($user['nim'])){

    $tahun       = date("Y");
    $tahunLahir  = date("y", strtotime($user['tanggal_lahir']));

    $prodi = strtolower(trim($user['prodi']));

    switch($prodi){
        case 'teknik informatika': $kodeProdi = "01"; break;
        case 'sistem informasi':  $kodeProdi = "02"; break;
        case 'manajemen':         $kodeProdi = "03"; break;
        case 'akuntansi':         $kodeProdi = "04"; break;
        default:                  $kodeProdi = "00";
    }

    $nomorTes     = $user['nomor_tes'];
    $duaDigitTes  = str_pad(substr($nomorTes, -2), 2, "0", STR_PAD_LEFT);

    $nim = $tahun . $tahunLahir . $kodeProdi . $duaDigitTes;

    mysqli_query($conn,"
        UPDATE users SET nim='$nim' WHERE id='$user_id'
    ");

    $user['nim'] = $nim;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kartu Mahasiswa</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
:root{
    --primary:#1e3a8a;
    --text:#334155;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

/* BACKGROUND */
body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    position:relative;
    overflow:hidden;
}

body::before{
    content:"";
    position:absolute;
    width:700px;
    height:700px;
    background:rgba(255,255,255,0.08);
    border-radius:50%;
    top:-200px;
    right:-200px;
}

body::after{
    content:"";
    position:absolute;
    width:600px;
    height:600px;
    background:rgba(255,255,255,0.05);
    border-radius:50%;
    bottom:-250px;
    left:-250px;
}

/* KARTU */
.ktm{
    width:520px;
    min-height:320px; 
    border-radius:18px;
    overflow:hidden;
    background:#ffffff;
    box-shadow:0 20px 45px rgba(0,0,0,0.25);
}

/* HEADER */
.ktm-header{
    background:linear-gradient(90deg,#1e3a8a,#2563eb);
    color:white;
    padding:14px 18px;
    display:flex;
    align-items:center;
    gap:12px;
}

.ktm-header img{
    width:50px;
}

.ktm-header h4{
    font-size:14px;
    font-weight:600;
}

.ktm-header small{
    font-size:11px;
    opacity:0.85;
}

/* BODY */
.ktm-body{
    display:flex;
    padding:25px;
}

.foto{
    width:125px;          
    height:170px;         
    border-radius:12px;
    overflow:hidden;
    background:#e5e7eb;
    position:relative;
    cursor:pointer;
    border:2px dashed #cbd5e1;
    display:flex;
    align-items:center;
    justify-content:center;
}

.foto img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* overlay tulisan tengah */
.overlay{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.65);
    color:white;
    font-size:13px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    opacity:0;
    transition:0.3s;
    padding:10px;
    font-weight:500;
}

/* muncul saat hover */
.foto:hover .overlay{
    opacity:1;
}

/* sembunyiin input */
.foto input{
    display:none;
}

/* DATA GRID */
.data{
    margin-left:16px;
    flex:1;
    display:grid;
    grid-template-columns: 140px 10px 1fr;
    row-gap:10px;
}

/* LABEL */
.label{
    font-size:14px;
    font-weight:600;
    color:#334155;
}

/* TITIK DUA */
.separator{
    text-align:center;
    font-size:14px;
    color:#334155;
}

/* VALUE */
.value{
    font-size:13px;
    color:#334155;
}

/* NIM */
.value.nim{
    font-size:15px;
    color:#1e3a8a;
    font-weight:600;
    letter-spacing:1px;
}

/* BUTTON */
.btn{
    text-align:center;
    margin-top:25px;
}

button{
    padding:10px 22px;
    border:none;
    border-radius:25px;
    background:#1e3a8a;
    color:white;
    font-weight:500;
    cursor:pointer;
}

/* PRINT */
@media print{
    button{display:none;}
    body{background:white;}
}
</style>
</head>

<body>

<div>

<div class="ktm">

    <!-- HEADER -->
    <div class="ktm-header">
        <img src="logo.png">
        <div>
            <h4>UNIVERSITAS DHARMA BAKTI</h4>
            <small>Kartu Tanda Mahasiswa</small>
        </div>
    </div>

    <!-- BODY -->
    <div class="ktm-body">

        <!-- FOTO -->
<form method="post" enctype="multipart/form-data">
    <label class="foto">
        <img src="uploads/<?= !empty($user['foto']) ? $user['foto'] : 'default.png' ?>">

        <div class="overlay">
            Klik untuk menambahkan foto
        </div>

        <input type="file" name="foto" onchange="this.form.submit()">
    </label>
</form>

<div class="data">

    <div class="label">Nama</div>
    <div class="separator">:</div>
    <div class="value"><?= $user['nama'] ?></div>

    <div class="label">NIM</div>
    <div class="separator">:</div>
    <div class="value nim"><?= $user['nim'] ?></div>

    <div class="label">Tempat, Tgl Lahir</div>
    <div class="separator">:</div>
    <div class="value">
        <?= date('d-m-Y', strtotime($user['tanggal_lahir'])) ?>
    </div>

    <div class="label">Prodi</div>
    <div class="separator">:</div>
    <div class="value"><?= $user['prodi'] ?></div>

    <div class="label">Alamat</div>
    <div class="separator">:</div>
    <div class="value"><?= $user['alamat'] ?: '-' ?></div>

</div>

    </div>

</div>

<div class="btn">
    <button onclick="window.print()">Cetak / Simpan PDF</button>
</div>

</div>

</body>
</html>