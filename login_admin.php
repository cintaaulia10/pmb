<?php
session_start();
$conn = mysqli_connect("localhost","root","","pmb_db");

if(isset($_SESSION['login']) && $_SESSION['role'] === 'admin'){
    header("Location: dashboard_admin.php");
    exit;
}

$error = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,"SELECT * FROM admin WHERE email='$email'");

    if(mysqli_num_rows($query) == 1){
        $data = mysqli_fetch_assoc($query);

        // langsung cek string, karena password di DB masih plain text
        if($password === $data['password']){
            $_SESSION['login'] = true;
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['role'] = 'admin';

            header("Location: dashboard_admin.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin | PMB Online</title>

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
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background: linear-gradient(135deg, #2f67b2, #3f7fcd);
    position:relative;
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

.login-box{
    width:420px;
    background:#e7f0ff;
    border:1px solid #cfe2ff;
    border-radius:20px;
    padding:35px 30px;
    box-shadow:0 10px 30px rgba(13,110,253,0.08);
    position:relative;
    z-index:1;
    animation:fadeUp 0.6s ease;
}

.login-box h2{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:20px;
}

.error{
    color:red;
    text-align:center;
    margin-bottom:10px;
    font-size:14px;
}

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

<div class="login-box">
    <h2>Login Admin</h2>

    <?php if($error != ""){ ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST" autocomplete="off">

        <input type="email" name="email" placeholder="Email Admin" required>
        <input type="password" name="password" placeholder="Password Admin" required>

        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>