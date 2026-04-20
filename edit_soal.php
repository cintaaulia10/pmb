<?php
session_start();
$conn = mysqli_connect("localhost","root","","pmb_db");

$id = $_GET['id'] ?? null;
if(!$id){
    header("Location: kelola_soal.php");
    exit;
}

$data = mysqli_query($conn,"SELECT * FROM soal WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(!$row){
    header("Location: kelola_soal.php");
    exit;
}

if(isset($_POST['update'])){
    $pertanyaan = $_POST['pertanyaan'];
    $opsi_a = $_POST['opsi_a'];
    $opsi_b = $_POST['opsi_b'];
    $opsi_c = $_POST['opsi_c'];
    $opsi_d = $_POST['opsi_d'];
    $jawaban = $_POST['jawaban'];

    mysqli_query($conn,"UPDATE soal SET
        pertanyaan='$pertanyaan',
        opsi_a='$opsi_a',
        opsi_b='$opsi_b',
        opsi_c='$opsi_c',
        opsi_d='$opsi_d',
        jawaban_benar='$jawaban'
        WHERE id='$id'
    ");

    header("Location: kelola_soal.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Soal</title>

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
background:var(--box-blue);
border:1px solid var(--border-blue);
border-radius:20px;
padding:35px 35px;
box-shadow:0 10px 30px rgba(13,110,253,0.08);
animation:fadeUp .6s ease;
z-index:1;
}

.form-box h2{
text-align:center;
color:var(--primary);
margin-bottom:25px;
}

input,select{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid var(--border-blue);
border-radius:10px;
font-size:14px;
}

input:focus,select:focus{
outline:none;
border-color:var(--primary);
box-shadow:0 0 0 3px rgba(30,58,138,0.15);
}

button{
padding:8px 18px;
border:none;
border-radius:8px;
background:var(--primary);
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
color:var(--primary);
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
background:var(--primary);
color:white;
}

.btn-primary-custom:hover{
background:#163174;
transform:translateY(-2px);
box-shadow:0 5px 12px rgba(0,0,0,0.15);
}

.btn-secondary-custom{
background:#e2e8f0;
color:var(--primary);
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

<h2>Edit Soal Tes Seleksi</h2>

<?php if(isset($_GET['success'])){ ?>
<div class="success">
Data berhasil disimpan
</div>
<?php } ?>

<form method="POST">

<input type="text" name="pertanyaan"
value="<?= htmlspecialchars($row['pertanyaan']) ?>"
placeholder="Pertanyaan Soal" required>

<input type="text" name="opsi_a"
value="<?= htmlspecialchars($row['opsi_a']) ?>"
placeholder="Jawaban A" required>

<input type="text" name="opsi_b"
value="<?= htmlspecialchars($row['opsi_b']) ?>"
placeholder="Jawaban B" required>

<input type="text" name="opsi_c"
value="<?= htmlspecialchars($row['opsi_c']) ?>"
placeholder="Jawaban C" required>

<input type="text" name="opsi_d"
value="<?= htmlspecialchars($row['opsi_d']) ?>"
placeholder="Jawaban D" required>

<select name="jawaban" required>
<option value="">Pilih Jawaban Benar</option>
<option value="A" <?= $row['jawaban_benar']=="A"?'selected':'' ?>>A</option>
<option value="B" <?= $row['jawaban_benar']=="B"?'selected':'' ?>>B</option>
<option value="C" <?= $row['jawaban_benar']=="C"?'selected':'' ?>>C</option>
<option value="D" <?= $row['jawaban_benar']=="D"?'selected':'' ?>>D</option>
</select>

<div class="button-group">
<button name="update" class="btn-custom btn-primary-custom">
Update Soal
</button>

<a href="kelola_soal.php" class="btn-custom btn-secondary-custom">
Kembali
</a>
</div>

</form>
</div>

</body>
</html>