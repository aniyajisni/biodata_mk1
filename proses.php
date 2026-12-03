<?php
session_start();
?>

<html>
<head>
    <title>Papar Biodata</title>
</head>
<body>

<h2>BIODATA PELAJAR</h2>

Nama: <?php echo $_SESSION['nama']; ?><br><br>

No Matrik: <?php echo $_SESSION['matrik']; ?><br><br>

Kursus: <?php echo $_SESSION['kursus']; ?><br><br>

Umur: <?php echo $_SESSION['umur']; ?><br><br>

Jantina: <?php echo $_SESSION['jantina']; ?><br><br>

<a href="index.php">Kembali</a>

</body>
</html>