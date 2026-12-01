<?php
include 'db.php';
$message = "";
if (isset($_POST['register'])) {
   $username = $_POST['username'];
   $email = $_POST['email'];
   $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
   try {
       $sql = "INSERT INTO Users (UserName, password)
               VALUES (:username, :password)";
       $stmt = $conn->prepare($sql);
       $stmt->execute([
           ':username' => $username,
           ':password' => $password
       ]);
       $userID = $conn->lastInsertId();
       $sql = "INSERT INTO User_Email (UserID, Email)
               VALUES (:userID, :email)";
       $stmt = $conn->prepare($sql);
       $stmt->execute([
           ':userID' => $userID,
           ':email' => $email
       ]);
       header("Location: login.php");
       exit();
   } catch (PDOException $e) {
       $message = "Username or Email already exists.";
   }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Smart Pantry</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
<h1>Smart Pantry</h1>
<h2>Create Account</h2>
<p>Join Smart Pantry today!</p>
<form method="POST">
<label>Username</label>
<input type="text" name="username" required>
<label>Email</label>
<input type="email" name="email" required>
<label>Password</label>
<input type="password" name="password" required>
<button type="submit" name="register">
           Register
</button>
</form>
<p><?php echo htmlspecialchars($message); ?></p>
<p>
       Already have an account?
<a href="login.php">Login</a>
</p>
</div>
</body>
</html>