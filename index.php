<?php
session_start();

if(isset($_POST['login']))
{
$username = $_POST['username'];

setcookie("user", $username, time()+3600, "/");

$_SESSION["username"] = $username;

header("Location: welcome.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
<h2>Login Page</h2>

<form method="post">
<input type="text" name="username" placeholder="Enter Username" required>
<button type="submit" name="login">Login</button>
</form>

</div>

</body>
</html>