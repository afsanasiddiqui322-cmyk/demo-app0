<?php
include 'db.php';

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $error = "Both fields are required";
    } else {
        // Password hash
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Prepared statement
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        if($stmt->execute([$username, $hashed])){
            header("Location: index.php");
            exit;
        } else {
            $error = "Username already exists";
        }
    }
}
?>

<form method="post">
<h2>Register</h2>
<input name="username" placeholder="Username"><br><br>
<input name="password" type="password" placeholder="Password"><br><br>
<button name="register">Register</button>
<p style="color:red"><?php echo $error ?? ''; ?></p>
</form>