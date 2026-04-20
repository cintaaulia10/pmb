<?php
session_start();

$conn = mysqli_connect("localhost","root","","pmb_db");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

$error = ''; 

$email = $_SESSION['email'] ?? '';

if(!$email){
    header("Location: login.php");
    exit;
}

// ambil user
$q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' LIMIT 1");
$user = mysqli_fetch_assoc($q);

if(!$user){
    die("User tidak ditemukan");
}

$user_id = $user['id'];

// CEK STATUS LULUS
if(strtolower($user['status_lulus']) !== 'lulus'){
    header("Location: hasil_tes.php");
    exit;
}

// CEK SUDAH DAFTAR ULANG
if($user['daftar_ulang'] == 'sudah'){
    header("Location: hasil_nim.php");
    exit;
}

// ==============================
// PROSES SAAT SUBMIT
// ==============================
if(isset($_POST['simpan'])){

    $uploadDir = "uploads/";

    if(
        empty($_FILES['ktp']['name']) ||
        empty($_FILES['ijazah']['name']) ||
        empty($_FILES['kk']['name']) ||
        empty($_FILES['foto']['name'])
    ){
        $error = "Semua file wajib diupload!";
    } else {

        $ktp    = $_FILES['ktp']['name'];
        $ijazah = $_FILES['ijazah']['name'];
        $kk     = $_FILES['kk']['name'];
        $foto   = $_FILES['foto']['name'];

        move_uploaded_file($_FILES['ktp']['tmp_name'], $uploadDir.$ktp);
        move_uploaded_file($_FILES['ijazah']['tmp_name'], $uploadDir.$ijazah);
        move_uploaded_file($_FILES['kk']['tmp_name'], $uploadDir.$kk);
        move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir.$foto);

        $cek = mysqli_query($conn,"SELECT id FROM daftar_ulang WHERE user_id='$user_id'");

        if(mysqli_num_rows($cek) == 0){
            mysqli_query($conn,"
                INSERT INTO daftar_ulang 
                (user_id, ktp, ijazah, kk, foto, status_verifikasi)
                VALUES 
                ('$user_id','$ktp','$ijazah','$kk','$foto','diterima')
            ");
        } else {
            mysqli_query($conn,"
                UPDATE daftar_ulang SET
                    ktp='$ktp',
                    ijazah='$ijazah',
                    kk='$kk',
                    foto='$foto'
                WHERE user_id='$user_id'
            ");
        }

        mysqli_query($conn,"
            UPDATE users SET
                daftar_ulang='sudah',
                status='daftar_ulang'
            WHERE id='$user_id'
        ");

        header("Location: hasil_nim.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Ulang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
    --primary:#1E63B5;
    --secondary:#2A7BE4;
    --accent:#E8F1FD;
    --bg:#F4F7FB;
    --card:#FFFFFF;
    --border:#E5E7EB;
    --text:#1F2937;
    --muted:#6B7280;
}

*{font-family:Poppins,sans-serif}

body{background:var(--bg)}

.dashboard-wrapper{
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

/* HEADER */
.dashboard-header{
    background:linear-gradient(90deg,var(--primary),var(--secondary));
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

.header-left img{height:60px}

/* BODY */
.dashboard-body{
    display:flex;
    flex:1;
}

/* SIDEBAR */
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

.sidebar a:hover,
.sidebar a.active{
    background:var(--accent);
    color:var(--primary);
}

/* CONTENT */
.content{
    flex:1;
    padding:30px;
}

.content h5{font-weight:600}
.content p.desc{font-size:13px;color:var(--muted)}

.content-box{
    background:white;
    border:1px solid var(--border);
    border-radius:14px;
    padding:25px;
    margin-bottom:25px;
}

label{font-size:13px}
.form-control{font-size:13px}

/* BUTTON */
.btn-data{
    background:linear-gradient(90deg,var(--secondary),var(--primary));
    color:white;
    padding:8px 22px;
    border-radius:25px;
    border:none;
    font-size:14px;
}

/* NIM */
.nim-card{
    max-width:450px;
    margin:auto;
    text-align:center;
}

.nim-card h3{
    color:var(--primary);
    font-weight:700;
}

.error{color:red;font-size:13px}
</style>
</head>

<body>

<div class="dashboard-wrapper">

<!-- HEADER -->
<div class="dashboard-header">
    <div class="header-left">
        <img src="logo.png">
        <span>Universitas Dharma Bakti</span>
    </div>
</div>

<div class="dashboard-body">

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="dashboard.php"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="biodata.php"><i class="bi bi-person"></i> Biodata</a>
    <a href="tes_seleksi.php"><i class="bi bi-card-text"></i> Soal Tes Seleksi</a>
    <a href="hasil_tes.php"><i class="bi bi-check-circle"></i> Hasil Tes Seleksi</a>
    <a class="active"><i class="bi bi-upload"></i> Daftar Ulang</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<h5>Daftar Ulang Mahasiswa Baru</h5>
<p class="desc">Unggah dokumen berikut untuk menyelesaikan proses daftar ulang.</p>

<div class="content-box">
<form method="post" enctype="multipart/form-data">

<?php
$fileLabels = [
    'ktp'=>'Foto KTP',
    'ijazah'=>'Ijazah',
    'kk'=>'Kartu Keluarga',
    'foto'=>'Pas Foto'
];
foreach($fileLabels as $key=>$label):
?>
<div class="mb-3">
    <label><?= $label ?></label>
    <input type="file" name="<?= $key ?>" class="form-control" required>
</div>
<?php endforeach ?>

<div class="text-end mt-3">
    <button name="simpan" class="btn-data">Daftar Ulang</button>
</div>

<?php if($error): ?>
<div class="error mt-2"><?= $error ?></div>
<?php endif ?>

</form>
</div>

</div>
</div>
</div>

</body>
</html>