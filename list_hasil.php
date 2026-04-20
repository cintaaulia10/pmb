<?php
session_start();

// ===============================
// CEK LOGIN ADMIN
// ===============================
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login_admin.php");
    exit;
}

$namaAdmin = $_SESSION['nama'] ?? 'Admin';

// ===============================
// KONEKSI DATABASE
// ===============================
$conn = mysqli_connect("localhost", "root", "", "pmb_db");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ===============================
// PENCARIAN
// ===============================
$keyword = $_GET['cari'] ?? '';

// ===============================
// AMBIL DATA HASIL TES
// ===============================
$query = "SELECT *,
    CASE 
        WHEN LOWER(status_lulus) = 'lulus' THEN 'Lulus' 
        ELSE 'Tidak Lulus' 
    END AS status_hasil
    FROM users
    WHERE role = 'user'";

// kalau ada keyword
if($keyword != ''){
    $query .= " AND nama LIKE '%$keyword%'";
}

// urutkan
$query .= " ORDER BY created_at ASC";

// jalankan query
$result = mysqli_query($conn, $query);

if(!$result){
    die("Query error: " . mysqli_error($conn));
}

// simpan ke array
$data = [];
while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>List Hasil Tes | PMB Online</title>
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
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}

/* BACKGROUND UTAMA */
body{min-height:100vh;background: linear-gradient(135deg, #2f67b2, #3f7fcd);color: var(--text);}

/* TOPBAR */
.topbar{
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    color: white;
    height:60px;
    display:flex;
    align-items:center;
    padding:0 25px;
    justify-content:space-between;
    box-shadow:0 4px 14px rgba(0,0,0,0.08);
    position:sticky;
    top:0;
    z-index:1000;
}
.topbar-left{display:flex;align-items:center;gap:15px;}
.topbar-left img{height:65px;}
.topbar-left h2{font-size:18px;font-weight:600;}
.topbar-right{font-weight:600;}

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
.sidebar a:hover{background:#c7d7f2;}

/* CONTENT */
.content{padding:25px;}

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

.table td:first-child{border-top-left-radius:12px;border-bottom-left-radius:12px;}
.table td:last-child{border-top-right-radius:12px;border-bottom-right-radius:12px;}

/* KOLOM CENTER */
.table th:nth-child(1),
.table th:nth-child(2),
.table th:nth-child(5),
.table th:nth-child(6),
.table th:nth-child(7),
.table td:nth-child(1),
.table td:nth-child(2),
.table td:nth-child(5),
.table td:nth-child(6),
.table td:nth-child(7){text-align:center;}

/* KOLOM NAMA & EMAIL LEFT DENGAN PADDING */
.table th:nth-child(3),
.table th:nth-child(4),
.table td:nth-child(3),
.table td:nth-child(4){padding-left:30px;text-align:left;}

.status-badge{
    padding:6px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:500;
}
.lulus{background:#d1fae5;color:#065f46;}
.tidak{background:#fecaca;color:#7f1d1d;}

/* SEARCH */
.search-box{position: relative;width:400px;}
.search-box input{
    width:100%;
    padding:10px 15px 10px 40px;
    border-radius:25px;
    border:1px solid #d1d5db;
    background:#fff;
    font-size:14px;
}
.search-box i{
    position:absolute;
    top:50%;
    left:12px;
    transform:translateY(-50%);
    color:#9ca3af;
    font-size:16px;
}
.btn-cari{background:#dcfce7;color:#166534;border:none;padding:8px 16px;border-radius:10px;font-size:14px;}
.btn-reset{background:#f1f5f9;color:#475569;border:none;padding:8px 16px;border-radius:10px;font-size:14px;text-decoration:none;}
.btn-cari:hover{background:#bbf7d0;}
.btn-reset:hover{background:#e2e8f0;}

.form-cari{
    display:flex;
    gap:10px;
    margin-bottom:15px;
}

/* TITLE CENTER */
h5{
    text-align:left;
    font-weight:600;
    color:var(--text);
    margin-bottom:20px;
}

</style>
</head>

<body>

<!-- NAVBAR ATAS -->
<div class="topbar">
    <div class="topbar-left">
        <img src="logo.png" alt="Logo Kampus">
        <h2>Universitas Dharma Bakti</h2>
    </div>
    <div class="topbar-right">Admin PMB</div>
</div>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar">
    <a href="dashboard_admin.php">📊 Dashboard</a>
    <a href="calon_maba.php">👥 Data Calon Maba</a>
    <a href="kelola_soal.php">📝 Soal Tes</a>
    <a href="list_user.php">📋 Daftar Peserta</a>
    <a class="active">📈 Hasil Tes</a>
    <a href="generate_nim.php">🆔 Generate NIM</a>
    <a href="daftar_ulang_admin.php">📂 Daftar Ulang</a>
    <a href="logout.php" class="mt-4 text-danger">🚪 Logout</a>
</div>

<div class="col-md-10 content">
<div class="table-box">

    <h5>List Hasil Tes Maba</h5>

    <form method="GET" class="form-cari">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="cari" placeholder="Cari nama..." value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <button type="submit" class="btn-cari">Cari</button>
        <a href="list_hasil.php" class="btn-reset">Reset</a>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Tes</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Asal Sekolah</th>
                <th>Nilai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $no = 1; // TANPA PAGINATION
        foreach($data as $row):
            $statusClass = ($row['status_hasil']=='Lulus') ? 'lulus' : 'tidak';
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nomor_tes']); ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['sekolah']); ?></td>
                <td><?= htmlspecialchars($row['nilai']); ?></td>
                <td class="center">
                    <span class="status-badge <?= $statusClass ?>">
                        <?= htmlspecialchars($row['status_hasil']); ?>
                    </span>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</div>
</div>

</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>