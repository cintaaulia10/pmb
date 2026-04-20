<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login_admin.php");
    exit;
}

$namaAdmin = $_SESSION['nama'] ?? 'Admin';

$conn = mysqli_connect("localhost","root","","pmb_db");
if(!$conn){
    die("Koneksi gagal: ".mysqli_connect_error());
}

/* AUTO INSERT SOAL */
$cek = mysqli_query($conn,"SELECT COUNT(*) as total FROM soal");
$dataCek = mysqli_fetch_assoc($cek);

if($dataCek['total'] == 0){

$defaultSoal = [

["Apa nama planet terbesar di tata surya?",
"Bumi",
"Mars",
"Jupiter",
"Venus","C"],

["Siapa presiden pertama Indonesia?",
"Soeharto",
"Ir. Soekarno",
"B.J. Habibie",
"Joko Widodo","B"],

["Bahasa pemrograman yang umum digunakan untuk membuat website adalah?",
"HTML, CSS, dan JavaScript",
"Microsoft Word",
"CorelDRAW",
"Adobe Photoshop","A"],

["Apa arti dari semboyan Bhinneka Tunggal Ika?",
"Bersatu kita teguh",
"Berbeda-beda tetapi tetap satu",
"Gotong royong bersama",
"Keadilan sosial bagi rakyat","B"],

["Ibu kota negara Indonesia adalah?",
"Bandung",
"Surabaya",
"Jakarta",
"Medan","C"],

["Apa yang dimaksud dengan demokrasi?",
"Pemerintahan oleh raja",
"Pemerintahan oleh militer",
"Sistem pemerintahan dari rakyat, oleh rakyat, dan untuk rakyat",
"Sistem tanpa aturan","C"],

["Siapa yang menjahit bendera Merah Putih pertama kali?",
"R.A. Kartini",
"Fatmawati",
"Cut Nyak Dien",
"Martha Christina Tiahahu","B"],

["Tanggal berapa Indonesia merdeka?",
"1 Juni 1945",
"17 Agustus 1945",
"28 Oktober 1928",
"10 November 1945","B"],

["Apa fungsi dari database dalam aplikasi?",
"Menggambar tampilan",
"Menjalankan komputer",
"Menyimpan dan mengelola data",
"Menghubungkan internet","C"],

["Apa fungsi dari XAMPP dalam pengembangan web?",
"Membuat desain UI",
"Server lokal untuk menjalankan website",
"Mengedit gambar",
"Menghapus file","B"]

];
foreach($defaultSoal as $s){
mysqli_query($conn,"INSERT INTO soal
(pertanyaan,opsi_a,opsi_b,opsi_c,opsi_d,jawaban_benar)
VALUES('$s[0]','$s[1]','$s[2]','$s[3]','$s[4]','$s[5]')");
}
}

/* HAPUS */
if(isset($_GET['hapus'])){
mysqli_query($conn,"DELETE FROM soal WHERE id='$_GET[hapus]'");
header("Location: kelola_soal.php");
exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Soal</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

:root{
    --box-blue:#e7f0ff;
    --border-blue:#cfe2ff;
    --text:#334155;
}

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

/* BODY */
body{
    min-height:100vh;
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    color: var(--text);
}

/* TOPBAR */
.topbar{
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    color:white;
    height:60px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 25px;
}

.topbar-left{
    display:flex;
    align-items:center;
    gap:15px;
}

.topbar-left img{
    height:65px;
}

.topbar-left h2{
    font-size:18px;
    font-weight:600;
}

.topbar-right{
    font-weight:600;
}

/* SIDEBAR */
.sidebar{
    background:#dbe4f3;
    min-height:100vh;
    padding:15px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 12px;
    margin-bottom:6px;
    color:#1e3a8a;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
}

.sidebar a.active,
.sidebar a:hover{
    background:#c7d7f2;
}

/* CONTENT */
.content{
    padding:25px;
}

/* BOX */
.box{
    background: var(--box-blue);
    border:1px solid var(--border-blue);
    border-radius:20px;
    padding:25px;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header h5{
    font-weight:600;
}

/* BUTTON */
.btn-tambah{
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:white;
    padding:10px 18px;
    border-radius:12px;
    text-decoration:none;
    font-size:14px;
}

/* SOAL CARD (VERTICAL) */
.soal-card{
    background:white;
    border-radius:12px;
    padding:18px;
    margin-bottom:18px;
    box-shadow:0 10px 30px rgba(13,110,253,0.08);
}

/* HEADER SOAL */
.soal-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:10px;
}

.soal-header strong{
    font-weight:500;
}

/* OPSI KE BAWAH */
.opsi{
    margin-top:10px;
    padding-left:20px;
    line-height:1.8;
}

/* BUTTON AKSI */
.aksi{
    display:flex;
    gap:5px;
}

.aksi-btn{
    border:none;
    padding:6px 10px;
    border-radius:8px;
    text-decoration:none;
    font-size:13px;
}

.edit-btn{
    background:#ede9fe;
    color:#5b21b6;
}

.delete-btn{
    background:#fce7f3;
    color:#9d174d;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="topbar">
    <div class="topbar-left">
        <img src="logo.png" alt="Logo">
        <h2>Universitas Dharma Bakti</h2>
    </div>
    <div class="topbar-right">Admin PMB</div>
</div>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar">
    <a href="dashboard_admin.php">📊 Dashboard</a>
    <a href="calon_maba.php">👥 Data Calon Maba</a>
    <a class="active">📝 Soal Tes</a>
    <a href="list_user.php">📋 Daftar Peserta</a>
    <a href="list_hasil.php">📈 Hasil Tes</a>
    <a href="generate_nim.php">🆔 Generate NIM</a>
    <a href="daftar_ulang_admin.php">📂 Daftar Ulang</a>
    <a href="logout.php" class="mt-4 text-danger">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="col-md-10 content">

<div class="box">

<div class="header">
    <h5>Kelola Soal Tes</h5>
    <a href="tambah_soal.php" class="btn-tambah">
        <i class="bi bi-plus"></i> Tambah Soal
    </a>
</div>

<?php
$no = 1;
$data = mysqli_query($conn,"SELECT * FROM soal ORDER BY id ASC");

while($row = mysqli_fetch_assoc($data)){
?>

<div class="soal-card">

<div class="soal-header">
<strong><?= $no++; ?>. <?= $row['pertanyaan']; ?></strong>

<div class="aksi">
<a href="edit_soal.php?id=<?= $row['id']; ?>" class="aksi-btn edit-btn">✏️</a>
<a href="?hapus=<?= $row['id'] ?>" class="aksi-btn delete-btn" onclick="return confirm('Hapus soal ini?')">🗑️</a>
</div>
</div>

<div class="opsi">
A. <?= $row['opsi_a']; ?><br>
B. <?= $row['opsi_b']; ?><br>
C. <?= $row['opsi_c']; ?><br>
D. <?= $row['opsi_d']; ?><br>

<small style="color:#16a34a;">
Jawaban Benar: <?= $row['jawaban_benar']; ?>
</small>
</div>

</div>

<?php } ?>

</div>
</div>

</div>
</div>

</body>
</html>