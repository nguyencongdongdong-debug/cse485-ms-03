<?php

session_start();

$error="";

if($_SERVER["REQUEST_METHOD"]=="POST")
{

    $username=$_POST["username"];
    $password=$_POST["password"];

    if($username=="admin" && $password=="MiniShop@03")
    {
        $_SESSION["auth"]=true;
        $_SESSION["username"]="admin";

        header("Location: dashboard.php");
        exit;
    }

    $error="Sai tài khoản hoặc mật khẩu";
}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Login</title>

</head>

<body>

<h2>MiniShop Login</h2>

<?php

if($error!="")
{
    echo "<p style='color:red'>$error</p>";
}

?>

<form method="post">

Username

<input type="text" name="username">

<br><br>

Password

<input type="password" name="password">

<br><br>

<button>Đăng nhập</button>

</form>

</body>

</html>