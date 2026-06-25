<?php
session_start();

include '../koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query(
        $conn,
        "SELECT * FROM admin
         WHERE username='$username'
         AND password='$password'"
    );

   if(mysqli_num_rows($query) > 0){

    $data = mysqli_fetch_assoc($query);

    $_SESSION['admin'] = $data['username'];

    header("Location: dashboard.php");
    exit;
}
}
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
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(
        135deg,
        #0f172a,
        #1e293b
    );
}

.login-box{
    width:400px;
    background:#fff;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
}

.logo{
    text-align:center;
    margin-bottom:25px;
}

.logo h1{
    color:#f59e0b;
    font-size:32px;
}

.logo p{
    color:#777;
    margin-top:5px;
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#222;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    color:#444;
    font-weight:600;
}

.form-control{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
    font-size:14px;
}

.form-control:focus{
    border-color:#f59e0b;
}

.btn-login{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#f59e0b;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

.btn-login:hover{
    background:#d97706;
}

.error{
    background:#fee2e2;
    color:#b91c1c;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
}

.footer{
    text-align:center;
    margin-top:20px;
    color:#888;
    font-size:13px;
}

</style>
</head>
<body>

<div class="login-box">

    <div class="logo">
        <h1>PRIMA</h1>
        <p>Panel Administrator</p>
    </div>

    <h2>Login Admin</h2>

    <?php if(isset($error)){ ?>
        <div class="error">
            <?= $error ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="form-group">
            <label>Username</label>
            <input
                type="text"
                name="username"
                class="form-control"
                placeholder="Masukkan username"
                required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required>
        </div>

        <button
            type="submit"
            name="login"
            class="btn-login">
            Login
        </button>

    </form>

    <div class="footer">
        Sistem Administrasi PRIMA Sumedang
    </div>

</div>

</body>
</html>