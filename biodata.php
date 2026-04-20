<?php
session_start();

$conn = mysqli_connect("localhost","root","","pmb_db");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

$nomor_tes = $_SESSION['nomor_tes'] ?? '';
$namaUser = $_SESSION['nama'] ?? 'User';
$showTes = false;
$success = false;

// ambil data dari database
$data = [];

if($nomor_tes){
    $ambil = mysqli_query($conn, "SELECT * FROM users WHERE nomor_tes='$nomor_tes'");
    $data = mysqli_fetch_assoc($ambil);
}

// ================= SIMPAN =================
if (isset($_POST['simpan'])) {

    $_SESSION['biodata'] = $_POST;
    $_SESSION['nama'] = $_POST['nama'];
    $namaUser = $_POST['nama'];

    $data = $_POST;
    $showTes = true;
    $success = true;

    if($nomor_tes){

        $nama = $_POST['nama'];
        $nisn = $_POST['nisn'] ?? '';
        $tempat_lahir = $_POST['tempat_lahir'] ?? '';
        $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
        $prodi = $_POST['prodi'] ?? '';
        $jk = $_POST['jk'] ?? '';
        $sekolah = $_POST['sekolah'] ?? '';
        $hp = $_POST['hp'] ?? '';
        $nama_ortu = $_POST['nama_ortu'] ?? '';
        $hp_ortu = $_POST['hp_ortu'] ?? '';
        $alamat = $_POST['alamat'] ?? '';

        mysqli_query($conn, "UPDATE users SET
            nama='$nama',
            nisn='$nisn',
            prodi='$prodi',
            sekolah='$sekolah',
            alamat='$alamat',
            tanggal_lahir='$tanggal_lahir',
            nama_ortu='$nama_ortu',
            hp_ortu='$hp_ortu',
            status='seleksi'
            WHERE nomor_tes='$nomor_tes'
        ");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Isi Biodata</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
    --primary: #1E63B5;
    --secondary: #2A7BE4;
    --accent: #E8F1FD;
    --bg: #F4F7FB;
    --card: #FFFFFF;
    --border: #E5E7EB;
    --text: #1F2937;
    --text-muted: #6B7280;
    --text-light:#4B5563;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:var(--bg);
    color:var(--text);
    font-size:15px;
}

/* ===== HEADER ===== */

.dashboard-header{
    background: linear-gradient(90deg,var(--primary),var(--secondary));
    padding:4px 40px;
    display:flex;
    align-items:center;
    color:white;
}

.header-left{
    display:flex;
    align-items:center;
    gap:12px;
}

.header-left img{
    height:68px;
}

.header-left span{
    font-size:16px;
    font-weight:600;
}

/* ===== LAYOUT ===== */

.dashboard-body{
    display:flex;
    min-height:calc(100vh - 60px);
}

/* ===== SIDEBAR ===== */

.sidebar{
    width:230px;
    background:white;
    border-right:1px solid var(--border);
    padding:20px 0;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px 24px;
    font-size:13px;
    color:var(--text);
    text-decoration:none;
    position:relative;
    transition:0.3s;
}

.sidebar a i{
    font-size:16px;
    width:20px;
}

.sidebar a:hover{
    background:var(--accent);
    color:var(--primary);
    padding-left:24px;
}

.sidebar a.active{
    background:var(--accent);
    color:var(--primary);
    font-weight:500;
}

.sidebar a.active::before{
    content:"";
    position:absolute;
    left:0;
    top:0;
    height:100%;
    width:4px;
    background:var(--primary);
    border-radius:0 4px 4px 0;
}

/* ===== CONTENT ===== */

.content{
    flex:1;
    padding:30px;
}

.content h5{
    font-size:18px;
    font-weight:600;
    margin-bottom:5px;
}

.desc{
    font-size:13px;
    color:var(--text-muted);
    margin-bottom:20px;
}

/* ===== CARD ===== */

.content-box{
    background:white;
    border:1px solid var(--border);
    border-radius:14px;
    padding:22px;
    margin-bottom:25px;
    transition:0.35s ease;
}

.content-box:hover{
    transform:none;
    box-shadow:none;
}
/* ===== FORM ===== */

label{
    font-size:13px;
    margin-bottom:3px;
}

.form-control,
.form-select{
    font-size:13px;
    border-radius:8px;
    border:1px solid var(--border);
}

.form-control:focus,
.form-select:focus{
    border-color:var(--secondary);
    box-shadow:0 0 0 2px rgba(42,123,228,0.1);
}

/* ===== BUTTON ===== */

.btn-data{
    background:linear-gradient(90deg,var(--secondary),var(--primary));
    color:white;
    padding:8px 20px;
    border-radius:25px;
    text-decoration:none;
    font-weight:500;
    font-size:14px;
    border:none;
    transition:0.3s;
}

.btn-data:hover{
    transform:none;
    box-shadow:none;
}

/* ===== ALERT ===== */

.alert{
    font-size:13px;
    border-radius:10px;
}

/* ===== BOX TES ===== */

.center-box{
    max-width:480px;
    margin:40px auto;
    text-align:center;
}

/* ===== LIST TES ===== */

ul.tes-list{
    list-style-type:disc;
    padding-left:20px;
    color:var(--text-light);
    font-size:14px;
    font-weight:400;
}

ul.tes-list li{
    margin-bottom:8px;
}

/* ===== FOOTER ===== */

footer{
    text-align:center;
    padding:15px;
    background:white;
    border-top:1px solid var(--border);
    color:var(--text-muted);
    font-size:13px;
}
</style>
</head>

<body>

<div class="dashboard-wrapper">

<div class="dashboard-header">
    <div class="header-left">
        <img src="logo.png">
        <span>Universitas Dharma Bakti</span>
    </div>
</div>

<div class="dashboard-body">

<div class="sidebar">
    <a href="dashboard.php"><i class="bi bi-grid"></i> Dashboard</a>
    <a class="active"><i class="bi bi-person"></i> Biodata</a>
    <a href="tes_seleksi.php"><i class="bi bi-card-text"></i> Soal Tes Seleksi</a>
    <a href="hasil_tes.php"><i class="bi bi-check-circle"></i> Hasil Tes Seleksi</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">

<h5>Isi Biodata Pribadi</h5>
<p class="desc">
Lengkapi data pribadi anda di bawah ini.
</p>

<?php if($success): ?>
<div class="alert alert-success">
Biodata berhasil disimpan.
</div>
<?php endif; ?>

<div class="content-box">
<form method="post">

<div class="row gx-5 gy-3">

<div class="col-md-6">
<label>Nama Lengkap</label>
<input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?? '' ?>" required>
</div>

<div class="col-md-6">
<label>NISN</label>
<input type="text" name="nisn" class="form-control" value="<?= $data['nisn'] ?? '' ?>">
</div>

<div class="col-md-6">
<label>Tempat, Tanggal Lahir</label>
<div class="d-flex gap-2">
    <input type="text" name="tempat_lahir" class="form-control"
    value="<?= $data['tempat_lahir'] ?? '' ?>">

    <input type="date" name="tanggal_lahir" class="form-control"
    value="<?= $data['tanggal_lahir'] ?? '' ?>">
</div>
</div>

<div class="col-md-6">
<label>Program Studi</label>
<select name="prodi" class="form-select">
<option value="">-- Pilih Prodi --</option>
<option <?= ($data['prodi']??'')=='Teknik Informatika'?'selected':'' ?>>Teknik Informatika</option>
<option <?= ($data['prodi']??'')=='Sistem Informasi'?'selected':'' ?>>Sistem Informasi</option>
<option <?= ($data['prodi']??'')=='Manajemen'?'selected':'' ?>>Manajemen</option>
<option <?= ($data['prodi']??'')=='Akuntansi'?'selected':'' ?>>Akuntansi</option>
</select>
</div>

<div class="col-md-6">
<label>Jenis Kelamin</label>
<select name="jk" class="form-select">
<option value="">-- Pilih Jenis Kelamin --</option>
<option <?= ($data['jk']??'')=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
<option <?= ($data['jk']??'')=='Perempuan'?'selected':'' ?>>Perempuan</option>
</select>
</div>

<div class="col-md-6">
<label>Asal Sekolah</label>
<input type="text" name="sekolah" class="form-control" value="<?= $data['sekolah'] ?? '' ?>">
</div>

<div class="col-md-6">      
<label>No. HP</label>
<input type="text" name="hp" class="form-control" value="<?= $data['hp'] ?? '' ?>">
</div>

<div class="col-md-6">
<label>Alamat</label>
<input type="text" name="alamat" class="form-control" value="<?= $data['alamat'] ?? '' ?>">
</div>

<div class="col-md-6">
<label>Nama Orang Tua</label>
<input type="text" name="nama_ortu" class="form-control" value="<?= $data['nama_ortu'] ?? '' ?>">
</div>

<div class="col-md-6">
<label>No. HP Orang Tua (Aktif)</label>
<input type="text" name="hp_ortu" class="form-control" value="<?= $data['hp_ortu'] ?? '' ?>">
</div>


</div>

<button name="simpan" class="btn-data mt-4">
Simpan Biodata
</button>

</form>
</div>

<?php if($showTes): ?>
<div class="content-box center-box">

<h5>Tes Seleksi</h5>
<p class="desc">Pastikan anda membaca dengan teliti sebelum memulai tes.</p>

<hr>

<ul class="tes-list text-start mt-3">
<li>Jumlah Soal  : 10 Soal</li>
<li>Durasi Waktu : 30 Menit</li>
<li>Tes hanya dapat dikerjakan satu kali</li>
<li>Gunakan perangkat dengan koneksi internet stabil</li>
<li>Hasil akan langsung muncul setelah ujian selesai</li>
</ul>

<a href="tes_seleksi.php" class="btn-data mt-3 d-inline-block">
Mulai Tes Seleksi
</a>

</div>
<?php endif; ?>

</div>
</div>
</div>

<!-- FOOTER -->
<footer>
    © 2026 Universitas Dharma Bakti - Sistem Penerimaan Mahasiswa Baru
</footer>

</body>
</html>