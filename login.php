<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Website</title>
    <style>
        body{
            font-family: Arial;
            background-color: #eaeaea;
            margin: 0;
            padding: 0;
        }
        header, footer{
            background-color: #280872;
            color: white;
            text-align: center;
            padding: 15px;
        }
        .container{
            background-color: white;
            width: 350px;
            margin: 80px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 5px rgba(0,0,0,0.2);
        }
        input{
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type=submit]{
            background-color: #280872;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type=submit]:hover{
            background-color: #3c10a0;
        }
    </style>
</head>
<body>
<header>
    <h2>HEADER</h2>
</header>

<div class="container">
    <h3>Login</h3>
    <form method="post" action="ceklogin.php">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <input type="submit" value="Login">
    </form>

    <?php
    if(isset($_SESSION['error'])){
        echo "<p style='color:red;text-align:center;'>".$_SESSION['error']."</p>";
        unset($_SESSION['error']);
    }
    ?>
</div>

<footer>
    <p>FOOTER</p>
</footer>
</body>
</html>
