<?php

require_once 'koneksi.php';

$usia = $_POST['usia'];
$email = $_POST['email'];
$instansi = $_POST['instansi'];
$layanan = $_POST['layanan'];
$rating = $_POST['rating'];
$saran = $_POST['saran'];

$sql = "INSERT INTO kotak_saran
(usia,email,instansi,layanan,rating,saran)
VALUES
('$usia','$email','$instansi','$layanan','$rating','$saran')";

if(mysqli_query($conn,$sql)){

    header("Location: contact.php");
    exit;

}else{

    die("Error Database: " . mysqli_error($conn));

}

mysqli_close($conn);

?>