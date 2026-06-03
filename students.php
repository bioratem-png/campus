<?php

include 'connection.php';

// Force JSON header immediately for security and clean parsing
header('Content-Type: application/json');

// FIXED: Changed "student" to "students" to match your phpMyAdmin table
$query = mysqli_query($conn, "SELECT * FROM students");

if (!$query) {
    echo json_encode(['error' => mysqli_error($conn)]);
    exit;
}

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data);

?>
