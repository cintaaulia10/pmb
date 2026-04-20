<?php
session_start();

/* ambil email dari login */
$email = $_POST['email'] ?? '';

/* simpan ke session */
$_SESSION['email'] = $email;

/* redirect ke dashboard */
header("Location: dashboard.php");
exit;