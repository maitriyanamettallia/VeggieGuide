<?php
$conn = new mysqli("localhost", "root", "", "veggieguide");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $conn->real_escape_string($_POST['nama']);
    $email = $conn->real_escape_string($_POST['email']);
    $pesan = $conn->real_escape_string($_POST['pesan']);

    $sql = "INSERT INTO suggestions (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Sukses";
    } else {
        echo "Error";
    }
}
$conn->close();
?>