<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>PRIMS Coffee | Aesthetic Coffee Experience</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
body{
    background:#f7f3ef;
    font-family:'Poppins',sans-serif;
}

/* NAVBAR */
.navbar{
    background:rgba(0,0,0,.45);
    backdrop-filter:blur(10px);
}

/* HERO */
.hero{
    height:75vh;
    background:
        linear-gradient(to bottom, rgba(0,0,0,.35), rgba(0,0,0,.75)),
        url('https://images.unsplash.com/photo-1511920170033-f8396924c348?q=80&w=2070');
    background-size:cover;
    background-position:center center;
    background-attachment:fixed;
    display:flex;
    align-items:center;
}

.hero h1{
    font-family:'Playfair Display',serif;
    letter-spacing:1px;
    text-shadow:0 10px 30px rgba(0,0,0,.45);
}

.hero p{
    text-shadow:0 6px 18px rgba(0,0,0,.35);
}

.hero-text{
    animation: fadeInUp 1.3s ease;
}

/* SEARCH */
.search-container{
    margin-top:-60px;
    z-index:10;
    position:relative;
}

.search-box{
    box-shadow:0 20px 50px rgba(0,0,0,.25);
    backdrop-filter: blur(6px);
}

/* MAIN BACKGROUND (ANTI POLOS) */
main{
    position: relative;      /* WAJIB */
    overflow: hidden;        /* WAJIB */

    background:
        linear-gradient(
            rgba(247,243,239,0.78),
            rgba(247,243,239,0.78)
        ),
        url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=1600');
    background-size: cover;
    background-position: center;

    border-radius: 40px;
    padding: 70px 50px;
}

main::after{
    content:"";
    position:absolute;
    inset:0;
    background:url('https://grainy-gradients.vercel.app/noise.svg');
    opacity:.08;
    pointer-events:none;
    border-radius:40px;
}

/* CARD */
.coffee-card{
    background:rgba(255,255,255,.9);
    backdrop-filter: blur(6px);
    border:none;
    border-radius:24px;
    overflow:hidden;
    transition:.4s ease;
}

.coffee-card:hover{
    transform:translateY(-12px) scale(1.02);
    box-shadow:0 18px 40px rgba(0,0,0,.18);
}

.coffee-card img{
    transition:.5s;
}

.coffee-card:hover img{
    transform:scale(1.08);
}

.price{
    background:#3E2723;
    color:white;
    border-radius:30px;
    padding:6px 18px;
    display:inline-block;
}

/* FOOTER */
footer{
    background:#2b1a14;
}

/* ANIMATION */
@keyframes fadeInUp{
    from{opacity:0; transform:translateY(40px);}
    to{opacity:1; transform:translateY(0);}
}

/* MOBILE */
@media(max-width:768px){
    .hero{
        height:65vh;
        background-attachment:scroll;
    }
    main{
        border-radius:25px;
    }
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top navbar-dark">
<div class="container">
<a class="navbar-brand fw-bold fs-4" href="index.php">PRIMS</a>
<a href="login.php" class="btn btn-outline-light rounded-pill px-4">Admin</a>
</div>
</nav>

<header class="hero text-white">
<div class="container hero-text text-center">
<h1 class="display-3 fw-semibold">The Aesthetic Brew</h1>
<p class="lead mt-3">Where every cup tells a story of passion & perfection</p>
</div>
</header>

<div class="container search-container">
<div class="row justify-content-center">
<div class="col-md-6">
<form method="GET" class="bg-white p-2 rounded-pill d-flex search-box">
<input type="text" name="search" class="form-control border-0 rounded-pill px-4" placeholder="Cari kopi favoritmu...">
<button class="btn btn-dark rounded-pill px-4">Search</button>
</form>
</div>
</div>
</div>

<main class="container py-5 mt-4">
<div class="row g-4">

<?php
$query="SELECT * FROM menu";
if(isset($_GET['search'])){
    $keyword=input($_GET['search']);
    $query="SELECT * FROM menu WHERE nama_kopi LIKE '%$keyword%'";
}
$result=mysqli_query($conn,$query);
while($row=mysqli_fetch_assoc($result)):
?>

<div class="col-md-4 col-lg-3">
<div class="coffee-card card h-100">
<img src="uploads/<?= $row['gambar']?>" class="w-100" style="height:220px;object-fit:cover;"
     onerror="this.src='https://placehold.co/400x300?text=PRIMS+Coffee'">
<div class="card-body text-center p-4">
<h5 class="fw-semibold"><?= $row['nama_kopi']?></h5>
<p class="text-muted small"><?= $row['deskripsi']?></p>
<div class="price mt-2">Rp <?= number_format($row['harga'])?></div>
</div>
</div>
</div>

<?php endwhile; ?>

</div>
</main>

<footer class="text-white py-4 text-center">
<p class="mb-0">© 2026 PRIMS Coffee — Crafted with ❤️</p>
</footer>

</body>
</html>
