<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

include '../../koneksi.php';

$query = mysqli_query(
    $conn,
    "SELECT * FROM kotak_saran ORDER BY id DESC"
);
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
    padding:30px;
}

.container{
    max-width:1400px;
    margin:auto;
}

.header{
    background:#0f172a;
    color:white;
    padding:20px 30px;
    border-radius:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.header h2{
    color:#f59e0b;
}

.card{
    background:white;
    border-radius:18px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#0f172a;
    color:white;
}

th{
    padding:15px;
    text-align:left;
}

td{
    padding:15px;
    border-bottom:1px solid #e5e7eb;
    vertical-align:top;
}

tbody tr:hover{
    background:#f8fafc;
}

.btn{
    text-decoration:none;
    color:white;
    padding:10px 18px;
    border-radius:10px;
    transition:.3s;
}

.btn-dashboard{
    background:#2563eb;
}

.btn-dashboard:hover{
    background:#1d4ed8;
}

.btn-hapus{
    background:#dc2626;
}

.btn-hapus:hover{
    background:#b91c1c;
}

.badge{
    background:#16a34a;
    color:white;
    padding:8px 15px;
    border-radius:30px;
    font-size:14px;
    font-weight:600;
}

.rating{
    color:#f59e0b;
    font-weight:bold;
    font-size:15px;
}

.saran-box{
    max-width:350px;
    line-height:1.5;
}

@media(max-width:768px){
    table{
        display:block;
        overflow-x:auto;
    }
}
    </style>
</head>
<body>

<div class="container">

    <div class="header">

        <h2>Kelola Kritik & Saran</h2>

        <a href="../dashboard.php"
           class="btn btn-dashboard">
            Dashboard
        </a>

    </div>

    <div class="card">

        <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        ">

            <h3>Data Kritik & Saran Pengguna</h3>

            <span class="badge">
                <?= mysqli_num_rows($query); ?> Data
            </span>

        </div>

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Email</th>
                    <th>Usia</th>
                    <th>Instansi</th>
                    <th>Layanan</th>
                    <th>Saran</th>
                    <th>Rating</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php
            mysqli_data_seek($query,0);
            $no = 1;

            while($row = mysqli_fetch_assoc($query)){
            ?>

            <tr>

                <td><?= $no++; ?></td>

                <td>
                    <strong style="color:#2563eb">
                        <?= htmlspecialchars($row['email']); ?>
                    </strong>
                </td>

                <td>
                    <?= htmlspecialchars($row['usia']); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['instansi']); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['layanan']); ?>
                </td>

                <td class="saran-box">
                    <?= htmlspecialchars($row['saran']); ?>
                </td>

                <td>
                    <span class="rating">
                        ⭐ <?= htmlspecialchars($row['rating']); ?>/5
                    </span>
                </td>

                <td>
                    <a
                        class="btn btn-hapus"
                        href="hapus.php?id=<?= $row['id']; ?>"
                        onclick="return confirm('Yakin hapus data ini?')"
                    >
                        Hapus
                    </a>
                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>