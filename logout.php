<?php
session_start();

// Hapus semua session
$_SESSION = [];
session_destroy();

// Redirect ke homepage
header("Location: index.php");
exit;
