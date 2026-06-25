<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include '../../koneksi.php';

if(isset($_GET['id'])){

    $id = (int) $_GET['id'];

    mysqli_query(
        $conn,
        "DELETE FROM kotak_saran
         WHERE id = $id"
    );
}

header("Location: index.php");
exit;
?>