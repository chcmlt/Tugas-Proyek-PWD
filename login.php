<?php 
include 'config.php';

if (isset($_POST['login'])) {
    $username = input($_POST['username']);
    $password = $_POST['password'];

    if ($username == "admin" && $password == "admin123") {
        $_SESSION['admin'] = $username;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Login | PRIMS Coffee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
body{
    min-height:100vh;
    background:
    linear-gradient(to bottom,rgba(0,0,0,.5),rgba(0,0,0,.8)),
    url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=2000');
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:'Poppins',sans-serif;
}

.login-card{
    width:100%;
    max-width:420px;
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(12px);
    border-radius:24px;
    border:1px solid rgba(255,255,255,.25);
    box-shadow:0 20px 50px rgba(0,0,0,.4);
    color:white;
}

.login-card h3{
    font-family:'Playfair Display',serif;
}

.form-control{
    background:rgba(255,255,255,.15);
    border:none;
    color:white;
}

.form-control::placeholder{
    color:rgba(255,255,255,.7);
}

.form-control:focus{
    background:rgba(255,255,255,.25);
    box-shadow:none;
    color:white;
}

.btn-login{
    background:#3E2723;
    border:none;
    border-radius:30px;
}

.btn-login:hover{
    background:#2b1a14;
}
</style>
</head>

<body>

<div class="login-card p-5">

<h3 class="text-center mb-4">Admin Access</h3>

<?php if(isset($error)): ?>
<div class="alert alert-danger text-center"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
<div class="mb-3">
<input type="text" name="username" class="form-control rounded-pill px-4 py-2" placeholder="Username" required>
</div>

<div class="mb-4">
<input type="password" name="password" class="form-control rounded-pill px-4 py-2" placeholder="Password" required>
</div>

<button type="submit" name="login" class="btn btn-login w-100 py-2 shadow">Sign In</button>

<a href="index.php" class="d-block text-center mt-4 text-light text-decoration-none">← Back to Home</a>
</form>

</div>

</body>
</html>
