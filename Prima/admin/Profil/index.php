<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

include '../../koneksi.php';

$username = $_SESSION['admin'];
$query = mysqli_query(
    $conn,
    "SELECT * FROM admin WHERE username='$username'"
);

$data = mysqli_fetch_assoc($query);

if(isset($_POST['simpan'])){

    $password_lama = md5($_POST['password_lama']);
    $password_baru = md5($_POST['password_baru']);
    $konfirmasi = md5($_POST['konfirmasi']);

    $cek = mysqli_query(
        $conn,
        "SELECT * FROM admin
         WHERE username='$username'
         AND password='$password_lama'"
    );

    if(mysqli_num_rows($cek) > 0){

        if($password_baru == $konfirmasi){

            mysqli_query(
                $conn,
                "UPDATE admin
                 SET password='$password_baru'
                 WHERE username='$username'"
            );

            $sukses = "Password berhasil diubah";

        }else{
            $error = "Konfirmasi password tidak cocok";
        }

    }else{
        $error = "Password lama salah";
    }
}
?>

<!DOCTYPE html>
<html>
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
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f1f5f9;
}

.header{
    background:#0f172a;
    color:white;
    padding:20px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 3px 10px rgba(0,0,0,.1);
}

.header h2{
    color:#f59e0b;
}

.container{
    max-width:1200px;
    margin:40px auto;
    padding:0 20px;
}


.card{
    background:#fff;
    border-radius:25px;
    padding:30px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.profile-layout{
    display:grid;
    grid-template-columns:300px 1fr;
    gap:30px;
}

@media(max-width:768px){
    .profile-layout{
        grid-template-columns:1fr;
    }
}

.profile-top{
    text-align:center;
    margin-bottom:30px;
}

.avatar{
    width:110px;
    height:110px;
    border-radius:50%;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    font-size:45px;
    font-weight:bold;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    margin-bottom:15px;
    box-shadow:0 5px 15px rgba(37,99,235,.4);
}

.profile-top h2{
    color:#0f172a;
}

.info{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    padding:20px;
    border-radius:12px;
    margin-bottom:30px;
}

.info p{
    margin:10px 0;
    font-size:16px;
}

.section-title{
    color:#2563eb;
    margin-bottom:20px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#334155;
}

.form-group input{
    width:100%;
    padding:14px;
    border:1px solid #cbd5e1;
    border-radius:10px;
    font-size:15px;
    transition:.3s;
}

.form-group input:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,.15);
}

.btn{
    display:inline-block;
    padding:12px 22px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    text-decoration:none;
    font-weight:600;
    color:white;
    transition:.3s;
}

.btn-blue{
    background:#2563eb;
}

.btn-blue:hover{
    background:#1d4ed8;
}

.btn-green{
    background:#16a34a;
}

.btn-green:hover{
    background:#15803d;
}

.alert-success{
    background:#dcfce7;
    color:#166534;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

.alert-error{
    background:#fee2e2;
    color:#991b1b;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

hr{
    border:none;
    border-top:1px solid #e2e8f0;
    margin:25px 0;
}

.info-card{
    background:linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );
    color:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
}

.info-item{
    background:rgba(255,255,255,.15);
    padding:12px;
    border-radius:12px;
    margin-top:12px;
}

.info-item span{
    display:block;
    font-size:13px;
    opacity:.8;
}

.info-item strong{
    font-size:16px;
}

.status{
    color:#86efac;
}

.password-card{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    border-radius:20px;
    padding:25px;
}
.profile-layout{
    display:grid;
    grid-template-columns:350px 1fr;
    gap:25px;
    align-items:start;
}
@media(max-width:900px){

    .profile-layout{
        grid-template-columns:1fr;
    }

}
</style>
</head>
<body>

<div class="header">

    <h2>PRIMA Admin</h2>

    <a href="../dashboard.php"
       class="btn btn-blue">
       Dashboard
    </a>

</div>

<div class="container">




   <div class="profile-layout">

    <div class="info-card">

        <div class="avatar">
            <?= strtoupper(substr($username,0,1)); ?>
        </div>

        <h2>Profil Admin</h2>

        <div class="info-item">
            <span>Nama</span>
            <strong><?= htmlspecialchars($data['nama']); ?></strong>
        </div>

        <div class="info-item">
            <span>Username</span>
            <strong><?= htmlspecialchars($data['username']); ?></strong>
        </div>

        <div class="info-item">
            <span>Status</span>
            <strong class="status">Aktif</strong>
        </div>

    </div>

    <div class="password-card">

        <h3 class="section-title">
            🔒 Ubah Password
        </h3>

        <form method="POST">

            <div class="form-group">
                <label>Password Lama</label>
                <input type="password"
                       name="password_lama"
                       required>
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input type="password"
                       name="password_baru"
                       required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password"
                       name="konfirmasi"
                       required>
            </div>

            <button type="submit"
                    name="simpan"
                    class="btn btn-green">
                Simpan Password
            </button>

        </form>

    </div>

</div>

</div>

</body>
</html>