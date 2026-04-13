<?php
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "veggieguide");

if(isset($_POST['id_resto']) && isset($_POST['rating_baru'])) {
    $id = (int)$_POST['id_resto'];
    $rating_baru = (float)$_POST['rating_baru'];

    // 1. Ambil data rating dan jumlah ulasan saat ini dari database
    $res = $conn->query("SELECT rating, ulasan_count FROM restaurants WHERE id=$id");
    
    if($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $rating_lama = (float)$row['rating'];
        $count_lama = (int)$row['ulasan_count'];

        // 2. Rumus menghitung rata-rata bintang yang baru
        $count_baru = $count_lama + 1; // Tambah 1 orang
        $total_bintang = ($rating_lama * $count_lama) + $rating_baru;
        $rating_update = round($total_bintang / $count_baru, 1); // Bulatkan 1 angka di belakang koma (misal 4.6)

        // 3. Update kembali ke database restoran
        $conn->query("UPDATE restaurants SET rating='$rating_update', ulasan_count='$count_baru' WHERE id=$id");

        echo "success";
    } else {
        echo "error";
    }
}
?>