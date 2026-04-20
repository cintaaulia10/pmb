<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login_admin.php");
    exit;
}

$conn = mysqli_connect("localhost","root","","pmb_db");

$namaAdmin = $_SESSION['nama'] ?? 'Admin';


/* ==============================
   TAMBAH DATA
============================== */
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $nomor_tes = $_POST['tes'];
    $email = $_POST['email'];
    $status = strtolower($_POST['status']);

    mysqli_query($conn,"INSERT INTO users 
    (nama,email,nomor_tes,status,role) 
    VALUES 
    ('$nama','$email','$nomor_tes','$status','user')");
}


/* ==============================
   UPDATE DATA
============================== */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nomor_tes = $_POST['tes'];
    $email = $_POST['email'];
    $status = strtolower($_POST['status']);

    mysqli_query($conn,"UPDATE users SET 
    nama='$nama',
    email='$email',
    nomor_tes='$nomor_tes',
    status='$status'
    WHERE id='$id'");
}


/* ==============================
   HAPUS DATA
============================== */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn,"DELETE FROM users WHERE id='$id'");
    header("Location: calon_maba.php");
    exit;
}

/* ==============================
   PENCARIAN
============================== */
$keyword = $_GET['cari'] ?? '';

$query = "SELECT * FROM users WHERE role='user'";

if($keyword != ''){
    $query .= " AND nama LIKE '%$keyword%'";
}

$result = mysqli_query($conn,$query);

$data = [];
while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}


/* ==============================
   PAGINATION
============================== */
$limit = 5;
$page = $_GET['page'] ?? 1;
$page = max(1, (int)$page);

$totalData = count($data);
$totalPage = ceil($totalData / $limit);

