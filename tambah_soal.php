<?php
session_start();
$namaAdmin = $_SESSION['nama'] ?? 'Admin';

$conn = mysqli_connect("localhost","root","","pmb_db");
if(!$conn){
    die("Koneksi gagal: ".mysqli_connect_error());
}

if(isset($_POST['simpan'])){
    $pertanyaan = $_POST['pertanyaan'];
    $opsi_a = $_POST['opsi_a'];
    $opsi_b = $_POST['opsi_b'];
    $opsi_c = $_POST['opsi_c'];
    $opsi_d = $_POST['opsi_d'];
    $jawaban = $_POST['jawaban'];

    mysqli_query($conn,"INSERT INTO soal 
        (pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar)
        VALUES 
        ('$pertanyaan','$opsi_a','$opsi_b','$opsi_c','$opsi_d','$jawaban')");

    header("Location: kelola_soal.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Soal Tes</title>

<style>
:root{
--box-blue:#e7f0ff;
--border-blue:#cfe2ff;
--primary:#1e3a8a;
--text:#334155;
}

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
background: linear-gradient(135deg, #2f67b2, #3f7fcd);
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

.form-box{
width:560px;
max-width:90%;
background:#e7f0ff;
border:1px solid #cfe2ff;
border-radius:20px;
padding:35px 35px;
box-shadow:0 10px 30px rgba(13,110,253,0.08);
animation:fadeUp .6s ease;
z-index:1;
}

.form-box h2{
text-align:center;
color:#1e3a8a;
margin-bottom:25px;
}

input,select{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #cfe2ff;
border-radius:10px;
font-size:14px;
}

input:focus,select:focus{
outline:none;
border-color:#1e3a8a;
box-shadow:0 0 0 3px rgba(30,58,138,0.15);
}

button{
padding:8px 18px;
border:none;
border-radius:8px;
background:#1e3a8a;
color:white;
font-weight:600;
cursor:pointer;
width:auto;
}

button:hover{
background:#163174;
}

.back{
display:block;
text-align:center;
margin-top:10px;
color:#1e3a8a;
text-decoration:none;
}

.button-group{
display:flex;
justify-content:center;
gap:12px;
margin-top:15px;
}

.btn-custom{
padding:9px 20px;
border-radius:8px;
border:none;
font-size:14px;
cursor:pointer;
text-decoration:none;
display:inline-block;
transition:0.2s ease;
}

.btn-primary-custom{
background:#1e3a8a;
color:white;
}

.btn-primary-custom:hover{
background:#163174;
transform:translateY(-2px);
box-shadow:0 5px 12px rgba(0,0,0,0.15);
}

.btn-secondary-custom{
background:#e2e8f0;
color:#1e3a8a;
}

.btn-secondary-custom:hover{
background:#cbd5e1;
transform:translateY(-2px);
}

.success{
background:#d1fae5;
color:#065f46;
padding:10px;
border-radius:8px;
text-align:center;
margin-bottom:15px;
font-size:14px;
}

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(30px);
}
to{
opacity:1;
transform:translateY(0);
}
}
</style>

</head>

<body>

<div class="form-box">

<h2>Tambah Soal Tes</h2>

<?php if(isset($_GET['success'])){ ?>
<div class="success">
Soal berhasil ditambahkan
</div>
<?php } ?>

<form method="POST">

<input type="text" name="pertanyaan" class="form-control mb-2" placeholder="Masukkan pertanyaan..." required>
<input type="text" name="opsi_a" class="form-control mb-2" placeholder="Jawaban A" required>
<input type="text" name="opsi_b" class="form-control mb-2" placeholder="Jawaban B" required>
<input type="text" name="opsi_c" class="form-control mb-2" placeholder="Jawaban C" required>
<input type="text" name="opsi_d" class="form-control mb-2" placeholder="Jawaban D" required>

<select name="jawaban" class="form-control" required>
    <option value="">Pilih jawaban benar</option>
    <option value="A">A</option>
    <option value="B">B</option>
    <option value="C">C</option>
    <option value="D">D</option>
</select>

<div class="button-group">
<button name="simpan" class="btn-custom btn-primary-custom">Simpan</button>
<a href="kelola_soal.php" class="btn-custom btn-secondary-custom">Kembali</a>
</div>

</form>

</div>

</body>
</html>