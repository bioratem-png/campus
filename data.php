<?php

include 'connection.php';

$query = mysqli_query($conn, "SELECT * FROM lecturer");

if (!$query) {
    header('Content-Type: application/json');
    echo json_encode(['error' => mysqli_error($conn)]);
    exit;
}

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);

?>