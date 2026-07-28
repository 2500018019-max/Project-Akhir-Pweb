<?php
include 'koneksi.php';
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM menu WHERE id_menu = '$id'");
echo json_encode(mysqli_fetch_assoc($query));
?>