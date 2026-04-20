<?php
session_start();

// ==============================
// KONEKSI DATABASE LANGSUNG
// ==============================
$conn = mysqli_connect("localhost", "root", "", "pmb_db");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ==============================
// CEK LOGIN
// ==============================
if(!isset($_SESSION['email'])){
    header("Location: login_user.php"); // redirect ke login user
    exit;
}

$email = $_SESSION['email'];
$tahun = date("Y");

// ==============================
// CEK USER SUDAH PUNYA NOMOR TES
// ==============================
$cekUser = mysqli_query($conn, "SELECT nomor_tes FROM users WHERE email='$email'");
$dataUser = mysqli_fetch_assoc($cekUser);

// VALIDASI NOMOR TES LAMA (ANTI NGACO)
if(!empty($dataUser['nomor_tes'])){
    if(!preg_match('/^PMB'.$tahun.'[0-9]{3}$/', $dataUser['nomor_tes'])){
        $dataUser['nomor_tes'] = null;
    }
}

if(!empty($dataUser['nomor_tes'])){
    $nomorTes = $dataUser['nomor_tes'];
} else {

    // ==============================
    // AMBIL NOMOR TERAKHIR YANG VALID
    // ==============================
$query = mysqli_query($conn, "
    SELECT MAX(CAST(RIGHT(nomor_tes,3) AS UNSIGNED)) as max_urut
    FROM users
    WHERE nomor_tes LIKE 'PMB$tahun%'
    AND nomor_tes REGEXP '^PMB[0-9]{7}$'
");

    $data = mysqli_fetch_assoc($query);

    if($data['max_urut']){
        $urut = $data['max_urut'] + 1;
    } else {
        $urut = 1;
    }

    $urutFormat = str_pad($urut, 3, "0", STR_PAD_LEFT);
    $nomorTes = "PMB".$tahun.$urutFormat;

    // ==============================
    // SIMPAN KE DATABASE
    // ==============================
    mysqli_query($conn, "UPDATE users SET nomor_tes='$nomorTes' WHERE email='$email'");
}

// simpan ke session
$_SESSION['nomor_tes'] = $nomorTes;

// TARUH DISINI
unset($_SESSION['login']);
unset($_SESSION['role']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Nomor Tes Mahasiswa Baru</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root {
    --box-blue: #e7f0ff;
    --border-blue: #cfe2ff;
    --primary: #1e3a8a;
    --text: #334155;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

body::before {
    content: "";
    position: absolute;
    width: 700px;
    height: 700px;
    background: rgba(255, 255, 255, 0.08);
    border-radius: 50%;
    top: -200px;
    right: -200px;
}

body::after {
    content: "";
    position: absolute;
    width: 600px;
    height: 600px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 50%;
    bottom: -250px;
    left: -250px;
}

.auth-wrapper {
    width: 100%;
    max-width: 420px;
    padding: 15px;
    z-index: 1;
}

.auth-card {
    background: #e7f0ff;
    border: 1px solid #cfe2ff;
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(13, 110, 253, 0.08);
    animation: fadeUp 0.6s ease;
}

.auth-card h4 {
    font-weight: 600;
    color: #1e3a8a;
    font-size: 20px;
    margin-bottom: 10px;
}

.auth-card p {
    font-size: 13px;
    color: #334155;
    margin-bottom: 15px;
}

.tes-box {
    background: #ffffff;
    border: 1px solid #cfe2ff;
    border-radius: 15px;
    padding: 15px;
    margin-top: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    justify-content: center;
}

.tes-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #e7f0ff;
    display: flex;
    align-items: center;
    justify-content: center;
}

.tes-icon img {
    width: 45px;
    height: 45px;
}

.tes-info h6 {
    font-size: 13px;
    color: #374151;
    margin: 0;
}

.tes-info h3 {
    font-size: 22px;
    font-weight: 700;
    color: #1e3a8a;
    letter-spacing: 1.5px;
    margin-top: 3px;
}

.btn-primary-custom {
    margin-top: 18px;
    background: #1e3a8a;
    border: none;
    padding: 10px 22px;
    font-size: 14px;
    border-radius: 10px;
    color: white;
    text-decoration: none;
    display: inline-block;
    transition: 0.2s;
}

.btn-primary-custom:hover {
    background: #163174;
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(30, 58, 138, 0.2);
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <h4>Nomor Tes PMB</h4>
        <p>Anda telah mendapatkan nomor tes PMB.<br>Silahkan catat nomor tes anda untuk mengikuti tes seleksi.</p>
        <div class="tes-box">
            <div class="tes-icon"><img src="image.png" alt="icon"></div>
            <div class="tes-info">
                <h6>Nomor Tes Anda:</h6>
                <h3><?= $nomorTes; ?></h3>
            </div>
        </div>
        <a href="login_user.php" class="btn-primary-custom">Lanjut ke Login</a>
    </div>
</div>

</body>
</html>