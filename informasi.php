<?php
session_start();

if(!isset($_SESSION['biodata'])){
    header("Location: biodata.php");
    exit;
}

$data = $_SESSION['biodata'];
$nomorTes = $_SESSION['nomor_tes'] ?? '-';
$namaUser = $_SESSION['nama'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Informasi Biodata</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
    --primary: #1E63B5;
    --secondary: #2A7BE4;
    --accent: #E8F1FD;
    --bg: #F4F7FB;
    --border: #E5E7EB;
    --text: #1F2937;
    --text-muted: #6B7280;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:var(--bg);
    font-size:14px;
}

.dashboard-wrapper{
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

.dashboard-header{
    background: linear-gradient(90deg,var(--primary),var(--secondary));
    padding:6px 40px;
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
    height:60px;
}

.sidebar{
    width:230px;
    background:white;
    border-right:1px solid var(--border);
    padding:20px 0;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 24px;
    font-size:14px;
    color:var(--text);
    text-decoration:none;
}

.sidebar a.active{
    background:var(--accent);
    color:var(--primary);
}

.dashboard-body{
    display:flex;
    flex:1;
}

.content{
    flex:1;
    padding:30px;
}

.content-box{
    background:white;
    border:1px solid var(--border);
    border-radius:14px;
    padding:25px;
}

.data-item{
    margin-bottom:12px;
}

.data-label{
    font-weight:500;
    color:var(--text-muted);
}

.data-value{
    font-weight:500;
}

.btn-mulai{
    background:linear-gradient(90deg,var(--secondary),var(--primary));
    color:white;
    padding:10px 25px;
    border-radius:25px;
    text-decoration:none;
    display:inline-block;
    margin-top:20px;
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
    <a class="active"><i class="bi bi-person"></i> Informasi Biodata</a>
    <a href="hasil_tes.php"><i class="bi bi-check-circle"></i> Hasil Tes</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">

<h5>Informasi Data Diri</h5>
<p style="font-size:13px; color:#6B7280; margin-bottom:20px;">
Berikut adalah data yang telah Anda input. Pastikan seluruh informasi sudah benar sebelum melanjutkan ke tahap tes seleksi.
</p>

<div class="content-box">

<div class="data-item">
<span class="data-label">Nomor Tes:</span><br>
<span class="data-value"><?= $nomorTes ?></span>
</div>

<div class="data-item">
<span class="data-label">Nama Lengkap:</span><br>
<span class="data-value"><?= $data['nama'] ?? '-' ?></span>
</div>

<div class="data-item">
<span class="data-label">Asal Sekolah:</span><br>
<span class="data-value"><?= $data['sekolah'] ?? '-' ?></span>
</div>

<div class="data-item">
<span class="data-label">Tempat, Tanggal Lahir:</span><br>
<span class="data-value">
<?= ($data['tempat_lahir'] ?? '-') ?>, <?= ($data['tanggal_lahir'] ?? '-') ?>
</span>
</div>

<div class="data-item">
<span class="data-label">Jenis Kelamin:</span><br>
<span class="data-value"><?= $data['jk'] ?? '-' ?></span>
</div>

<div class="data-item">
<span class="data-label">Alamat:</span><br>
<span class="data-value"><?= $data['alamat'] ?? '-' ?></span>
</div>

<div class="data-item">
<span class="data-label">No. HP:</span><br>
<span class="data-value"><?= $data['hp'] ?? '-' ?></span>
</div>

<a href="mulai_tes.php" class="btn-mulai">
<i class="bi bi-play-circle"></i> Mulai Tes
</a>

</div>

</div>
</div>

</div>

</body>
</html>