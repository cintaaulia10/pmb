<?php  
session_start();  
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){  
    header("Location: login_admin.php");  
    exit;  
}  
$namaAdmin = $_SESSION['nama'] ?? 'Admin';  

// ===============================  
// KONEKSI DATABASE  
// ===============================  
$host = "localhost";  
$user = "root";  
$pass = "";  
$db   = "pmb_db";  

$conn = mysqli_connect($host, $user, $pass, $db);  
if(!$conn){  
    die("Koneksi gagal: " . mysqli_connect_error());  
}  

// ===============================  
// AMBIL DATA MAHASISWA LULUS  
// ===============================  
$result = mysqli_query($conn, "
    SELECT * FROM users 
    WHERE status_lulus='LULUS'
    ORDER BY id ASC
");  
?>  

<!DOCTYPE html>  
<html lang="id">  
<head>  
<meta charset="UTF-8">  
<title>Generate NIM | PMB Online</title>  
<meta name="viewport" content="width=device-width, initial-scale=1">  

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">  
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">  

<style>  
:root{
    --bg:#f6f7fb;
    --box-blue:#e7f0ff;
    --border-blue:#cfe2ff;
    --primary:#1e3a8a;
    --text:#334155;
    --green:#16a34a;
}

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

/* BACKGROUND UTAMA */
body{
    min-height:100vh;
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    color: var(--text);
}

/* TOPBAR */
.topbar {
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    color: white;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 25px;
    gap: 15px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    position: sticky;
    top: 0;
    z-index: 1000;
}
.topbar .left{
    display:flex;
    align-items:center;
    gap:10px;
}
.topbar img{height:65px;}
.topbar h2{margin:0; font-size:18px; font-weight:600;}
.topbar .user{font-weight:600;}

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

/* TABLE BOX */
.table-box{
    background: var(--box-blue);
    border:1px solid var(--border-blue);
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(13,110,253,0.08);
}

/* TABLE */
.table{
    width:100%;
    margin-top:20px;
    border-collapse:separate;
    border-spacing:0 10px;
    background:transparent;
}
.table thead th{
    font-size:13px;
    color:#64748b;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:0.5px;
    border:none !important;
    text-align:center;
}
.table td{
    font-size:14px;
    color: var(--text);
    padding:15px;
    border:none !important;
    vertical-align:middle;
}
.table tbody tr{
    background:white;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
    transition:all 0.25s ease;
}
.table tbody tr:hover{
    transform:translateY(-4px);
    box-shadow:0 12px 25px rgba(0,0,0,0.08);
}
/* KOLOM PADDING & CENTER */
.table td:first-child{
    border-top-left-radius:12px;
    border-bottom-left-radius:12px;
}
.table td:last-child{
    border-top-right-radius:12px;
    border-bottom-right-radius:12px;
}
.table td:nth-child(1),
.table td:nth-child(2),
.table td:nth-child(5),
.table td:nth-child(6),
.table td:nth-child(7){
    text-align:center;
}
/* Nama tetap rata kiri */
.table td:nth-child(3){
    text-align:left;
    padding-left:30px;
}

/* STATUS HIJAU */
.status-badge{
    padding:6px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:500;
    background:#dcfce7;
    color: var(--green);
}

/* NIM & AKSI POLOS */
.nim-box, .action-btn{
    background:none !important;
    color:inherit !important;
    border:none !important;
    box-shadow:none !important;
    font-weight:normal;
    font-size:14px;
}

/* TITLE */
h5{
    font-weight:600;
    color:var(--text);
    margin-bottom:30px;
}
</style>
</head>
<body>

<!-- NAVBAR ATAS -->
<div class="topbar">
    <div class="left">
        <img src="logo.png" alt="Logo Kampus">
        <h2>Universitas Dharma Bakti</h2>
    </div>
    <div class="user"><?= htmlspecialchars($namaAdmin) ?></div>
</div>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar">
    <a href="dashboard_admin.php">📊 Dashboard</a>
    <a href="calon_maba.php">👥 Data Calon Maba</a>
    <a href="kelola_soal.php">📝 Soal Tes</a>
    <a href="list_user.php">📋 Daftar Peserta</a>
    <a href="list_hasil.php">📈 Hasil Tes</a>
    <a class="active">🆔 Generate NIM</a>
    <a href="daftar_ulang_admin.php">📂 Daftar Ulang</a>
    <a href="logout.php" class="mt-4 text-danger">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="col-md-10 content">
<div class="table-box">
    <h5>Generate NIM Mahasiswa Lulus</h5>

    <table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor Tes</th>
            <th>Nama</th>
            <th>Nilai</th>
            <th>Status</th>
            <th>NIM</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no = 1;
    while($row = mysqli_fetch_assoc($result)):
        $status = $row['status_lulus']=='LULUS' ? 'Lulus' : 'Tidak Lulus';
    ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nomor_tes']); ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['nilai']); ?></td>
            <td><span class="status-badge"><?= $status ?></span></td>
            <td class="nim-box"><?= htmlspecialchars($row['nim'] ?? '-') ?></td>
            <td class="action-btn">
                <span style="cursor:pointer; font-size:18px; color:#16a34a;"
                onclick="alert('Generate NIM untuk <?= htmlspecialchars($row['nama']) ?>')">
                ✔  
                </span>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
    </table>
</div>
</div>
</div>
</div>
</body>
</html>