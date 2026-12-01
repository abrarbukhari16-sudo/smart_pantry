<?php
session_start();
include 'db.php';
if (!isset($_SESSION['UserID'])) {
   header("Location: login.php");
   exit();
}
$message = "";
$error = "";
if (isset($_POST['add_cat'])) {
   $catName = trim($_POST['categoryName'] ?? '');
   if ($catName !== '') {
       try {
           $stmt = $conn->prepare("INSERT INTO category (categoryName) VALUES (:name)");
           $stmt->execute([':name' => $catName]);
           $message = "Category added!";
       } catch (PDOException $e) {
           $error = "Could not add category.";
       }
   }
}
$categories = [];
try {
   $stmt = $conn->prepare("SELECT * FROM category");
   $stmt->execute();
   $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
   $error = "Error loading categories.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Categories - Smart Pantry</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
<h1>Categories</h1>
<?php if ($message !== ''): ?>
<p style="color: #527A60;"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>
<?php if ($error !== ''): ?>
<p style="color: #b02a37;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<form method="POST">
<label>New Category Name</label>
<input type="text" name="categoryName" required>
<button type="submit" name="add_cat">Add Category</button>
</form>
<ul style="text-align: left; margin-top: 20px;">
<?php foreach ($categories as $cat): ?>
<?php
           $displayName = $cat['categoryName'] ?? $cat['CategoryName'] ?? $cat['name'] ?? '';
           if ($displayName === '' && !empty($cat)) {
               $values = array_values($cat);
               $displayName = $values[1] ?? $values[0] ?? '';
           }
           ?>
<li><?php echo htmlspecialchars((string)$displayName); ?></li>
<?php endforeach; ?>
</ul>
<br>
<a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>