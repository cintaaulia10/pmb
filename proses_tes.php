<?php
session_start();
$conn = mysqli_connect("localhost","root","","pmb_db");

$nomorTes = $_SESSION['nomor_pmb'] ?? '';
if($nomorTes == ''){
    die("Nomor tes tidak ditemukan");
}

/* =====================
   HITUNG NILAI
===================== */
$jawaban_benar = [
    'q1'=>'C','q2'=>'C','q3'=>'A','q4'=>'C','q5'=>'C',
    'q6'=>'C','q7'=>'D','q8'=>'C','q9'=>'C','q10'=>'B'
];

$nilai = 0;
foreach($jawaban_benar as $k=>$v){
    if(isset($_POST[$k]) && $_POST[$k] === $v){
        $nilai += 10;
    }
}

$status = ($nilai >= 70) ? 'LULUS' : 'TIDAK LULUS';

/* =====================
   SIMPAN KE DATABASE
===================== */
mysqli_query($conn,"
    INSERT INTO hasil_nim (nomor_tes, nilai, status)
    VALUES ('$nomorTes', '$nilai', '$status')
");

header("Location: hasil_tes.php");
exit;