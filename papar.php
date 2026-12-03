<?php
session_start();

$_SESSION['nama'] = $_POST['nama'];
$_SESSION['matrik'] = $_POST['matrik'];
$_SESSION['kursus'] = $_POST['kursus'];
$_SESSION['umur'] = $_POST['umur'];
$_SESSION['jantina'] = $_POST['jantina'];

header("Location: papar.php");
exit();
?>