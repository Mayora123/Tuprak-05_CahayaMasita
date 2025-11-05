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
    <title>Dashboard</title>
    <style>
        body{font-family: Arial;margin:0;}
        header, footer{background-color:#280872;color:white;padding:15px;text-align:center;}
        nav{background-color:#444;padding:10px;text-align:center;}
        nav a{color:white;margin:0 15px;text-decoration:none;}
        nav a:hover{text-decoration:underline;}
        section{padding:20px;text-align:center;}
    </style>
</head>
<body>
<header>
    <h2>Dashboard</h2>
    <div style="position:absolute;right:20px;top:20px;">Hi, <?php echo $_SESSION['username']; ?></div>
</header>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="makanan.php">Makanan Khas</a>
    <a href="logout.php">Keluar</a>
</nav>

<section>
    <h3>Anda telah berhasil login</h3>
    <p>Selamat datang di halaman Dashboard!</p>
</section>

<footer>
    <p>FOOTER</p>
</footer>
</body>
</html>
