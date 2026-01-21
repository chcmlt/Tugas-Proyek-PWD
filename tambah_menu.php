<?php 
include 'config.php';

// Cek Session Admin
if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}

if (isset($_POST['submit'])) {
    $nama = input($_POST['nama_kopi']);
    $harga = input($_POST['harga']);
    $deskripsi = input($_POST['deskripsi']);

    if (!empty($nama) && !empty($harga)) {
        $query = "INSERT INTO menu (nama_kopi, harga, deskripsi) 
                  VALUES ('$nama', '$harga', '$deskripsi')";
        if (mysqli_query($conn, $query)) {
            header("Location: admin.php");
            exit;
        }
    } else {
        $error = "Nama dan Harga wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Menu | PRIMS Coffee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
body{
    background:#f7f3ef;
    font-family:'Poppins',sans-serif;
}

.card-form{
    border:none;
    border-radius:24px;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
}

h3{
    font-family:'Playfair Display',serif;
}

.btn-primary{
    background:#3E2723;
    border:none;
    border-radius:30px;
}

.btn-primary:hover{
    background:#2b1a14;
}

.form-control{
    border-radius:14px;
}
</style>
</head>

<body>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card card-form p-4">
<h3 class="mb-4 text-center">Tambah Koleksi Kopi</h3>

<?php if(isset($error)): ?>
<div class="alert alert-danger text-center"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Nama Kopi</label>
<input type="text" name="nama_kopi" class="form-control" placeholder="Contoh: Caramel Macchiato" required>
</div>

<div class="mb-3">
<label class="form-label">Harga (Rp)</label>
<input type="number" name="harga" class="form-control" placeholder="35000" required>
</div>

<div class="mb-4">
<label class="form-label">Deskripsi Singkat</label>
<textarea name="deskripsi" class="form-control" rows="3" placeholder="Aroma khas dengan sentuhan karamel lembut..."></textarea>
</div>

<div class="d-flex justify-content-center gap-3">
<button type="submit" name="submit" class="btn btn-primary px-4">Simpan Menu</button>
<a href="admin.php" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
</div>

</form>
</div>

</div>
</div>
</div>

</body>
</html>
