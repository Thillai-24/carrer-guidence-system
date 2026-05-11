<?php

session_start();

include 'db.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];

    $password = $_POST['password'];

    $sql = "SELECT * FROM admin
            WHERE username='$username'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['admin'] = $username;

        header("Location: admin.php");

    }
    else{

        echo "Invalid Username or Password";

    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Login</title>

    <style>

        body{
            font-family:Arial;
            background:#141e30;
        }

        .login-box{

            width:350px;

            margin:100px auto;

            background:white;

            padding:30px;

            border-radius:10px;

            text-align:center;
        }

        input{

            width:100%;

            padding:12px;

            margin-top:15px;

            border:1px solid #ccc;

            border-radius:5px;

            box-sizing:border-box;
        }

        button{

            width:100%;

            padding:12px;

            margin-top:20px;

            background:#243b55;

            color:white;

            border:none;

            border-radius:5px;

            cursor:pointer;
        }

    </style>

</head>

<body>

<div class="login-box">

    <h2>Admin Login</h2>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit" name="login">

            Login

        </button>

    </form>

</div>

</body>
</html>