<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <style>

        body{
            font-family: Arial;
            background:#FFF8F0;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .login-box{
            background:white;
            padding:40px;
            width:300px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            color:#D4AF37;
        }

        input{
            width:100%;
            padding:12px;
            margin-top:10px;
        }

        button{
            width:100%;
            padding:12px;
            background:#D4AF37;
            border:none;
            color:white;
            margin-top:15px;
            cursor:pointer;
        }

    </style>

</head>
<body>

<div class="login-box">

<?php

session_start();

$username = "admin";
$password = "12345";

if(isset($_POST['login'])) {

    $user = $_POST['username'];
    $pass = $_POST['password'];

    if($user == $username && $pass == $password) {

        $_SESSION['admin'] = $user;
        header("Location: admin_dashboard.php");
exit();

    } else {

       $message = "Invalid Username or Password!";
    }
}
?>

<h2>Admin Login</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username">

<input type="password" name="password" placeholder="Password">

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>