<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login_admin.php");
    exit;
}
$namaAdmin = $_SESSION['nama'] ?? 'Admin';

// ===============================
// KONEKSI DATABASE
// ===============================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pmb_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ===============================
// PROSES VERIFIKASI
// ===============================
if(isset($_GET['verifikasi'])){
    $id = intval($_GET['verifikasi']);
    mysqli_query($conn, "UPDATE users SET daftar_ulang='sudah' WHERE id=$id");
    header("Location: daftar_ulang_admin.php");
    exit;
}

// ===============================
// PENCARIAN
// ===============================
$keyword = $_GET['cari'] ?? '';

// ===============================
// AMBIL DATA MAHASISWA
// ===============================
$query = "SELECT id, nama, email, nomor_tes, daftar_ulang 
          FROM users 
          WHERE status_lulus='LULUS'";

if($keyword != ''){
    $query .= " AND nama LIKE '%$keyword%'";
}

$query .= " ORDER BY created_at ASC";

$result = mysqli_query($conn, $query);

$data = [];
while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

// ===============================
// PAGINATION
// ===============================
$limit = 5;
$page = $_GET['page'] ?? 1;
$page = max(1, (int)$page);

$totalData = count($data);
$totalPage = ceil($totalData / $limit);

$start = ($page - 1) * $limit;
$dataSlice = array_slice($data, $start, $limit);

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Verifikasi Daftar Ulang | PMB Online</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --bg:#f6f7fb;
    --box-blue:#e7f0ff;
    --border-blue:#cfe2ff;
    --primary:#1e3a8a;
    --text:#334155;
}

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

/* BACKGROUND UTAMA */
body{
    min-height:100vh;
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    color: var(--text);
}

