<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

$totalReview =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM website_reviews"
));

$totalSaran =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM kotak_saran"
));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Prima-Pelayanan masyarakat digital Sumedang">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Primasmd </title>

    <link rel="icon" href="../img/core-img/favicon.ico">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/custom-override.css">


<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

body{
    background:#f5f7fb;
}

.header{
    background:linear-gradient(135deg,#0f172a,#1e3a8a);
    color:white;
    padding:20px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 15px rgba(0,0,0,.15);
}

.header h2{
    color:#f59e0b;
}
.header-right{
    display:flex;
    gap:10px;
}

.container{
    width:90%;
    max-width:1200px;
    margin:30px auto;
}

.welcome{
    background:white;
    padding:25px;
    border-radius:12px;
    margin-bottom:25px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.card-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    margin-bottom:30px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
    border-left:10px solid #f59e0b;
}

.card h3{
    color:#555;
    font-size:16px;
    margin-bottom:10px;
}

.card .number{
    font-size:38px;
    font-weight:bold;
    color:#f59e0b;
}

.menu{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.menu-card{
    background:white;
    border-radius:12px;
    padding:25px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
    transition:.3s;
}

.menu-card:hover{
    transform:translateY(-5px);
}

.menu-card h4{
    margin-bottom:10px;
    color:#222;
}

.menu-card p{
    color:#666;
    margin-bottom:20px;
}

.btn{
    display:inline-block;
    padding:10px 18px;
    text-decoration:none;
    border-radius:8px;
    color:white;
}

.btn-blue{
    background:#2563eb;
}

.btn-green{
    background:#16a34a;
}

.btn-red{
    background:#dc2626;
}

.footer{
    text-align:center;
    margin-top:40px;
    color:#888;
}

.summary{
    border-left:10px solid #10b981;
}

.summary h3{
    margin-bottom:20px;
    color:#0f172a;
}

.online{
    color:#16a34a;
    font-weight:bold;
}

.online{
    color:#16a34a;
    font-weight:bold;
}

.icon{
    font-size:50px;
    margin-bottom:15px;
}

.welcome{
    background:white;
    padding:25px 30px;
    border-radius:20px;
    margin-bottom:30px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
    position:relative; /* penting */
}

.clock{
    position:absolute;
    top:25px;
    right:30px;
    font-size:14px;
    color:#64748b;
    font-weight:600;
    background:#f8fafc;
    padding:8px 14px;
    border-radius:10px;
}

</style>
</head>
<body>

<div class="header">

    <h2>PRIMA Admin</h2>


    <div class="header-right">

    <a href="../index.html"
       target="_blank"
       class="btn btn-green">
       🌐 Lihat Website
    </a>

    <a href="Profil/index.php"
       class="btn btn-blue">
       Profil
    </a>

    <a href="logout.php"
       class="btn btn-red">
       Logout
    </a>

    

</div>

</div>
<div class="welcome">

    <div class="clock" id="clock"></div>

    <h1>👋 Selamat Datang, <?= $_SESSION['admin']; ?></h1>

    <p>
        Kelola data penilaian dan kritik saran masyarakat
        melalui panel administrasi PRIMA.
    </p>

</div>

<div class="container">

    <div class="card-grid">

        <div class="card">
            <h3>Total Penilaian Pengguna</h3>
            <div class="number">
                <?= $totalReview['total']; ?>
            </div>
        </div>

        <div class="card">
            <h3>Total Kritik & Saran</h3>
            <div class="number">
                <?= $totalSaran['total']; ?>
            </div>
        </div>

       <div class="card summary">

    <h3>📊 Ringkasan Sistem</h3>

    <div class="summary-item">
        <span>📝 Review Masuk</span>
        <strong><?= $totalReview['total']; ?></strong>
    </div>

    <div class="summary-item">
        <span>💬 Kritik & Saran</span>
        <strong><?= $totalSaran['total']; ?></strong>
    </div>

    <div class="summary-item">
        <span>🟢 Status Sistem</span>
        <strong class="online">Online</strong>
    </div>

</div>
    </div>
    

    <h2 style="margin-bottom:20px;">
        Menu Pengelolaan
    </h2>

    <div class="menu">

        <div class="menu-card">

    <div class="icon"></div>

    <h4>Kelola Penilaian</h4>

    <p>
        Melihat dan menghapus penilaian pengguna.
    </p>

    <a href="review/index.php"
       class="btn btn-blue">
       Buka Menu
    </a>

</div>

        <div class="menu-card">

    <div class="icon"></div>

    <h4>Kelola Kritik & Saran</h4>

    <p>
        Melihat dan mengelola kritik serta saran masyarakat.
    </p>

    <a href="saran/index.php"
       class="btn btn-green">
       Buka Menu
    </a>

</div>


    </div>

    <div class="footer">
        © <?= date('Y'); ?> PRIMA Sumedang - Panel Administrator
    </div>

    

</div>
<script>
function updateClock(){
    const now = new Date();

    document.getElementById("clock").innerHTML =
        now.toLocaleString("id-ID");
}

setInterval(updateClock,1000);
updateClock();
</script>
</body>

</html>