<?php
session_start();
include 'db.php';
$message = "";
if (isset($_POST['login'])) {
   $username = trim($_POST['username']);
   $password = $_POST['password'];
   $sql = "SELECT UserID, UserName, password
           FROM Users
           WHERE UserName = :username";
   $stmt = $conn->prepare($sql);
   $stmt->execute([
       ':username' => $username
   ]);
   $user = $stmt->fetch(PDO::FETCH_ASSOC);
   if ($user && password_verify($password, $user['password'])) {
       $_SESSION['UserID'] = $user['UserID'];
       $_SESSION['UserName'] = $user['UserName'];
       header("Location: dashboard.php");
       exit();
   } else {
       $message = "Incorrect username or password.";
   }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Smart Pantry</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
<h1>Smart Pantry</h1>
<h2>Welcome Back!</h2>
<p>Login to your account</p>
<form method="POST">
<label>Username</label>
<input type="text" name="username" required>
<label>Password</label>
<input type="password" name="password" required>
<button type="submit" name="login">
           Login
</button>
</form>
<p><?php echo htmlspecialchars($message); ?></p>
<p>
       Don't have an account?
<a href="register.php">Create Account</a>
</p>
</div>
</body>
</html>