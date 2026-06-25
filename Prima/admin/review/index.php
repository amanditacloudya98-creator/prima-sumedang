<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include '../../koneksi.php';

$query = mysqli_query(
    $conn,
    "SELECT * FROM website_reviews ORDER BY id DESC"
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
    max-width:1200px;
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

.btn{
    text-decoration:none;
    padding:10px 18px;
    border-radius:10px;
    color:white;
    transition:.3s;
    font-size:14px;
}

.btn-dashboard{
    background:#2563eb;
}

.btn-dashboard:hover{
    background:#1d4ed8;
}

.btn-hapus{
    background:#dc2626;
    padding:8px 15px;
}

.btn-hapus:hover{
    background:#b91c1c;
}

.card{
    background:white;
    border-radius:18px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.card-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.card-top h3{
    color:#1e293b;
}

.badge{
    background:#f59e0b;
    color:white;
    padding:8px 15px;
    border-radius:30px;
    font-size:14px;
    font-weight:600;
}

table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:12px;
}

thead{
    background:#0f172a;
    color:white;
}

th{
    padding:16px;
    text-align:left;
}

td{
    padding:16px;
    border-bottom:1px solid #e5e7eb;
}

tbody tr{
    transition:.2s;
}

tbody tr:hover{
    background:#f8fafc;
}

.email{
    color:#2563eb;
    font-weight:600;
}

.empty{
    text-align:center;
    padding:40px;
    color:#64748b;
}

@media(max-width:768px){

    .header{
        flex-direction:column;
        gap:15px;
    }

    table{
        display:block;
        overflow-x:auto;
    }
}
    </style>
</head>
<body>
    <div class="header">

    <h2>PRIMA Admin</h2>

    <div class="header-right">

    <a href="../dashboard.php"
   class="btn btn-blue">
   Dashboard
</a>

</div>

</div>

    <div class="card">

        <div class="card-top">
            <h3>Kelola Penilaian Pengguna</h3>

            <span class="badge">
                <?= mysqli_num_rows($query); ?> Review
            </span>
        </div>

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Email</th>
                    <th>Komentar</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php
            mysqli_data_seek($query,0);
            $no=1;

            while($row=mysqli_fetch_assoc($query)){
            ?>

            <tr>
                <td><?= $no++; ?></td>

                <td class="email">
                    <?= htmlspecialchars($row['email']); ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['komentar']); ?>
                </td>

                <td>
                    <a href="hapus.php?id=<?= $row['id']; ?>"
                       class="btn btn-hapus"
                       onclick="return confirm('Yakin ingin menghapus review ini?')">
                       Hapus
                    </a>
                </td>
            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>



    <?php
    $no = 1;

    while($row = mysqli_fetch_assoc($query)){
    ?>

    <tr>
        <td><?= $no++; ?></td>

        <td>
            <?= htmlspecialchars($row['email']); ?>
        </td>

        <td>
            <?= htmlspecialchars($row['komentar']); ?>
        </td>

        <td>
            <a
                class="btn btn-hapus"
                href="hapus.php?id=<?= $row['id']; ?>"
                onclick="return confirm('Yakin ingin menghapus review ini?')"
            >
                Hapus
            </a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>