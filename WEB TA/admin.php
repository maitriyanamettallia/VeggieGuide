<?php
session_start();
$conn = new mysqli("localhost", "root", "", "veggieguide");

// Proteksi Login
if(!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }
$page = isset($_GET['page']) ? $_GET['page'] : 'restoran';

// Logika Logout & Kembali ke Web
if(isset($_GET['logout'])) { session_destroy(); header("Location: login.php"); exit; }
if(isset($_GET['kembali_ke_web'])) { session_destroy(); header("Location: index.html"); exit; }

// --- 1. LOGIKA RESTORAN (CRUD) ---
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM restaurants WHERE id=$id");
    header("Location: admin.php?page=restoran&pesan=dihapus"); exit;
}

if(isset($_POST['add_resto'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $rating = $_POST['rating'];
    $ulasan_count = $_POST['ulasan_count'];
    $c1 = $_POST['c1']; $c2 = $_POST['c2']; $c3 = $_POST['c3']; $c4 = $_POST['c4']; $c5 = $_POST['c5'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $path = "images/" . $gambar;
    if(move_uploaded_file($tmp, $path)) {
        $conn->query("INSERT INTO restaurants (name, rating, ulasan_count, c1, c2, c3, c4, c5, img) VALUES ('$name', '$rating', '$ulasan_count', '$c1', '$c2', '$c3', '$c4', '$c5', '$path')");
        header("Location: admin.php?page=restoran&pesan=ditambah"); exit;
    }
}

if(isset($_POST['edit_resto'])) {
    $id = $_POST['id'];
    $name = $conn->real_escape_string($_POST['name']);
    $rating = $_POST['rating'];
    $ulasan_count = $_POST['ulasan_count'];
    $c1 = $_POST['c1']; $c2 = $_POST['c2']; $c3 = $_POST['c3']; $c4 = $_POST['c4']; $c5 = $_POST['c5'];
    
    if($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $path = "images/" . $gambar;
        move_uploaded_file($tmp, $path);
        $sql = "UPDATE restaurants SET name='$name', rating='$rating', ulasan_count='$ulasan_count', c1='$c1', c2='$c2', c3='$c3', c4='$c4', c5='$c5', img='$path' WHERE id=$id";
    } else {
        $sql = "UPDATE restaurants SET name='$name', rating='$rating', ulasan_count='$ulasan_count', c1='$c1', c2='$c2', c3='$c3', c4='$c4', c5='$c5' WHERE id=$id";
    }
    $conn->query($sql);
    header("Location: admin.php?page=restoran&pesan=diedit"); exit;
}

// --- 2. LOGIKA ADMIN (DENGAN ENKRIPSI MD5) ---
if(isset($_POST['add_admin'])) {
    $new_user = $conn->real_escape_string($_POST['new_username']);
    $new_nama = $conn->real_escape_string($_POST['new_nama']);
    $new_pass = md5($_POST['new_password']); // Enkripsi MD5
    $conn->query("INSERT INTO admins (username, password, nama_lengkap) VALUES ('$new_user', '$new_pass', '$new_nama')");
    header("Location: admin.php?page=admin&pesan=admin_sukses"); exit;
}

if(isset($_POST['update_admin_pass'])) {
    $id = $_POST['admin_id'];
    $new_pass = md5($_POST['new_password']); // Enkripsi MD5
    $conn->query("UPDATE admins SET password='$new_pass' WHERE id=$id");
    header("Location: admin.php?page=admin&pesan=pass_updated"); exit;
}

if(isset($_GET['delete_admin'])) {
    $id = $_GET['delete_admin'];
    $conn->query("DELETE FROM admins WHERE id=$id");
    header("Location: admin.php?page=admin&pesan=admin_dihapus"); exit;
}

// --- 3. LOGIKA SARAN ---
if(isset($_GET['delete_saran'])) {
    $id = $_GET['delete_saran'];
    $conn->query("DELETE FROM suggestions WHERE id=$id");
    header("Location: admin.php?page=saran&pesan=saran_dihapus"); exit;
}

$nama_kriteria = [1 => 'C1 (Price)', 2 => 'C2 (Quality)', 3 => 'C3 (Service)', 4 => 'C4 (Location)', 5 => 'C5 (Variety)'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard - VeggieGuide</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Muli:300,700|Nunito');
        body { background: #f4fcf9; font-family: 'Nunito', sans-serif; color: #555; overflow-x: hidden; margin: 0; padding: 0; }
        h4 { font-family: 'Muli', sans-serif; font-weight: bold; color: #333; }
        #wrapper { padding-left: 250px; transition: all 0.4s ease; }
        #sidebar-wrapper { z-index: 1000; position: fixed; top: 0; left: 250px; width: 250px; height: 100vh; margin-left: -250px; background: #1a1a1a; transition: all 0.4s ease; box-shadow: 2px 0 15px rgba(0,0,0,0.1); overflow-y: auto; }
        .sidebar-brand { height: 75px; padding: 20px; font-size: 22px; color: #fff; font-weight: bold; border-bottom: 1px solid #333; }
        .sidebar-nav { padding: 0; list-style: none; }
        .sidebar-nav li a { display: block; text-decoration: none; color: #bbb; padding: 18px 20px; font-size: 15px; transition: 0.3s; }
        .sidebar-nav li a:hover, .sidebar-nav li.active a { background: #29ca8e; color: #fff; border-left: 5px solid #fff; }
        #page-content-wrapper { width: 100%; padding: 30px; position: relative; transition: all 0.4s ease; }
        .top-navbar { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(8px); padding: 15px 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 15px; z-index: 990; }
        .card-box { background: #ffffff; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .form-control { border-radius: 8px; border: 1px solid #ddd; }
        .btn-green { background: #29ca8e; color: #fff; border-radius: 50px; font-weight: bold; }
        #menu-toggle { display: none; background: #29ca8e; color: #fff; border: none; border-radius: 8px; padding: 8px 14px; font-size: 18px; margin-right: 15px; cursor: pointer; }
        @media (max-width: 768px) { #wrapper { padding-left: 0; } #sidebar-wrapper { left: 0; width: 250px; margin-left: -250px; } #wrapper.toggled #sidebar-wrapper { margin-left: 0; } #menu-toggle { display: inline-block; } }
    </style>
</head>
<body>

<div id="wrapper">
    <div id="sidebar-wrapper">
        <div class="sidebar-brand"><i class="fa fa-leaf text-success"></i> VeggieGuide</div>
        <ul class="sidebar-nav">
            <li class="<?= $page=='restoran' ? 'active' : '' ?>"><a href="?page=restoran"><i class="fa fa-cutlery"></i> Restaurant Data</a></li>
            <li class="<?= $page=='perhitungan' ? 'active' : '' ?>"><a href="?page=perhitungan"><i class="fa fa-calculator"></i> SAW Calculation</a></li>
            <li class="<?= $page=='saran' ? 'active' : '' ?>"><a href="?page=saran"><i class="fa fa-comments"></i> Feedback Box</a></li>
            <li class="<?= $page=='admin' ? 'active' : '' ?>"><a href="?page=admin"><i class="fa fa-users"></i> Manage Admins</a></li>
            <li><a href="?logout=true" style="color: #ff4757;"><i class="fa fa-sign-out"></i> Logout</a></li>
        </ul>
    </div>

    <div id="page-content-wrapper">
        <div class="top-navbar">
            <div>
                <button id="menu-toggle"><i class="fa fa-bars"></i></button>
                <h4 style="margin:0;">Dashboard <small class="text-muted">/ <?= ucfirst($page) ?></small></h4>
            </div>
            <a href="admin.php?kembali_ke_web=true" class="btn btn-default btn-sm"><i class="fa fa-globe"></i> Main Website</a>
        </div>

        <?php if($page == 'restoran'): ?>
        <div class="card-box">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h4 style="margin:0;">Restaurant Inventory</h4>
                <button class="btn btn-green btn-sm" data-toggle="modal" data-target="#addModal"><i class="fa fa-plus"></i> Add New</button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>No.</th><th>Photo</th><th>Name</th><th>Rating</th><th>C1-C5</th><th class="text-center">Action</th></tr></thead>
                    <tbody>
                        <?php $no=1; $res=$conn->query("SELECT * FROM restaurants ORDER BY id ASC"); while($r=$res->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><img src="<?= $r['img'] ?>" width="50" style="border-radius:5px;"></td>
                            <td><b><?= htmlspecialchars($r['name']) ?></b></td>
                            <td><i class="fa fa-star text-warning"></i> <?= $r['rating'] ?></td>
                            <td><?= "{$r['c1']}, {$r['c2']}, {$r['c3']}, {$r['c4']}, {$r['c5']}" ?></td>
                            <td class="text-center">
                                <button class="btn btn-info btn-xs" data-toggle="modal" data-target="#editModal<?= $r['id'] ?>"><i class="fa fa-edit"></i></button>
                                <a href="admin.php?delete=<?= $r['id'] ?>" class="btn btn-danger btn-xs" onclick="return confirm('Hapus?')"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                        
                        <div id="editModal<?= $r['id'] ?>" class="modal fade" role="dialog">
                            <div class="modal-dialog"><div class="modal-content" style="border-radius:15px;">
                                <form method="POST" enctype="multipart/form-data"><div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                    <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="<?= $r['name'] ?>" required></div>
                                    <div class="row">
                                        <div class="col-xs-6"><label>Rating</label><input type="number" step="0.1" name="rating" class="form-control" value="<?= $r['rating'] ?>"></div>
                                        <div class="col-xs-6"><label>Reviews</label><input type="number" name="ulasan_count" class="form-control" value="<?= $r['ulasan_count'] ?>"></div>
                                    </div>
                                    <div class="form-group"><label>Photo (Optional)</label><input type="file" name="gambar" class="form-control"></div>
                                    <div class="row">
                                        <?php for($i=1;$i<=5;$i++): ?>
                                        <div class="col-xs-4"><label>C<?= $i ?></label><input type="number" name="c<?= $i ?>" class="form-control" value="<?= $r['c'.$i] ?>"></div>
                                        <?php endfor; ?>
                                    </div>
                                </div><div class="modal-footer"><button type="submit" name="edit_resto" class="btn btn-green">Save</button></div></form>
                            </div></div>
                        </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <?php if($page == 'perhitungan'): ?>
        <div class="card-box">
            <h4>SAW Calculation Matrix (Max Preference)</h4>
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead style="background:#29ca8e; color:#fff;"><tr><th>Rank</th><th class="text-left">Name</th><th>Total (V)</th><th>C1</th><th>C2</th><th>C3</th><th>C4</th><th>C5</th></tr></thead>
                    <tbody>
                        <?php
                        $data = $conn->query("SELECT * FROM restaurants");
                        $alternatifs = []; $max = ['c1'=>0,'c2'=>0,'c3'=>0,'c4'=>0,'c5'=>0];
                        while($row = $data->fetch_assoc()){
                            $alternatifs[] = $row;
                            foreach($max as $c => $val) if($row[$c] > $max[$c]) $max[$c] = $row[$c];
                        }
                        foreach($alternatifs as $k => $r){
                            $score = 0; $W = [4, 5, 4, 3, 3];
                            for($i=1;$i<=5;$i++){
                                $n = $max['c'.$i] > 0 ? $r['c'.$i]/$max['c'.$i] : 0;
                                $score += ($n * $W[$i-1]);
                                $alternatifs[$k]['n'.$i] = $n;
                            }
                            $alternatifs[$k]['score'] = $score;
                        }
                        usort($alternatifs, fn($a, $b) => $b['score'] <=> $a['score']);
                        $rank=1; foreach($alternatifs as $r): ?>
                        <tr>
                            <td><?= $rank++ ?></td><td class="text-left"><b><?= $r['name'] ?></b></td>
                            <td><span class="label label-primary"><?= round($r['score'], 3) ?></span></td>
                            <?php for($i=1;$i<=5;$i++): ?><td><?= $r['c'.$i] ?> <br><small>(N:<?= round($r['n'.$i],2) ?>)</small></td><?php endfor; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <?php if($page == 'saran'): ?>
        <div class="card-box">
            <h4>Feedback Box</h4>
            <table class="table table-hover">
                <thead><tr><th>Sender</th><th>Message</th><th>Action</th></tr></thead>
                <tbody>
                    <?php $saran = $conn->query("SELECT * FROM suggestions ORDER BY id DESC"); while($s=$saran->fetch_assoc()): ?>
                    <tr><td><b><?= htmlspecialchars($s['nama']) ?></b></td><td>"<?= htmlspecialchars($s['pesan']) ?>"</td><td><a href="?page=saran&delete_saran=<?= $s['id'] ?>" class="btn btn-danger btn-xs">Hapus</a></td></tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <?php if($page == 'admin'): ?>
        <div class="row">
            <div class="col-md-4">
                <div class="card-box">
                    <h4>Add Admin</h4><hr>
                    <form method="POST">
                        <div class="form-group"><label>Full Name</label><input type="text" name="new_nama" class="form-control" required></div>
                        <div class="form-group"><label>Username</label><input type="text" name="new_username" class="form-control" required></div>
                        <div class="form-group"><label>Password</label><input type="text" name="new_password" class="form-control" required></div>
                        <button type="submit" name="add_admin" class="btn btn-green btn-block">Register</button>
                    </form>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card-box">
                    <h4>Registered Admins</h4>
                    <table class="table">
                        <thead><tr><th>Name</th><th>User</th><th>Pass (MD5)</th><th class="text-center">Action</th></tr></thead>
                        <tbody>
                            <?php $admins = $conn->query("SELECT * FROM admins"); while($a=$admins->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($a['nama_lengkap']) ?></td>
                                <td><span class="label label-default"><?= htmlspecialchars($a['username']) ?></span></td>
                                <td><code><?= substr($a['password'], 0, 10) ?>...</code></td>
                                <td class="text-center">
                                    <button class="btn btn-info btn-xs" data-toggle="modal" data-target="#editPass<?= $a['id'] ?>"><i class="fa fa-key"></i></button>
                                    <a href="admin.php?page=admin&delete_admin=<?= $a['id'] ?>" class="btn btn-danger btn-xs" onclick="return confirm('Hapus?')"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                            <div id="editPass<?= $a['id'] ?>" class="modal fade" role="dialog">
                                <div class="modal-dialog modal-sm"><div class="modal-content"><form method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="admin_id" value="<?= $a['id'] ?>">
                                        <label>New Password for <?= $a['username'] ?></label>
                                        <input type="text" name="new_password" class="form-control" required>
                                    </div>
                                    <div class="modal-footer"><button type="submit" name="update_admin_pass" class="btn btn-green btn-sm">Update</button></div>
                                </form></div></div>
                            </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<div id="addModal" class="modal fade" role="dialog">
    <div class="modal-dialog"><div class="modal-content" style="border-radius:15px;">
        <div class="modal-header" style="background:#29ca8e; color:#fff;"><h4>Add New Restaurant</h4></div>
        <form method="POST" enctype="multipart/form-data"><div class="modal-body">
            <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div>
            <div class="row">
                <div class="col-xs-6"><label>Rating</label><input type="number" step="0.1" name="rating" class="form-control" required></div>
                <div class="col-xs-6"><label>Reviews</label><input type="number" name="ulasan_count" class="form-control" required></div>
            </div>
            <div class="form-group"><label>Photo</label><input type="file" name="gambar" class="form-control" required></div>
            <div class="row">
                <?php for($i=1;$i<=5;$i++): ?><div class="col-xs-4"><label>C<?= $i ?></label><input type="number" name="c<?= $i ?>" class="form-control" required></div><?php endfor; ?>
            </div>
        </div><div class="modal-footer"><button type="submit" name="add_resto" class="btn btn-green">Save</button></div></form>
    </div></div>
</div>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>$("#menu-toggle").click(function(e){e.preventDefault();$("#wrapper").toggleClass("toggled");});</script>
</body>
</html>