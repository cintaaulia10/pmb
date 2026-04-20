<?php
session_start();
$conn = mysqli_connect("localhost","root","","pmb_db");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>PMB Online | Sistem Penerimaan Mahasiswa Baru</title>

<style>
:root{
    --primary: #1E63B5;
    --secondary: #2A7BE4;
    --accent: #E8F1FD;
    --bg: #F4F7FB;
    --card: #FFFFFF;
    --border: #E5E7EB;
    --text: #1F2937;
    --text-muted: #6B7280;
}

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
    scroll-behavior:smooth;
}

body{
    background: var(--bg);
    color: var(--text);
}

nav{
    background: linear-gradient(90deg,var(--primary),var(--secondary));
    color: white;

    /* SEBELUM: padding: 18px 10%; */
    padding: 10px 10%;   /* 🔥 LEBIH PENDEK */

    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:1000;
    backdrop-filter: blur(10px);
    box-shadow:0 4px 14px rgba(0,0,0,0.08);
}

nav h2{
    font-size:18px;
    letter-spacing:0.5px;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:25px;
    font-weight:500;
    position:relative;
    transition:0.3s;
}

nav a::after{
    content:'';
    position:absolute;
    width:0%;
    height:2px;
    background:white;
    left:0;
    bottom:-5px;
    transition:0.3s;
}

nav a:hover::after{
    width:100%;
}

/* ===== NAVBAR LOGO ===== */
.nav-left{
    display:flex;
    align-items:center;
    gap:12px;
}

.nav-left img{
    height:65px;
}

.nav-right{
    display:flex;
    align-items:center;
}

/* ===== HERO UPGRADE ===== */

.hero{
    padding:120px 10% 140px;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:60px;
    align-items:center;
    background: linear-gradient(135deg,#f4f7fb,#e8f1fd);
    position:relative;
    overflow:hidden;
    animation:fadeIn 1s ease-in-out;
}

.hero::before{
    content:'';
    position:absolute;
    width:400px;
    height:400px;
    background:var(--secondary);
    opacity:0.1;
    border-radius:50%;
    top:-100px;
    right:-100px;
}

.hero h1{
    font-size:48px;
    color: var(--primary);
    margin-bottom:20px;
    line-height:1.2;
}

.hero p{
    color: var(--text-muted);
    font-size:17px;
    margin-bottom:35px;
    line-height:1.8;
}

/* BUTTON MODERN */
.btn{
    display:inline-block;
    padding:14px 26px;
    border-radius:50px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.btn-primary{
    background: linear-gradient(90deg,var(--secondary),var(--primary));
    color:white;
    box-shadow:0 6px 15px rgba(30,99,181,0.3);
}

.btn-primary:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(30,99,181,0.4);
}

/* CARD GLASS EFFECT */
.card{
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(12px);
    padding:35px;
    border-radius:20px;
    border:1px solid var(--border);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
}

.card h3{
    margin-bottom:12px;
    color: var(--primary);
}

/* ===== SECTION INFO ===== */
.info{
    padding:80px 4%; /* sebelumnya 8% → diperkecil biar lebih lebar ke kanan */
    background:white;
}

.grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:30px;
    max-width:1400px;   /* tambah lebar maksimal */
    margin:auto;        /* biar tetap center */
}

.grid .card{
    background: var(--accent);
    border-radius:18px;
}

/* ===== CTA PREMIUM ===== */
.cta{
    background: linear-gradient(135deg,var(--primary),var(--secondary));
    color:white;
    padding:90px 10%;
    text-align:center;
}

.cta h2{
    font-size:34px;
    margin-bottom:15px;
}

.cta p{
    color:#E5E7EB;
    margin-bottom:30px;
}

/* ===== FOOTER ===== */
footer{
    background: var(--card);
    text-align:center;
    padding:30px;
    color: var(--text-muted);
    border-top:1px solid var(--border);
    font-size:14px;
}

/* RESPONSIVE */
@media(max-width:900px){
    .hero{
        grid-template-columns:1fr;
        text-align:center;
    }

    .grid{
        grid-template-columns:1fr 1fr;
    }
}

/* ANIMASI */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}
.dropdown{
    position:relative;
}

