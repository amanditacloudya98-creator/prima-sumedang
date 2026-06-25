<?php

$conn = mysqli_connect("localhost","root","","db_prima");

$email = $_POST['email'];

$komentar = $_POST['komentar'];

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO website_reviews(email,komentar) VALUES(?,?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $email,
    
    $komentar
);

mysqli_stmt_execute($stmt);

echo json_encode([
    'success' => true
]);
