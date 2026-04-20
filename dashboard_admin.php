<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login_admin.php");
    exit;
}

$conn = mysqli_connect("localhost","root","","pmb_db");

$namaAdmin = $_SESSION['nama'] ?? 'Admin';

// ambil data user
$query = mysqli_query($conn,"SELECT * FROM users");

// statistik otomatis dari database
$total_pendaftar = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$total_tes = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE status_tes='sudah'"));
$total_lulus = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE status_lulus='lulus'"));
$total_daftar = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE daftar_ulang='sudah'"));


// pencarian
$keyword = $_GET['cari'] ?? '';

$data = [];
while($row = mysqli_fetch_assoc($query)){
    if($keyword == '' || stripos($row['nama'], $keyword) !== false){
        $data[] = $row;
    }
}

// pagination
$limit = 5;
$page = $_GET['page'] ?? 1;
$page = max(1, $page);

$totalData = count($data);
$totalPage = ceil($totalData / $limit);

$start = ($page - 1) * $limit;
$dataSlice = array_slice($data, $start, $limit);
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<meta charset="UTF-8">
<title>Dashboard Admin PMB</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f6f7fb;font-family:'Segoe UI',sans-serif;}

/* ===== TOPBAR ===== */
.topbar{
    background:#f6f7fb;
    border-bottom:1px solid #e5e7eb;
    height:60px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 25px;
}
.topbar .title{font-weight:600;color:#334155;}

/* ===== SIDEBAR ===== */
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
    transition:0.2s;
}
.sidebar a.active,
.sidebar a:hover{background:#c7d7f2;}

/* ===== CONTENT ===== */
.content{padding:25px;}

/* ===== STAT CARD WARNA-WARNI ===== */
.card-stat{
    border-radius:10px;
    padding:22px 20px;
    color:#333;
    display:flex;
    justify-content:space-between;
    align-items:center;
    min-height:85px;
    max-width:85%;
    margin:0 auto;
    max-width:100%;
}
.card-stat .label{font-size:15px;font-weight:500;}
.card-stat .sub{font-size:14px;}
.card-stat h4{font-size:25px;font-weight:700;margin:0;}

.bg-purple{background:#e9c8ff;}
.bg-blue{background:#acd2ff;}
.bg-green{background:#a8f0b1;}
.bg-yellow{background:#fbf3a4;}

/* ===== TABLE BOX ===== */
.table-box{
    background:#e7f0ff;
    border-radius:20px;
    padding:25px;
    border:1px solid #cfe2ff;
    box-shadow:0 8px 25px rgba(13,110,253,0.08);
}

.table-box h6{font-weight:600;color:#1e3a8a;}

.table{
    margin-top:20px;
    background:#ffffff;
    border-radius:12px;
    overflow:hidden;
}
.table th{
    background:#f8fafc;
    color:#334155;
    font-size:13px;
    font-weight:600;
}
.table td{
    font-size:14px;
    vertical-align:middle;
    color:#334155;
}

.status{
    padding:6px 14px;
    border-radius:12px;
    font-size:13px;
    display:inline-block;
    min-width:110px;
    text-align:center;
}

.seleksi{background:#e0e7ff;color:#1e40af;}
.diterima{background:#bbf7d0;color:#065f46;}
.daftar{background:#fde68a;color:#92400e;}
.ditolak{background:#fecaca;color:#7f1d1d;}

.table .btn{background:#f8fafc;border:1px solid #e5e7eb;font-size:13px;}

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

/* Biar ga ada efek klik bootstrap */
.btn-cari:focus,
.btn-reset:focus,
.btn-cari:active,
.btn-reset:active{
    outline:none;
    box-shadow:none;
}

.btn-cari, .btn-reset{
    font-weight:450;
}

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

.center{    
    text-align:center;
}

.aksi-btn{
    border:none;
    padding:6px 10px;
    border-radius:8px;
    margin-right:5px;
    cursor:pointer;
    outline:none !important;
    box-shadow:none !important;
    text-decoration:none !important;
}

.edit-btn{
    background:#ede9fe;
    color:#5b21b6;
}

.delete-btn{
    background:#fce7f3;
    color:#9d174d;
}

.table th:nth-child(2),
.table th:nth-child(4),
.table th:nth-child(5),
.table td:nth-child(2),
.table td:nth-child(4),
.table td:nth-child(5){
    padding-left:30px;
    text-align:left;
}

/* GRID KELOLA SOAL */
.kelola-box{
    background:#ffffff;
    border-radius:15px;
    height:100%;
    min-height:200px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    border:1px solid #e5e7eb;
    box-shadow:0 6px 20px rgba(0,0,0,0.05);
}

.kelola-box h4{
    font-weight:600;
    color:#334155;
}

/* KOTAK KELOLA SOAL ATAS */
.kelola-box.small-box{
    background: #f1f5f9; /* abu soft seperti reset */
    border-radius: 15px;
    padding: 20px;
    height: auto;
    min-height: 200px;
    display:flex;
    flex-direction:column;
    border:1px solid #e5e7eb;
    box-shadow:0 6px 20px rgba(0,0,0,0.05);
    justify-content:center;
    align-items:center;
    text-align:center;
}

.kelola-box.small-box h4{
    font-weight:600;
    color:#334155; /* warna tulisan */
    margin-bottom:15px;
}

.kelola-box.small-box .list-group-item{
    background: transparent;
    padding:8px 12px;
    border:none;
    text-align:center;
}

.kelola-box.small-box ul{
    width:100%;
}

.kelola-box.small-box .list-group-item a{
    color: #1e40af; /* warna link lain */
    font-weight:500;
    text-decoration:none;
}

.kelola-box.small-box .list-group-item a:hover{
    text-decoration:underline;
}

.kelola-custom{
    max-width: 350px;
    width: 100%;
}

</style>
</head>

<body>

<!-- HEADER -->
<div class="topbar">
    <div class="title">Dashboard Admin</div>
    <div><?= htmlspecialchars($namaAdmin) ?></div>
</div>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar">
    <a class="active">📊 Dashboard</a>
    <a href="calon_maba.php">👥 Data Calon Maba</a>
    <a href="kelola_soal.php">📝 Soal Tes</a>
    <a href="list_user.php">📋 Daftar Peserta</a>
    <a href="list_hasil.php">📈 Hasil Tes</a>
    <a href="generate_nim.php">🆔 Generate NIM</a>
    <a href="daftar_ulang_admin.php">📂 Daftar Ulang</a>
    <a href="logout.php" class="mt-4 text-danger">🚪 Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="col-md-10 content">

<h5 class="mb-3" style="color:#334155; font-weight:600;">
    Selamat Datang, Admin!
</h5>

<div class="row mb-4 g-5 align-items-stretch">

   <div class="col-md-6">
        <div class="row g-3 h-100">

            <div class="col-md-6">
                <div class="card-stat bg-purple h-100">
                    <div>
                        <div class="label">Pendaftar</div>
                        <div class="sub">Baru</div>
                    </div>
                    <h4><?= $total_pendaftar ?></h4>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card-stat bg-blue h-100">
                    <div>
                        <div class="label">Mengikuti</div>
                        <div class="sub">Tes</div>
                    </div>
                    <h4><?= $total_tes ?></h4>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card-stat bg-green h-100">
                    <div>
                        <div class="label">Lulus</div>
                        <div class="sub">Seleksi</div>
                    </div>
                    <h4><?= $total_lulus ?></h4>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card-stat bg-yellow h-100">
                    <div>
                        <div class="label">Daftar Ulang</div>
                        <div class="sub">Tuntas</div>
                    </div>
                    <h4><?= $total_daftar ?></h4>
                </div>
            </div>

        </div>
    </div>

    <!-- KANAN -->
    <div class="col-md-6 d-flex justify-content-center">
        <div class="kelola-box small-box h-100 kelola-custom">
            <h4>KELOLA SOAL</h4>
            <ul class="list-group list-group-flush mt-3 w-100">
                <li class="list-group-item"><a href="kelola_soal.php">Lihat Soal</a></li>
                <li class="list-group-item"><a href="tambah_soal.php">Tambah Soal</a></li>
                <li class="list-group-item"><a href="kelola_soal.php">Kelola Kategori</a></li>
            </ul>
        </div>
    </div>

</div>

<div class="row">
<div class="col-md-12">

<div class="table-box">

<h5 style="font-weight:600; color:#334155; margin-bottom:25px;">
    Data Calon Mahasiswa Baru
</h5>

<form method="GET" class="d-flex gap-2 mb-3 align-items-center" style="margin-top:10px;">

<div class="search-box">
    <i class="bi bi-search"></i>
    <input type="text" name="cari"
           placeholder="Cari nama..."
           value="<?= htmlspecialchars($keyword) ?>">
</div>     
    <button type="submit" class="btn-cari">Cari</button>
<a href="dashboard.php" class="btn-reset">Reset</a>
</form>

<table class="table table-bordered">
<thead>
<tr>
<th class="center">No</th>
<th>Nama</th>
<th class="center">Nomor Tes</th>
<th>Email</th>
<th class="center">Status</th>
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

<a href="calon_maba.php?hapus=<?= $id ?>" 
class="aksi-btn delete-btn"
onclick="return confirm('Yakin hapus data?')">🗑️</a>
</td>

</tr>

<?php endforeach; ?>

</tbody>
</table>

<nav class="d-flex justify-content-center">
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