.dropdown-content{
    display:none;
    position:absolute;
    background:white;
    min-width:200px;
    box-shadow:0 15px 30px rgba(0,0,0,0.1);
    border-radius:12px;
    overflow:hidden;
    top:35px;
    right:0;
    animation:fadeDropdown .3s ease;
}

.dropdown-content a{
    display:block;
    padding:12px 16px;
    color:#333;
    margin:0;
    font-size:14px;
    transition:.3s;
}

.dropdown-content a:hover{
    background:#f1f5f9;
    padding-left:22px;
}

.dropdown-content hr{
    border:none;
    border-top:1px solid #eee;
}

@keyframes fadeDropdown{
    from{
        opacity:0;
        transform:translateY(10px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

</style>
</head>

<body>

<nav>
    <div class="nav-left">
        <img src="logo.png" alt="Logo Kampus">
        <h2>Universitas Dharma Bakti</h2>
    </div>

    <div class="nav-right">
        <a href="#alur">Alur</a>
        <a href="#info">Informasi</a>

        <div class="dropdown">
    <a href="javascript:void(0)" onclick="toggleLogin()">Login ▾</a>
    <div class="dropdown-content" id="loginDropdown">
        <a href="login_user.php">👨‍🎓 Login User</a>
        <a href="login_admin.php">🛠️ Login Admin</a>
    </div>
</div>

    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div>
        <h1>Sistem Penerimaan Mahasiswa Baru</h1>
        <p>
            PMB Online adalah sistem pendaftaran dan seleksi mahasiswa baru berbasis web
            yang dirancang untuk mempermudah calon mahasiswa dalam melakukan registrasi,
            mengikuti tes seleksi, serta melihat hasil penerimaan secara online.
        </p>
        <a href="register.php" class="btn btn-primary">Daftar Sekarang</a>
    </div>

    <div class="card">
        <h3>Kenapa PMB Online?</h3>
        <p>✔ Proses pendaftaran terstruktur</p>
        <p>✔ Sistem seleksi transparan</p>
        <p>✔ Akses kapan saja & di mana saja</p>
        <p>✔ Aman dan terintegrasi</p>
    </div>
</section>

<!-- ALUR -->
<section class="info" id="alur">
    <h2 style="margin-bottom:40px;color:var(--primary); text-align:center;">
        Alur Pendaftaran Mahasiswa Baru
    </h2>

    <div class="grid">
        <div class="card">
            <h3>📝 Registrasi Akun</h3>
            <p>Calon mahasiswa melakukan pendaftaran akun pada sistem PMB Online.</p>
        </div>

        <div class="card">
            <h3>🔢 Nomor Tes</h3>
            <p>Sistem secara otomatis memberikan nomor tes sebagai identitas seleksi.</p>
        </div>      

        <div class="card">
            <h3>🧠 Tes Seleksi</h3>
            <p>Peserta mengerjakan tes seleksi pada soal yang telah disediakan.</p>
        </div>

        <div class="card">
            <h3>🎓 Pengumuman</h3>
            <p>
                Peserta dapat melihat hasil kelulusan, dan hanya peserta yang dinyatakan lulus
                yang dapat melakukan proses daftar ulang.
            </p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta" id="info">
    <h2>Mulai Pendaftaran Sekarang</h2>
    <p>Jadilah bagian dari mahasiswa baru Universitas Dharma Bakti</p>
    <a href="register.php" class="btn btn-primary">Registrasi Akun</a>
</section>

<script>
function toggleLogin(){
    var dropdown = document.getElementById("loginDropdown");

    if(dropdown.style.display === "block"){
        dropdown.style.display = "none";
    }else{
        dropdown.style.display = "block";
    }
}

// Klik luar dropdown = tutup
document.addEventListener("click", function(event){
    var dropdown = document.getElementById("loginDropdown");
    var button = document.querySelector(".dropdown a");

    if (!button.contains(event.target) && !dropdown.contains(event.target)){
        dropdown.style.display = "none";
    }
});
</script>

<!-- FOOTER -->
<footer>
    © 2026 Universitas Dharma Bakti - Sistem Penerimaan Mahasiswa Baru
</footer>

</body>
</html>