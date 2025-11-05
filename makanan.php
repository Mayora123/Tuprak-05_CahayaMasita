<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Makanan Khas</title>
    <style>
        body{font-family:Arial;margin:0;}
        header, footer{background-color:#280872;color:white;padding:15px;text-align:center;}
        nav{background-color:#444;padding:10px;text-align:center;}
        nav a{color:white;margin:0 15px;text-decoration:none;}
        nav a:hover{text-decoration:underline;}
        section{padding:20px;text-align:center;}
    </style>
</head>
<body>
<header>
    <h2>Makanan Khas</h2>
    <div style="position:absolute;right:20px;top:20px;">Hi, <?php echo $_SESSION['username']; ?></div>
</header>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="makanan.php">Makanan Khas</a>
    <a href="logout.php">Keluar</a>
</nav>

<section>
    <h3>Daftar Makanan Khas Nusantara</h3>
    <ul style="list-style:none;">
        <li>Nasi Goreng</li>
        <li>Sate Ayam</li>
        <li>Rendang</li>
        <li>Soto Betawi</li>
        <li>Bakso</li>
    </ul>
</section>

<footer>
    <p>FOOTER</p>
</footer>
</body>
</html>
