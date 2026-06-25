<?php

$conn = mysqli_connect("localhost","root","","db_");

$data = [];

$q = mysqli_query($conn,"
SELECT
ROUND(AVG(rating),1) rata,
COUNT(*) total
FROM website_reviews
");

$data['summary'] = mysqli_fetch_assoc($q);

for($i=1;$i<=5;$i++){

    $r = mysqli_query(
        $conn,
        "SELECT COUNT(*) jumlah
         FROM website_reviews
         WHERE komentar=$i"
    );

    $row = mysqli_fetch_assoc($r);

    $data['stars'][$i] = $row['jumlah'];
}

echo json_encode($data);