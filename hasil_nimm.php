<?php
session_start();

// ===============================
// CEK LOGIN
// ===============================
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

// ===============================
// KONEKSI DATABASE
// ===============================
$conn = mysqli_connect("localhost","root","","pmb_db");
if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ===============================
// AMBIL DATA USER
// ===============================
$email = mysqli_real_escape_string($conn, $_SESSION['email']);

$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user  = mysqli_fetch_assoc($query);

if(!$user){
    die("User tidak ditemukan");
}

$user_id = $user['id'];

// ==============================
// GENERATE NIM OTOMATIS (SAAT DAFTAR ULANG)
// ==============================
if(empty($user['nim'])){

    $tahun       = date("Y");
    $tahunLahir  = date("y", strtotime($user['tanggal_lahir']));

    // ==========================
    // KODE PRODI
    // ==========================
    $prodi = strtolower(trim($user['prodi']));

    switch($prodi){
        case 'teknik informatika':
            $kodeProdi = "01";
            break;
        case 'sistem informasi':
            $kodeProdi = "02";
            break;
        case 'manajemen':
            $kodeProdi = "03";
            break;
        case 'akuntansi':
            $kodeProdi = "04";
            break;
        default:
            $kodeProdi = "00";
    }

    // ==========================
    // AMBIL 2 DIGIT NOMOR TES
    // ==========================
    $nomorTes     = $user['nomor_tes'];
    $duaDigitTes  = str_pad(substr($nomorTes, -2), 2, "0", STR_PAD_LEFT);

    // ==========================
    // FORMAT NIM
    // ==========================
    $nim = $tahun . $tahunLahir . $kodeProdi . $duaDigitTes;

    // ==========================
    // SIMPAN KE DATABASE
    // ==========================
    mysqli_query($conn, "
        UPDATE users 
        SET nim='$nim' 
        WHERE id='$user_id'
    ");

    // update variable lokal
    $user['nim'] = $nim;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil NIM Daftar Ulang</title>
<style>
:root{
    --box-blue:#e7f0ff;
    --border-blue:#cfe2ff;
    --primary:#1e3a8a;
    --text:#334155;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{
    min-height:100vh;
    display:flex;
    align-items:center;   /* vertikal tengah */
    justify-content:center; /* horizontal tengah */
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
.result-card{
    width:600px;
    max-width:90%;        /* agar responsif di layar kecil */
    background:var(--box-blue);
    border:2px solid #b6ccff;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(13,110,253,0.08);
    padding:30px;
    text-align:center;
    animation:fadeUp 0.6s ease;
    /* Hapus posisi absolute/top jika ada sebelumnya */
}
.result-header{
    background:#f1f6ff;
    border-bottom:1px solid var(--border-blue);
    color:var(--primary);
    padding:18px 25px;
    font-weight:600;
    font-size:15px;
    text-align:center;
}
.result-body{
    padding:30px;
    color:var(--text);
    text-align:center;
}
.result-body h3{
    color:var(--primary);
    margin-bottom:8px;
    text-transform:uppercase;
}
.result-body p{
    font-size:14px;
    margin-bottom:6px;
}
.nim-box{
    margin-top:25px;
    padding:18px;
    background:#ffffff;
    border:2px dashed var(--primary);
    background:#f8fbff;
    border-radius:14px;
    text-align:center;
}
.nim-label{
    font-size:13px;
    color:#64748b;
}
.nim{
    font-size:22px;
    font-weight:700;
    color:var(--primary);
    margin-top:6px;
    letter-spacing:2px;
}
.info{
    margin-top:20px;
    text-align:center;
    font-size:14px;
    color:#92400e;
}
.btn-dashboard{
    display:inline-block;
    margin-top:20px;
    padding:12px 22px;
    border-radius:10px;
    background:var(--primary);
    color:white;
    font-weight:600;
    text-decoration:none;
    transition:0.2s;
}
.btn-dashboard:hover{
    background:#163174;
    transform:translateY(-2px);
    box-shadow:0 8px 18px rgba(30,58,138,0.2);
}
@keyframes fadeUp{
    from{opacity:0;transform:translateY(30px);}
    to{opacity:1;transform:translateY(0);}
}
.icon{
    font-size:28px;
    margin-bottom:8px;
}

</style>
</head>
<body>

<div class="result-card"> 

    <div class="result-header">
        <div class="icon">🎓</div>
        <div>SELAMAT! PROSES DAFTAR ULANG ANDA BERHASIL</div>
    </div>

    <div class="result-body">
        <h3><?= htmlspecialchars($user['nama']) ?></h3>
        <p>Program Studi : <?= htmlspecialchars($user['prodi']) ?></p>

    <div class="nim-box">
    <div class="nim-label">Nomor Induk Mahasiswa (NIM)</div>
    <div class="nim"><?= htmlspecialchars($user['nim']) ?></div>
</div>

        <div class="info">
            Simpan NIM ini untuk keperluan administrasi dan akademik selanjutnya.
        </div>

        <a href="index.php" class="btn-dashboard">Kembali ke Dashboard</a>
    </div>

</div> 

</body>
</html>