$start = ($page - 1) * $limit;
$dataSlice = array_slice($data, $start, $limit);

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<meta charset="UTF-8">
<title>Data Calon Mahasiswa Baru</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f6f7fb;font-family:'Segoe UI',sans-serif;}
.topbar{background:#f6f7fb;border-bottom:1px solid #e5e7eb;height:60px;display:flex;align-items:center;justify-content:space-between;padding:0 25px;}
.topbar .title{font-weight:600;color:#334155;}
.sidebar{background:#dbe4f3;min-height:100vh;padding:15px;}
.sidebar a{display:flex;align-items:center;gap:10px;padding:10px 12px;margin-bottom:6px;color:#1e3a8a;text-decoration:none;border-radius:8px;font-size:14px;}
.sidebar a.active,.sidebar a:hover{background:#c7d7f2;}
.content{padding:25px;}
.table-box{background:#e7f0ff;border-radius:20px;padding:25px;border:1px solid #cfe2ff;box-shadow:0 8px 25px rgba(13,110,253,0.08);}
/* SEARCH GOOGLE STYLE */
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

.table th{
    background:#f8fafc;
    color:#334155;
    font-size:13px;
    font-weight:600;
    letter-spacing:0.3px;
}

.table td{
    font-size:14px;
    vertical-align:middle;
    color:#334155;
}

.table{
    margin-top:20px;
    background:#ffffff;
    border-radius:12px;
    overflow:hidden;
}

.table tbody tr:hover{
    background:#f1f5f9;
    transition:0.2s;
}

/* KOLOM NO BIAR GA KELEBARAN */
.table th:nth-child(1),
.table td:nth-child(1){
    width:60px;
}

/* CENTER KOLOM */
.table th:nth-child(1),
.table th:nth-child(3),
.table th:nth-child(6),
.table td:nth-child(1),
.table td:nth-child(3),
.table td:nth-child(6){
    text-align:center;
}

/* GESER KE KANAN DIKIT TAPI TETEP LEFT */
.table th:nth-child(2),
.table th:nth-child(4),
.table th:nth-child(5),
.table td:nth-child(2),
.table td:nth-child(4),
.table td:nth-child(5){
    padding-left:30px;
    text-align:left;
}

.status{
    padding:6px 14px;
    border-radius:12px;
    font-size:13px;
    display:inline-block;
    font-weight: normal;
    min-width:90px;
    text-align:center;
}

/* Seleksi (biru soft) */
.seleksi{
    background:#e0e7ff;
    color:#3730a3;
}

/* Diterima (hijau soft) */
.diterima{
    background:#d1fae5;
    color:#065f46;
}

/* Daftar ulang (kuning soft) */
.daftar{
    background:#fde68a;
    color:#92400e;
}

/* Ditolak (merah soft) */
.ditolak{
    background:#fecaca;
    color:#7f1d1d;
}
.pagination{justify-content:center;}

.aksi-btn{
    border:none;
    padding:6px 10px;
    border-radius:8px;
    margin-right:5px;
    transition:0.2s;
    cursor:pointer;

    outline:none !important;
    box-shadow:none !important;
    text-decoration:none !important;
}

.aksi-btn:focus,
.aksi-btn:active{
    outline:none !important;
    box-shadow:none !important;
}

.edit-btn{
    background:#ede9fe;
    color:#5b21b6;
}

.edit-btn:hover{
    background:#ddd6fe;
}

.delete-btn{
    background:#fce7f3;
    color:#9d174d;
}

.delete-btn:hover{
    background:#fbcfe8;
}

.btn-tambah{
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:white;
    border:none !important;
    padding:10px 18px;
    border-radius:12px;
    font-size:14px;
    font-weight:500;
    box-shadow:0 6px 15px rgba(37,99,235,0.3);
    transition:0.3s;

    text-decoration:none !important; /* INI PENTING */
}

/* Hapus garis saat klik/focus */
.btn-tambah:focus,
.btn-tambah:active{
    outline:none !important;
    box-shadow:none !important;
    text-decoration:none !important;
}

.btn-cari{
    background:#dcfce7;
    color:#166534;
    border:none;
    padding:8px 16px;
    border-radius:10px;
    font-size:14px;
    transition:0.2s;
}

.btn-cari:hover{
    background:#bbf7d0;
}

.btn-reset{
    background:#f1f5f9;
    color:#475569;
    border:none;
    padding:8px 16px;
    border-radius:10px;
    font-size:14px;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
}

.btn-reset:hover{
    background:#e2e8f0;
}

/* Hilangkan garis & efek klik */
.btn-cari:focus,
.btn-reset:focus,
.btn-cari:active,
.btn-reset:active{
    outline:none;
    box-shadow:none;
}

.center{
    text-align:center;
} 

</style>
</head>

<body>

<div class="topbar">
    <div class="title">Dashboard Admin</div>
    <div><?= htmlspecialchars($namaAdmin) ?></div>
</div>

<div class="container-fluid">
<div class="row">

<div class="col-md-2 sidebar">
    <a href="dashboard_admin.php">📊 Dashboard</a>
    <a class="active">👥 Data Calon Maba</a>
    <a href="kelola_soal.php">📝 Soal Tes</a>
    <a href="list_user.php">📋 Daftar Peserta</a>
    <a href="list_hasil.php">📈 Hasil Tes</a>
    <a href="generate_nim.php">🆔 Generate NIM</a>
    <a href="daftar_ulang_admin.php">📂 Daftar Ulang</a>
    <a href="logout.php" class="mt-4 text-danger">🚪 Logout</a>
</div>

<div class="col-md-10 content">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 style="font-weight:600; color:#334155;">Data Calon Mahasiswa Baru</h5>
    <a href="tambah_maba.php" class="btn-tambah">
    <i class="bi bi-person-plus-fill"></i> Tambah Data
</a>
</div>

<div class="table-box">

<form method="GET" class="d-flex gap-2 mb-3 align-items-center">

<div class="search-box">
    <i class="bi bi-search"></i>
    <input type="text" name="cari"
           placeholder="Cari nama..."
           value="<?= htmlspecialchars($keyword) ?>">
</div>     
    <button type="submit" class="btn-cari">Cari</button>
<a href="calon_maba.php" class="btn-reset">Reset</a>
</form>

<table class="table table-bordered">
<thead>
<tr>
<th class="center">No</th>
<th>Nama</th>
<th class="center">Nomor Tes</th>
<th>Email</th>
<th>Status</th>
<th class="center">Aksi</th>
</tr>
</thead>
<tbody>

<?php $no = $start + 1; ?>

<?php foreach($dataSlice as $row): 
$id = $row['id'];
$status = strtolower(trim(str_replace('_',' ',$row['status'] ?? 'seleksi')));

$statusClass = "seleksi";

if($status === "diterima"){
    $statusClass = "diterima";
}
elseif($status === "daftar ulang"){
    $statusClass = "daftar";
}
elseif($status === "ditolak"){
    $statusClass = "ditolak";
}
?>

<tr>
<td class="center"><?= $no++; ?></td>
<td><?= htmlspecialchars($row['nama']) ?></td>
<td class="center"><?= htmlspecialchars($row['nomor_tes']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>

<td>
<span class="status <?= $statusClass ?>">
<?= htmlspecialchars($status) ?>
</span>
</td>

<td class="center">
<a href="edit_maba.php?id=<?= $id ?>" 
class="aksi-btn edit-btn">✏️</a>

<a href="?hapus=<?= $id ?>" 
class="aksi-btn delete-btn"
onclick="return confirm('Yakin hapus data?')">🗑️</a>
</td>

</tr>

<?php endforeach; ?>

</tbody>
</table>

<nav>
<ul class="pagination mt-3">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>