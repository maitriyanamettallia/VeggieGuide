<?php
// File: get_restaurants.php
$conn = new mysqli("localhost", "root", "", "veggieguide");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM restaurants";
$result = $conn->query($sql);

$data = array();
while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Kirim data dalam format JSON
header('Content-Type: application/json');
echo json_encode($data);
?>