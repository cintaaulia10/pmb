<?php
ob_start();
session_start();

$conn = mysqli_connect("localhost","root","","pmb_db");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

$soal = [];
$jawaban_benar = [];

$query = mysqli_query($conn, "SELECT * FROM soal ORDER BY id ASC");

$no = 1;
while($row = mysqli_fetch_assoc($query)){

    $soal[$no] = [
        "tanya" => $row['pertanyaan'],
        "opsi" => [
            "A" => $row['opsi_a'],
            "B" => $row['opsi_b'],
            "C" => $row['opsi_c'],
            "D" => $row['opsi_d']
        ]
    ];

    $jawaban_benar[$no] = $row['jawaban_benar'];

    $no++;
}

$namaUser = $_SESSION['biodata']['nama'] ?? $_SESSION['nama'] ?? 'User';
$nomorTes = isset($_SESSION['nomor_tes']) ? $_SESSION['nomor_tes'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tes Seleksi PMB</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
:root{
    --primary:#1E63B5;
    --secondary:#2A7BE4;
    --accent:#E8F1FD;
    --bg:#F4F7FB;
    --border:#E5E7EB;
    --text:#1F2937;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{background:var(--bg);}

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

.header-left img{height:68px;}

.header-left span{
    font-size:16px; 
    font-weight:600;
}

.dashboard-body{
    display:flex;
    min-height:100vh;
}

.sidebar{
    width:230px;
    background:white;
    border-right:1px solid var(--border);
    padding:20px 0;

    /* TAMBAHAN INI */
    min-height:100vh;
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

/* CONTENT */
.content{flex:1;padding:30px;}

h5{
    font-size:18px;
    font-weight:600;
}

.desc{
    font-size:13px;
    color:#6B7280;
    margin-bottom:20px;
}

/* WRAPPER */
.test-wrapper{
    display:grid;
    grid-template-columns:260px 1fr;
    gap:20px;
}

/* PANEL */
.panel{
    background:white;
    border-radius:14px;
    padding:16px;
    border:1px solid var(--border);
}

/* TEXT KECIL */
.panel small{
    font-size:15px;
}

/* TIMER */
.timer{
    font-size:15px;
    font-weight:600;
}

/* GRID SOAL */
.grid-soal{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:8px;
    margin-top:10px;
}

.nomor{
    padding:6px;
    text-align:center;
    border-radius:8px;
    border:2px solid var(--primary);
    color:var(--primary);
    cursor:pointer;
    font-size:13px;
}

.nomor.active{
    background:var(--primary);
    color:white;
}

.nomor.done{
    background:var(--primary);
    color:white;
    border:2px solid var(--primary);
}

/* SOAL BOX */
.soal-box{
    background:white;
    border-radius:15px;
    padding:25px;
    border:1px solid var(--border);
}

/* NAMA & NO TES */
.user-text{
    font-size:15px; 
    font-weight:500;
}

/* JUDUL PERTANYAAN */
.judul-soal{
    text-align:center;
    font-weight:600;
    color:var(--primary);
    font-size:17px;
    margin-bottom:15px;
}

/* PERTANYAAN */
.pertanyaan{
    font-size:14px;
    margin-bottom:20px;
}

/* OPSI */
.opsi label{
    display:block;
    margin-bottom:16px; 
    font-size:14px;
    cursor:pointer;
}

/* NAV BAWAH */
.nav-bawah{
    display:flex;
    justify-content:space-between;
    margin-top:30px;
}

/* BUTTON */
.btn-next{
    background:var(--primary);
    color:white;
    border:none;
    padding:7px 15px;
    border-radius:7px;
}

.btn-prev{
    color:#555;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="dashboard-header">
    <div class="header-left">
        <img src="logo.png">
        <span>Universitas Dharma Bakti</span>
    </div>
</div>

<div class="dashboard-body">

<div class="sidebar">
    <a href="dashboard.php"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="biodata.php"><i class="bi bi-person"></i> Biodata</a>
    <a class="active"><i class="bi bi-card-text"></i> Soal Tes Seleksi</a>
    <a href="hasil_tes.php"><i class="bi bi-check-circle"></i> Hasil Tes</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">

<h5>Soal Tes Seleksi</h5>
<p class="desc">Pastikan anda membaca dengan teliti sebelum menjawab soal.</p>

<div class="test-wrapper">

<!-- KIRI -->
<div class="panel">

<div>  
    <small>Nama :</small>
    <b class="user-text"><?= $namaUser ?></b>
</div>

<div>
    <small>No Tes :</small>
    <b class="user-text"><?= $nomorTes ?></b>
</div>

<hr>

<small style="color:var(--primary)">Sisa Waktu</small>
<div class="timer" id="timer">00:30:00</div>

<hr>

<small style="color:var(--primary)">Soal</small>

<?php
if(!isset($_SESSION['no'])) $_SESSION['no'] = 1;

if(isset($_GET['no'])){
    $_SESSION['no'] = (int)$_GET['no'];
}

$current = $_SESSION['no'];
?>

<div class="grid-soal">
<?php for($i=1;$i<=count($soal);$i++): 

$done = isset($_SESSION['jawaban'][$i]) && $_SESSION['jawaban'][$i] !== '';
$active = ($i == $current);

?>

<div class="nomor 
    <?= $active ? 'active' : '' ?> 
    <?= $done ? 'done' : '' ?> "
    onclick="location.href='?no=<?= $i ?>'">

<?= $i ?>
</div>

<?php endfor; ?>
</div>

</div> <!-- ✅ WAJIB DITUTUP DI SINI -->

<!-- KANAN -->
<div class="soal-box">

<form method="post">

<?php

// ================= LOGIC =================
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    if(isset($_POST['jawaban']) && $_POST['jawaban'] !== ''){
        $_SESSION['jawaban'][$_SESSION['no']] = $_POST['jawaban'];
    }

    if(isset($_POST['next'])){
        if($_SESSION['no'] < count($soal)){
            $_SESSION['no']++;
        }
        header("Location: ?no=".$_SESSION['no']);
        exit;
    }

    if(isset($_POST['prev'])){
        if($_SESSION['no'] > 1){
            $_SESSION['no']--;
        }
        header("Location: ?no=".$_SESSION['no']);
        exit;
    }

if(isset($_POST['submit'])){

    $nilai = 0;

    foreach($jawaban_benar as $i=>$benar){
        if(isset($_SESSION['jawaban'][$i]) && $_SESSION['jawaban'][$i] == $benar){
            $nilai += 10;
        }
    }

    $status = ($nilai >= 80) ? 'LULUS' : 'TIDAK LULUS';

    // 🔥 INI YANG PENTING (TAMBAHKAN DI SINI)
    mysqli_query($conn,"
        UPDATE users SET 
            nilai='$nilai'
        WHERE email='".$_SESSION['email']."'
    ");

    header("Location: hasil_tes.php");
    exit;
}
}

// batas
if($_SESSION['no'] < 1) $_SESSION['no'] = 1;
if($_SESSION['no'] > count($soal)) $_SESSION['no'] = count($soal);

$current = $_SESSION['no'];
?>

<div class="judul-soal">
    Pertanyaan <?= $current ?>
</div>

<div class="question">
    <p><b><?= $soal[$current]['tanya'] ?></b></p>

    <?php foreach($soal[$current]['opsi'] as $k=>$v): ?>
        <label class="d-block mb-2">
            <input type="radio" name="jawaban" value="<?= $k ?>" 
            <?= (isset($_SESSION['jawaban'][$current]) && $_SESSION['jawaban'][$current]==$k)?'checked':''; ?> >
            <?= $k ?>. <?= $v ?>
        </label>
    <?php endforeach; ?>
</div>

<div class="nav-bawah">
    <div>
        <?php if($current > 1): ?>
            <button name="prev" class="btn btn-light">← Sebelumnya</button>
        <?php endif; ?>
    </div>

    <div>
        <?php if($current < count($soal)): ?>
            <button name="next" class="btn btn-primary">Selanjutnya →</button>
        <?php else: ?>
            <button name="submit" class="btn btn-primary">Submit Jawaban</button>
        <?php endif; ?>
    </div>
</div>

</form>
</div>
</div>

</div>
</div>
</div>

<script>
let waktu=30*60;
function timer(){
    let j=Math.floor(waktu/3600);
    let m=Math.floor((waktu%3600)/60);
    let d=waktu%60;
    document.getElementById("timer").innerHTML=(j<10?"0":"")+j+":"+(m<10?"0":"")+m+":"+(d<10?"0":"")+d;
    if(waktu>0){waktu--; setTimeout(timer,1000);}
}

// AUTO WARNA BIRU SAAT PILIH JAWABAN
document.querySelectorAll('input[name="jawaban"]').forEach(el=>{
    el.addEventListener('change',function(){
        let nomor = <?= $current ?>;
        document.querySelectorAll(".nomor")[nomor-1].classList.add("done");
    });
});

timer();
</script>

</body>
</html>