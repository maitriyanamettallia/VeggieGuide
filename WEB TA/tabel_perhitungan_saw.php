<?php
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "veggieguide");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 1. Ambil semua data restoran
$query = $conn->query("SELECT name, c1, c2, c3, c4, c5 FROM restaurants");
$alternatifs = [];

// Array untuk menyimpan nilai maksimal (karena semua kriteria adalah Benefit)
$max = ['c1' => 0, 'c2' => 0, 'c3' => 0, 'c4' => 0, 'c5' => 0];

while($row = $query->fetch_assoc()) {
    $alternatifs[] = $row;
    // Deteksi otomatis nilai maksimal untuk pembagi normalisasi
    if($row['c1'] > $max['c1']) $max['c1'] = $row['c1'];
    if($row['c2'] > $max['c2']) $max['c2'] = $row['c2'];
    if($row['c3'] > $max['c3']) $max['c3'] = $row['c3'];
    if($row['c4'] > $max['c4']) $max['c4'] = $row['c4'];
    if($row['c5'] > $max['c5']) $max['c5'] = $row['c5'];
}

// 2. Bobot Utama dari sistem Anda (Price, Taste, Attitude, Location, Menu)
$W = [4, 5, 4, 3, 3];

// 3. Proses Normalisasi dan Hitung Skor V
foreach($alternatifs as $key => $r) {
    // Normalisasi R (Nilai / Nilai Max)
    $n1 = $r['c1'] / $max['c1'];
    $n2 = $r['c2'] / $max['c2'];
    $n3 = $r['c3'] / $max['c3'];
    $n4 = $r['c4'] / $max['c4'];
    $n5 = $r['c5'] / $max['c5'];
    
    // Hitung Skor Akhir (V)
    $score = ($n1 * $W[0]) + ($n2 * $W[1]) + ($n3 * $W[2]) + ($n4 * $W[3]) + ($n5 * $W[4]);
    
    // Simpan nilai normalisasi & skor untuk ditampilkan
    $alternatifs[$key]['n1'] = $n1;
    $alternatifs[$key]['n2'] = $n2;
    $alternatifs[$key]['n3'] = $n3;
    $alternatifs[$key]['n4'] = $n4;
    $alternatifs[$key]['n5'] = $n5;
    $alternatifs[$key]['score'] = $score;
}

// 4. Urutkan dari Skor Tertinggi (Ranking 1) ke Terendah
usort($alternatifs, function($a, $b) {
    return $b['score'] <=> $a['score'];
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Matriks SAW - VeggieGuide</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #f4fcf9; padding: 40px; }
        .table-box { background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .score-badge { background: #29ca8e; color: white; padding: 5px 15px; border-radius: 20px; font-weight: bold; }
        .table th { text-align: center; vertical-align: middle !important; background: #29ca8e; color: white; border: none !important;}
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 table-box">
                <h2 class="text-center" style="color: #333; font-weight: bold; margin-bottom: 30px;">
                    Matriks Kalkulasi SAW Keseluruhan
                </h2>
                
                <table class="table table-bordered table-striped text-center">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th style="text-align: left;">Nama Restoran</th>
                            <th>Total Skor (V)</th>
                            <th>C1 (Harga)</th>
                            <th>C2 (Rasa)</th>
                            <th>C3 (Layanan)</th>
                            <th>C4 (Lokasi)</th>
                            <th>C5 (Menu)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $rank = 1;
                        foreach($alternatifs as $r): ?>
                        <tr>
                            <td style="font-size: 18px; font-weight: bold; color: #555;"><?= $rank++ ?></td>
                            <td style="text-align: left; font-weight: 700; color: #333;"><?= $r['name'] ?></td>
                            <td><span class="score-badge"><?= round($r['score'], 3) ?></span></td>
                            
                            <td><?= $r['c1'] ?> <br><small class="text-muted">(N: <?= round($r['n1'], 3) ?>)</small></td>
                            <td><?= $r['c2'] ?> <br><small class="text-muted">(N: <?= round($r['n2'], 3) ?>)</small></td>
                            <td><?= $r['c3'] ?> <br><small class="text-muted">(N: <?= round($r['n3'], 3) ?>)</small></td>
                            <td><?= $r['c4'] ?> <br><small class="text-muted">(N: <?= round($r['n4'], 3) ?>)</small></td>
                            <td><?= $r['c5'] ?> <br><small class="text-muted">(N: <?= round($r['n5'], 3) ?>)</small></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>