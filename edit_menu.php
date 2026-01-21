<?php 
include 'config.php';

// Proteksi session
if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}

// Validasi ID
$id = intval($_GET['id'] ?? 0);
$result = mysqli_query($conn, "SELECT * FROM menu WHERE id=$id");

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: admin.php");
    exit;
}

$data = mysqli_fetch_assoc($result);

// Update data
if (isset($_POST['update'])) {
    $nama = input($_POST['nama_kopi']);
    $harga = input($_POST['harga']);
    $deskripsi = input($_POST['deskripsi']);

    if (!empty($nama) && !empty($harga)) {
        $query = "UPDATE menu 
                  SET nama_kopi='$nama', harga='$harga', deskripsi='$deskripsi' 
                  WHERE id=$id";

        if (mysqli_query($conn, $query)) {
            header("Location: admin.php");
            exit;
        } else {
            $error = "Gagal menyimpan perubahan.";
        }
    } else {
        $error = "Nama dan harga wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu | PRIMS Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f6f1ec;
            font-family: 'Segoe UI', sans-serif;
        }
        .card{
            border-radius:20px;
        }
        .btn-primary{
            background:#3E2723;
            border:none;
        }
        .btn-primary:hover{
            background:#2b1a14;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4">
                <h3 class="fw-bold mb-3 text-center">Edit Menu Kopi</h3>
                <p class="text-center text-muted mb-4">Perbarui informasi menu PRIMS Coffee</p>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Kopi</label>
                        <input type="text" name="nama_kopi" class="form-control" value="<?= $data['nama_kopi']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4"><?= $data['deskripsi']; ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="admin.php" class="btn btn-outline-secondary">Kembali</a>
                        <button type="submit" name="update" class="btn btn-primary px-4">Simpan Perubahan</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>
