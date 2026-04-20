<?php
session_start();
$conn = mysqli_connect("localhost","root","","pmb_db");

if(!$conn){
    die("Koneksi database gagal");
}

$error = "";

if(isset($_POST['register'])){

    $nama     = mysqli_real_escape_string($conn,$_POST['nama']);
    $email    = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if($password != $confirm){
        $error = "Password dan konfirmasi password tidak sama!";
    }else{

        // cek email sudah ada atau belum
        $cek = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
        if(mysqli_num_rows($cek) > 0){

            $error = "Email sudah digunakan!";

        }else{

            // HASH PASSWORD
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // GENERATE NOMOR TES
            $random = rand(100000,999999);
            $nomor_tes = "PMB".$random;

            // INSERT KE DATABASE
            $query = mysqli_query($conn,"INSERT INTO users 
            (nama,email,password,nomor_tes) 
            VALUES 
            ('$nama','$email','$password_hash','$nomor_tes')");

            if($query){

                $_SESSION['nama'] = $nama;
                $_SESSION['email'] = $email;
                $_SESSION['nomor_tes'] = $nomor_tes;

                header("Location: no_tes.php");
                exit;

            }else{

                $error = "Registrasi gagal!";

            }

        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Registrasi PMB | PMB Online</title>

<style>
:root{
    --bg:#f6f7fb;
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

/* ===== BACKGROUND UTAMA (SESUAI GAMBAR) ===== */
body{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    position:relative;
    overflow:hidden;
}

/* ===== DEKORASI BLOB BESAR ===== */
body::before,
body::after{
    content:"";
    position:absolute;
    border-radius:50%;
    z-index:0;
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

/* ===== CARD REGISTER ===== */
.register-box{
    width:420px;
    background:#e7f0ff;              /* sama seperti table-box */
    border:1px solid #cfe2ff;
    border-radius:20px;
    padding:35px 30px;
    box-shadow:0 10px 30px rgba(13,110,253,0.08);
    position:relative;
    z-index:1;
    animation:fadeUp 0.6s ease;
}

.register-box h2{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:8px;
}

.register-box p{
    text-align:center;
    font-size:14px;
    color:#334155;
    margin-bottom:22px;
}

/* ===== INPUT ===== */
input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #cfe2ff;
    border-radius:10px;
    font-size:14px;
    background:#ffffff;
    transition:0.2s;
}

input:focus{
    border-color:#1e3a8a;
    outline:none;
    box-shadow:0 0 0 3px rgba(30,58,138,0.15);
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#1e3a8a;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.2s;
}

button:hover{
    background:#163174;
    transform:translateY(-2px);
    box-shadow:0 8px 18px rgba(30,58,138,0.2);
}

/* ===== ALERT ===== */
.alert{
    background:#fecaca;
    color:#7f1d1d;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
    font-size:14px;
}

/* ===== LINK ===== */
.link{
    text-align:center;
    margin-top:18px;
    font-size:14px;
}

.link a{
    color:#1e3a8a;
    text-decoration:none;
    font-weight:600;
}

.link a:hover{
    text-decoration:underline;
}

/* ===== ANIMASI ===== */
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

<div class="register-box">
    <h2>Registrasi PMB</h2>
    <p>Daftarkan diri anda sebagai calon mahasiswa baru</p>

    <?php if($error): ?>
        <div class="alert"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="" autocomplete="off">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>

        <button type="submit" name="register">Daftar Sekarang</button>
    </form>

    <div class="link">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
    
        </div>
</div>

</body>
</html>
