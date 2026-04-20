<?php
session_start();

// Cek apakah admin sudah login
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Logout Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{
    --bg-soft:#e7f0ff;
    --text-primary:#1e3a8a;
    --shadow-color: rgba(13,110,253,0.08);
}
*{margin:0;padding:0;box-sizing:border-box;}
body{
    min-height:100vh;
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    display:flex;
    align-items:center;
    justify-content:center;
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
    top:-200px; right:-200px;
}
body::after{
    content:"";
    position:absolute;
    width:600px;
    height:600px;
    background:rgba(255,255,255,0.05);
    border-radius:50%;
    bottom:-250px; left:-250px;
}
.logout-wrapper{
    width:100%;
    max-width:420px;
    padding:15px;
    z-index:1;
}
.logout-card{
    background: var(--bg-soft);
    border-radius:20px;
    padding:30px;
    text-align:center;
    box-shadow:0 10px 30px var(--shadow-color);
    animation:fadeUp 0.6s ease;
}
.logout-card h4{
    font-weight:600;
    color: var(--text-primary);
    font-size:20px;
    margin-bottom:10px;
}
.logout-card p{
    font-size:14px;
    color:#334155;
    margin-bottom:25px;
}
.btn-primary-custom{
    background: var(--text-primary);
    border:none;
    padding:10px 22px;
    font-size:14px;
    border-radius:10px;
    color:white;
    text-decoration:none;
    display:inline-block;
    margin:5px;
    transition:0.2s;
}
.btn-primary-custom:hover{
    background:#163174;
    transform:translateY(-2px);
    box-shadow:0 8px 18px rgba(30,58,138,0.2);
}
.btn-secondary-custom{
    background:#f1f5f9;
    color:#475569;
    border:none;
    padding:10px 22px;
    font-size:14px;
    border-radius:10px;
    text-decoration:none;
    display:inline-block;
    margin:5px;
    transition:0.2s;
}
.btn-secondary-custom:hover{
    background:#e2e8f0;
}
@keyframes fadeUp{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}
</style>
</head>
<body>

<div class="logout-wrapper">
    <div class="logout-card">
        <h4>Logout</h4>
        <p>Anda akan keluar dari akun admin, pastikan semua pekerjaan telah disimpan</p>
        
<!-- Tombol logout menuju logout_action.php -->
<a href="logout_action.php" class="btn-primary-custom">Logout</a>

<!-- Tombol batal kembali ke dashboard_admin -->
<a href="dashboard_admin.php" class="btn-secondary-custom">Batal</a>
    </div>
</div>

</body>
</html>