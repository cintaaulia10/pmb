<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['role'] != 'user'){
    header("Location: login.php");
    exit;
}

$namaUser = $_SESSION['nama'] ?? '';
$nomorTes = $_SESSION['nomor_tes'] ?? '';

$statusPendaftaran = 'Belum Lengkap'; 
$progress = 35; 
$pengumuman = [
    "Hasil seleksi akan langsung ditampilkan setelah Anda menyelesaikan ujian.",
    "Peserta yang dinyatakan lulus dapat langsung melakukan proses daftar ulang tanpa menunggu pengumuman tambahan.",
    "Pastikan seluruh data dan dokumen Anda sudah lengkap sebelum mengikuti ujian seleksi."
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard PMB</title>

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
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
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
    letter-spacing:0.5px;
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

/* menu */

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

/* hover */

.sidebar a:hover{
    background:var(--accent);
    color:var(--primary);
    padding-left:24px;
}

/* menu aktif */

.sidebar a.active{
    background:var(--accent);
    color:var(--primary);
    font-weight:500;
}

/* garis kiri menu aktif */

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
    margin-bottom:15px;
}

/* ===== CARD UTAMA ===== */

.content-box{
    background:white;
    border:1px solid var(--border);
    border-radius:14px;
    padding:20px;
    margin-bottom:25px;
    transition:0.35s ease;
    position:relative;
}

.content-box:hover{
    transform:none;
    box-shadow:none;
}

.content-box p{
    font-size:14px;
    color:var(--text-muted);
    line-height:1.6;
}

/* ===== BUTTON ===== */

.btn-data{
    background:linear-gradient(90deg,var(--secondary),var(--primary));
    color:white;
    padding:8px 18px;
    border-radius:25px;
    text-decoration:none;
    font-weight:500;
    font-size:14px;
    display:inline-block;
    margin-top:12px;
    transition:0.3s;
}

.btn-data:hover{
    transform:none;
}

/* ===== STATUS ===== */

.status-box{
    margin-top:12px;
    padding:8px 14px;
    background:var(--accent);
    border-radius:8px;
    font-size:13px;
}

.status-box span{
    font-weight:600;
    color:var(--primary);
}

/* ===== QUICK ACTION ===== */

.quick-actions{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
}

/* ===== ACTION CARD ===== */

.action-card{
    background:white;
    border:1px solid var(--border);
    border-radius:14px;
    padding:20px 15px;
    text-align:center;
    cursor:pointer;
    transition:0.35s ease;
}

.action-card:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 55px rgba(0,0,0,0.12);
}

/* icon animasi */

.action-card i{
    font-size:24px;
    color:var(--primary);
    margin-bottom:6px;
    transition:0.3s;
}

.action-card:hover i{
    transform:scale(1.2);
}

/* text */

.action-card p{
    font-size:15px; 
    font-weight:600;
    margin-bottom:4px;
}

.action-card small{
    font-size:13px;
    color:var(--text-muted);
}

/* ===== PENGUMUMAN ===== */

.pengumuman{
    margin-top:30px;
    background:var(--accent);
    padding:22px;
    border-radius:12px;
    transition:0.35s;
}

.pengumuman:hover{
    transform:none;
    box-shadow:none;
}

.pengumuman h6{
    font-size:16px;
    margin-bottom:8px;
    color:var(--primary);
    font-weight:600;
}

.pengumuman li{
    font-size:13px;
    margin-bottom:8px;
    line-height:1.6;
}

.pengumuman .info-desc{
    font-size:13px;
    color:var(--text-muted);
    margin-bottom:12px;
    line-height:1.6;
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

    <!-- HEADER -->
    <div class="dashboard-header">
        <div class="header-left">
            <img src="logo.png" alt="Logo">
            <span>Universitas Dharma Bakti</span>
        </div>
    </div>

    <div class="dashboard-body">

    <div class="sidebar">
        <a class="active"><i class="bi bi-grid"></i> Dashboard</a>
        <a href="biodata.php"><i class="bi bi-person"></i> Biodata</a>
        <a href="tes_seleksi.php"><i class="bi bi-card-text"></i> Soal Tes Seleksi</a>
        <a href="hasil_tes.php"><i class="bi bi-check-circle"></i> Hasil Tes Seleksi</a>
        <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

        <!-- CONTENT -->
        <div class="content">

            <h5>Dashboard Mahasiswa </h5>

            <div class="content-box">
                <p>
                    Selamat datang di Sistem Penerimaan Mahasiswa Baru Universitas Dharma Bakti. <br></br>
                    <strong><?php echo htmlspecialchars($namaUser); ?></strong>, silahkan lengkapi seluruh data pendaftaran anda dengan benar dan teliti sebelum mengikuti ujian seleksi.<br>
                    Setelah menyelesaikan ujian, sistem akan secara otomatis menampilkan status kelulusan anda.
                </p>

                <a href="biodata.php" class="btn-data">Lengkapi Data</a>

                <div class="status-box">
                    Status Pendaftaran:
                    <span><?php echo $statusPendaftaran; ?></span>
                </div>
            </div>

            <h5>Sistem Seleksi</h5>

            <div class="quick-actions">
                <div class="action-card" onclick="location.href='tes_seleksi.php'">
                    <i class="bi bi-pencil-square"></i>
                    <p>Ujian Seleksi</p>
                    <small>Kerjakan soal seleksi yang tersedia secara online</small>
                </div>

                <div class="action-card" onclick="location.href='hasil_tes.php'">
                    <i class="bi bi-check2-circle"></i>
                    <p>Hasil Seleksi</p>
                    <small>Lihat status kelulusan</small>
                </div>

                <div class="action-card" onclick="location.href='daftar_ulang.php'">
                    <i class="bi bi-journal-check"></i>
                    <p>Daftar Ulang</p>
                    <small>Lakukan daftar ulang bagi peserta yang dinyatakan lulus</small>
                </div>
            </div>

        <div class="pengumuman">
                <h6>Informasi Sistem Seleksi</h6>

                <ul class="info-list">
                    <li>Hasil kelulusan akan langsung ditampilkan setelah anda menyelesaikan tes seleksi.</li>
                    <li>Peserta yang dinyatakan lulus dapat langsung melakukan proses daftar ulang.</li>
                    <li>Pastikan seluruh data dan dokumen anda sudah lengkap sebelum mengikuti tes seleksi.</li>
                </ul>

        </div>

        </div>
    </div>

    <footer>
        © 2026 Universitas Dharma Bakti - Sistem Penerimaan Mahasiswa Baru
    </footer>

</div>

</body>
</html>