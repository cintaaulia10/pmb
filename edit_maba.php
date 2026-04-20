<?php
session_start();
$conn = mysqli_connect("localhost","root","","pmb_db");

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$nama = $_POST['nama'];
$tes = $_POST['tes'];
$email = $_POST['email'];
$status = strtolower($_POST['status']);

mysqli_query($conn,"UPDATE users SET
nama='$nama',
nomor_tes='$tes',
email='$email',
status='$status'
WHERE id='$id'");

header("Location: calon_maba.php?success=1");
exit;

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Calon Mahasiswa</title>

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

<h2>Edit Calon Mahasiswa</h2>

<?php if(isset($_GET['success'])){ ?>
<div class="success">
Data berhasil disimpan
</div>
<?php } ?>

<form method="POST">

<input type="text" name="nama"
value="<?= $row['nama'] ?>"
placeholder="Nama" required>

<input type="text" name="tes"
value="<?= $row['nomor_tes'] ?>"
placeholder="Nomor Tes" required>

<input type="email" name="email"
value="<?= $row['email'] ?>"
placeholder="Email" required>

<select name="status">

<option <?= $row['status']=="seleksi"?'selected':'' ?>>Seleksi</option>
<option <?= $row['status']=="diterima"?'selected':'' ?>>Diterima</option>
<option <?= $row['status']=="daftar ulang"?'selected':'' ?>>Daftar Ulang</option>
<option <?= $row['status']=="ditolak"?'selected':'' ?>>Ditolak</option>

</select>

<div class="button-group">

<button name="simpan" 
class="btn-custom btn-primary-custom">
Update Data
</button>

<a href="calon_maba.php" 
class="btn-custom btn-secondary-custom">
Kembali
</a>

</div>
</form>

</div>

</body>
</html>