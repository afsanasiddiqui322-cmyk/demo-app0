<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Secure Login App</title>
</head>
<body>

<h1>Login App Working</h1>

<h2>Secure Login</h2>

<form method="post" action="login.php">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>

<br>
<a href="register.php">Register</a>

</body>
</html>