.topbar {
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    color: white;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between; /* ini penting biar kiri & kanan */
    padding: 0 25px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.topbar-left{
    display:flex;
    align-items:center;
    gap:15px;
}

.topbar-right{
    font-weight:600;
}

.topbar img{
    height:65px;
}

.topbar h2{
    font-size:18px;
    font-weight:600;
}

/* SIDEBAR */   
.sidebar{
    background:#dbe4f3;
    min-height:100vh;
    padding:15px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 12px;
    margin-bottom:6px;
    color:#1e3a8a;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
}

.sidebar a.active,
.sidebar a:hover{
    background:#c7d7f2;
}

/* CONTENT */
.content{
    padding:25px;
}

/* TABLE BOX */
.table-box{
    background: var(--box-blue);
    border:1px solid var(--border-blue);
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(13,110,253,0.08);
}

/* TABLE */
.table{
    width:100%;
    margin-top:20px;
    border-collapse:separate;
    border-spacing:0 10px;
    background:transparent;
}

.table thead th{
    font-size:13px;
    color:#64748b;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:0.5px;
    border:none !important;
}

.table td{
    font-size:14px;
    color: var(--text);
    padding:15px;
    border:none !important;
    vertical-align:middle;
}

.table tbody tr{
    background:white;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
    transition:all 0.25s ease;
}

.table tbody tr:hover{
    transform:translateY(-4px);
    box-shadow:0 12px 25px rgba(0,0,0,0.08);
}

/* RADIUS KIRI & KANAN */
.table td:first-child{
    border-top-left-radius:12px;
    border-bottom-left-radius:12px;
}

.table td:last-child{
    border-top-right-radius:12px;
    border-bottom-right-radius:12px;
}

/* KOLOM CENTER */
.table th:nth-child(1),
.table th:nth-child(2),
.table th:nth-child(5),
.table th:nth-child(6),
.table td:nth-child(1),
.table td:nth-child(2),
.table td:nth-child(5),
.table td:nth-child(6){
    text-align:center;
}

/* KOLOM NAMA & EMAIL LEFT DENGAN PADDING */
.table th:nth-child(3),
.table th:nth-child(4),
.table td:nth-child(3),
.table td:nth-child(4){
    padding-left:30px;
    text-align:left;
}

/* STATUS BADGE */
.status-badge{
    padding:6px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:500;
    background:#f1f5f9;
    color:var(--text);
}

/* ACTION BUTTON */
.action-btn{
    width:35px;
    height:35px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#f1f5f9;
    color:var(--text);
    border:none;
    transition:0.2s;
}

.action-btn:hover{
    background:#e2e8f0;
    transform:scale(1.1);
}

/* SEARCH */
.search-box{
    position: relative;
    width: 400px;
}

.search-box input{
    width: 100%;
    padding: 10px 15px 10px 40px;
    border-radius: 25px;
    border: 1px solid #d1d5db;
    background: #fff;
    font-size: 14px;
}

.search-box i{
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #9ca3af;
    font-size: 16px;
}

.btn-cari{
    background:#dcfce7;
    color:#166534;
    border:none;
    padding:8px 16px;
    border-radius:10px;
    font-size:14px;
}

.btn-reset{
    background:#f1f5f9;
    color:#475569;
    border:none;
    padding:8px 16px;
    border-radius:10px;
    font-size:14px;
    text-decoration:none;
}

/* TITLE */
h5{
    font-weight:600;
    color:var(--text);
    margin-bottom:30px;
}

/* CENTER TEXT */
.center{
    text-align:center;
}
</style>
</head>

<body>

<div class="topbar">

    <div class="topbar-left">
        <img src="logo.png" alt="Logo Kampus">
        <h2>Universitas Dharma Bakti</h2>
    </div>

    <div class="topbar-right">
        Admin PMB
    </div>

</div>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar">
    <a href="dashboard_admin.php">📊 Dashboard</a>
    <a href="calon_maba.php">👥 Data Calon Maba</a>
    <a href="kelola_soal.php">📝 Soal Tes</a>
    <a href="list_user.php">📋 Daftar Peserta</a>
    <a href="list_hasil.php">📈 Hasil Tes</a>
    <a href="generate_nim.php">🆔 Generate NIM</a>
    <a class="active">📂 Daftar Ulang</a>
    <a href="logout.php" class="mt-4 text-danger">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="col-md-10 content">

<div class="table-box mt-3">
    <!-- TITLE DI DALAM KOTAK -->
    <h5>Verifikasi Proses Daftar Ulang</h5>

    <form method="GET" class="d-flex gap-2 mb-3 align-items-center">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="cari" placeholder="Cari nama..." value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <button type="submit" class="btn-cari">Cari</button>
        <a href="daftar_ulang_admin.php" class="btn-reset">Reset</a>
    </form>

    <table class="table">
    <thead>
    <tr>
    <th>No</th>
    <th>Nomor Tes</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Status</th>
    <th>Aksi</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $no = $start + 1;
    foreach($dataSlice as $row):
    ?>
    <tr>
    <td class="center"><?= $no++; ?></td>
    <td class="center"><?= htmlspecialchars($row['nomor_tes']); ?></td>
    <td><?= htmlspecialchars($row['nama']); ?></td>
    <td><?= htmlspecialchars($row['email']); ?></td>
    <td class="center">
    <span class="status-badge"><?= $row['daftar_ulang']=='sudah'?'Terverifikasi':'Belum' ?></span>
    </td>
    <td class="center">
    <a href="?verifikasi=<?= $row['id'] ?>" class="action-btn" title="Verifikasi" onclick="return confirm('Verifikasi peserta ini?')">
    <i class="bi bi-check"></i>
    </a>
    </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    </table>

    <nav>
    <ul class="pagination mt-3 justify-content-center">
    <?php for($i=1;$i<=$totalPage;$i++): ?>
    <li class="page-item <?= $i==$page?'active':'' ?>">
    <a class="page-link" href="?page=<?= $i ?>&cari=<?= htmlspecialchars($keyword) ?>"><?= $i ?></a>
    </li>
    <?php endfor; ?>
    </ul>
    </nav>

</div>
</div>
</div>
</div>
</body>
</html>