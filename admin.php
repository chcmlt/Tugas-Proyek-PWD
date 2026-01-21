<?php 
include 'config.php';

if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}

// CREATE
if (isset($_POST['add'])) {
    $nama  = input($_POST['nama']);
    $harga = input($_POST['harga']);
    $desc  = input($_POST['desc']);

    $gambar = $_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/".$gambar);

    if(!empty($nama) && !empty($harga)) {
        mysqli_query($conn, "INSERT INTO menu (nama_kopi, harga, deskripsi, gambar) 
                             VALUES ('$nama','$harga','$desc','$gambar')");
    }
}

// DELETE
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM menu WHERE id=$id");
    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | PRIMS Coffee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
body{ background:#f7f3ef; font-family:'Poppins',sans-serif; }
.dashboard{ border-radius:24px; box-shadow:0 15px 40px rgba(0,0,0,.15); }
h2{ font-family:'Playfair Display',serif; }
.btn-primary{ background:#3E2723; border:none; border-radius:30px; }
.btn-primary:hover{ background:#2b1a14; }
.btn-danger{ border-radius:30px; }
.btn-success{ border-radius:30px; }
.table thead{ background:#2b1a14; color:white; }
@media print { .no-print{ display:none!important; } }
</style>
</head>

<body class="p-4">

<div class="container dashboard bg-white p-4">

<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <h2>PRIMS Coffee — Menu Management</h2>
    <div>
        <button onclick="window.print()" class="btn btn-success me-2">Cetak</button>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

<form method="POST" enctype="multipart/form-data" class="row g-3 mb-5 no-print border-bottom pb-4">

<div class="col-md-3">
<input type="text" name="nama" class="form-control rounded-pill" placeholder="Nama Kopi" required>
</div>

<div class="col-md-2">
<input type="number" name="harga" class="form-control rounded-pill" placeholder="Harga" required>
</div>

<div class="col-md-3">
<input type="text" name="desc" class="form-control rounded-pill" placeholder="Deskripsi">
</div>

<div class="col-md-2">
<input type="file" name="gambar" class="form-control rounded-pill">
</div>

<div class="col-md-2">
<button type="submit" name="add" class="btn btn-primary w-100">Tambah Menu</button>
</div>

</form>

<table class="table table-hover align-middle">
<thead>
<tr>
<th>Gambar</th>
<th>Nama Menu</th>
<th>Harga</th>
<th class="no-print">Aksi</th>
</tr>
</thead>
<tbody>

<?php $res = mysqli_query($conn,"SELECT * FROM menu"); while($row=mysqli_fetch_assoc($res)): ?>

<tr>
<td><img src="uploads/<?= $row['gambar']?>" width="70" class="rounded-3"></td>
<td><?= $row['nama_kopi']?></td>
<td>Rp <?= number_format($row['harga'])?></td>
<td class="no-print">
<a href="?del=<?= $row['id']?>" onclick="return confirm('Hapus menu ini?')" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</a>
</td>
</tr>

<?php endwhile; ?>

</tbody>
</table>

</div>

</body>
</html>
