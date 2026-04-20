<?php
session_start();

// koneksi
$conn = mysqli_connect("localhost","root","","pmb_db");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ambil dari session
$email = $_SESSION['email'] ?? '';

$nama    = '-';
$nisn    = '-';
$prodi   = '-';
$sekolah = '-';
$tgl     = '-';
$nilai   = 0;

// ==========================
// AMBIL DATA DARI USERS
// ==========================
if($email){
    $q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' LIMIT 1");

    if($d = mysqli_fetch_assoc($q)){
        $nama    = $d['nama'];
        $nisn    = $d['nisn'];
        $prodi   = $d['prodi'];
        $sekolah = $d['sekolah'];
        $tgl     = $d['tanggal_lahir'];
        $nilai   = (int)$d['nilai'];
    }
}

// ==========================
// LOGIC LULUS
// ==========================
if($nilai == 0){
    $status_hasil = 'BELUM TES';
} elseif($nilai >= 80){
    $status_hasil = 'LULUS';
} else {
    $status_hasil = 'TIDAK LULUS';
}

// ==========================
// UPDATE USERS (PINDAH KE SINI)
// ==========================
if($email && $nilai > 0){

    $status_db = ($nilai >= 80) ? 'lulus' : 'tidak lulus';

    mysqli_query($conn,"
        UPDATE users SET
            status_lulus='$status_db',
            status_tes='sudah'
        WHERE email='$email'
    ");
}

// ==========================
// BARU REDIRECT
// ==========================
if($status_hasil === 'LULUS'){
    header("Location: daftar_ulang.php");
    exit;
}

// class warna
if($status_hasil === 'LULUS'){
    $status_class = 'lulus';
} elseif($status_hasil === 'TIDAK LULUS'){
    $status_class = 'tidak-lulus';
} else {
    $status_class = '';
}
    
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Tes PMB</title>
<style>
:root{
    --box-blue:#e7f0ff;
    --border-blue:#cfe2ff;
    --primary:#1e3a8a;
    --text:#334155;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{min-height:100vh;display:flex;align-items:center;justify-content:center;background: linear-gradient(135deg, #2f67b2, #3f7fcd);position:relative;overflow:hidden;}
body::before{content:"";position:absolute;width:700px;height:700px;background:rgba(255,255,255,0.08);border-radius:50%;top:-200px;right:-200px;}
body::after{content:"";position:absolute;width:600px;height:600px;background:rgba(255,255,255,0.05);border-radius:50%;bottom:-250px;left:-250px;}
.result-card{width:850px;background:var(--box-blue);border:1px solid var(--border-blue);border-radius:20px;box-shadow:0 10px 30px rgba(13,110,253,0.08);overflow:hidden;position:relative;z-index:1;animation:fadeUp 0.6s ease;}
.result-header{background:#f1f6ff;border-bottom:1px solid var(--border-blue);color:var(--primary);padding:18px 25px;font-weight:600;font-size:15px;text-align:center;}
.result-header.lulus { background:#22c55e; color:white; }      
.result-header.tidak-lulus { background:#ef4444; color:white; }
.result-body{padding:30px;color:var(--text);}
.result-body h3{color:var(--primary);margin-bottom:8px;text-transform:uppercase;}
.result-body p{font-size:14px;margin-bottom:6px;}
.data-box{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:22px;}
.label{font-size:13px;color:#64748b;}
.status-box{background:white;border:1px solid var(--border-blue);border-radius:14px;padding:20px;margin-top:30px;}
.status-box.lulus { background:#22c55e; color:white; border-color:#16a34a; }
.status-box.tidak-lulus { background:#ef4444; color:white; border-color:#b91c1c; }
.status-box h5{color:var(--primary);font-size:15px;margin-bottom:12px;}
.btn-daftar{display:inline-block;margin-top:12px;padding:12px 22px;border-radius:10px;background:var(--primary);color:white;font-weight:600;text-decoration:none;transition:0.2s;}
.btn-daftar:hover{background:#163174;transform:translateY(-2px);box-shadow:0 8px 18px rgba(30,58,138,0.2);}
.nim-box{margin-top:25px;padding:18px;background:#ffffff;border:1px dashed #1e3a8a;border-radius:14px;text-align:center;}
.nim-label{font-size:13px;color:#64748b;}
.nim{font-size:22px;font-weight:700;color:#1e3a8a;margin-top:6px;}
.info{margin-top:20px;text-align:center;font-size:14px;color:#92400e;}
@keyframes fadeUp{from{opacity:0;transform:translateY(30px);}to{opacity:1;transform:translateY(0);}}
</style>
</head>
<body>

<div class="result-card">
   <div class="result-header <?= $status_class ?>">
        <?php if(strtoupper($status_hasil) === 'LULUS'): ?>
            SELAMAT! ANDA DINYATAKAN LULUS SELEKSI PMB 2026
        <?php elseif(strtoupper($status_hasil) === 'TIDAK LULUS'): ?>
            ANDA DINYATAKAN TIDAK LULUS SELEKSI PMB 2026
        <?php else: ?>
            HASIL SELEKSI PMB 2026
        <?php endif; ?>
   </div>

   <div class="result-body">
        <h3><?= htmlspecialchars($nama) ?></h3>
        <p><?= htmlspecialchars($prodi) ?></p>
        <p>Universitas Dharma Bakti</p>

        <div class="data-box">
            <div>
                <span class="label">NISN</span><br><?= htmlspecialchars($nisn) ?>
            </div>
            <div>
                <span class="label">Tanggal Lahir</span><br><?= htmlspecialchars($tgl) ?>
            </div>
            <div>
                <span class="label">Asal Sekolah</span><br><?= htmlspecialchars($sekolah) ?>
            </div>
            <div>
    <span class="label">Status Kelulusan</span><br>
    <strong style="color: <?= strtoupper($status_hasil) === 'LULUS' ? '#22c55e' : (strtoupper($status_hasil) === 'TIDAK LULUS' ? '#ef4444' : '#334155'); ?>;">
        <?= strtoupper($status_hasil) ?>
    </strong>
</div>
        </div>

        <div class="status-box <?= $status_class ?>">
            <h5>Informasi Selanjutnya</h5>
            <?php if(strtoupper($status_hasil) === 'LULUS'): ?>
                <p>Selamat 🎉 Anda dinyatakan <strong>LULUS</strong>. Silakan lanjut ke tahap <b>Daftar Ulang</b>.</p>
                <a href="daftar_ulang.php" class="btn-daftar">Daftar Ulang</a>
            <?php elseif(strtoupper($status_hasil) === 'TIDAK LULUS'): ?>
                <p>Mohon maaf 🙏 Anda dinyatakan <strong>TIDAK LULUS</strong>. Anda tidak dapat melanjutkan ke tahap berikutnya.</p>
            <?php else: ?>
                <p>Status Anda <strong><?= strtoupper($status_hasil) ?></strong>. Silakan mengikuti tes terlebih dahulu.</p>
            <?php endif; ?>
        </div>

   </div>
</div>

</body>
</html>