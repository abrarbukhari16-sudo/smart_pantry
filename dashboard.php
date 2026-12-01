<?php
session_start();
if (!isset($_SESSION['UserID'])) {
   header("Location: login.php");
   exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - Smart Pantry</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
<h1>Smart Pantry</h1>
<h2>Welcome, <?php echo htmlspecialchars($_SESSION['UserName']); ?>!</h2>
<p>Manage your pantry and organize your food items.</p>
<a href="items.php">
<button>My Pantry</button>
</a>
<a href="categories.php">
<button>Categories</button>
</a>
<a href="recipes.php">
<button>Recipes</button>
</a>
<a href="logout.php">
<button>Logout</button>
</a>
</div>
</body>
</html>