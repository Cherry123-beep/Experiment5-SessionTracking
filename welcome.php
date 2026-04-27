<?php
session_start();

if(!isset($_SESSION["username"]))
{
header("Location: index.php");
}

$user = $_SESSION["username"];
?>

<!DOCTYPE html>
<html>
<head>
<title>Welcome</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
<h2>Welcome <?php echo $user; ?></h2>

<p>Cookie User:
<?php
if(isset($_COOKIE["user"]))
echo $_COOKIE["user"];
?>
</p>

<p>Session Active</p>

<a href="logout.php">Logout</a>

</div>

</body>
</html>