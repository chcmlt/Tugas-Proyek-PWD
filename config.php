<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "prims_coffee");
if (!$conn) {
    die("Koneksi database gagal!");
}

function input($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}
?>
