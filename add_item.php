<?php
session_start();
include 'db.php';
if (!isset($_SESSION['UserID'])) {
   header("Location: login.php");
   exit();
}
$message = "";
// جلب التصنيفات من قاعدة البيانات
$categories = [];
try {
   $stmt = $conn->prepare("SELECT categoryID, categoryName FROM category ORDER BY categoryName ASC");
   $stmt->execute();
   $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
   $message = "Error loading categories.";
}
// إضافة غرض جديد
if (isset($_POST['add'])) {
   $itemName   = trim($_POST['ItemName'] ?? '');
   $quantity   = trim($_POST['Quantity'] ?? '');
   $expiryDate = $_POST['ExpiryDate'] ?? '';
   $categoryID = (int)($_POST['categoryID'] ?? 0);
   $userID     = (int)$_SESSION['UserID'];
   if ($itemName === '' || $quantity === '' || $expiryDate === '' || $categoryID <= 0) {
       $message = "Please fill in all fields.";
   } else {
       try {
           $sql = "INSERT INTO item (ItemName, Quantity, ExpiryDate, UserID, categoryID)
                   VALUES (:name, :quantity, :expiry, :userID, :categoryID)";
           $stmt = $conn->prepare($sql);
           $stmt->execute([
               ':name'       => $itemName,
               ':quantity'   => $quantity,
               ':expiry'     => $expiryDate,
               ':userID'     => $userID,
               ':categoryID' => $categoryID
           ]);
           header("Location: items.php");
           exit();
       } catch (PDOException $e) {
           $message = "Failed to add item.";
       }
   }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Item - Smart Pantry</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
<h1>Smart Pantry</h1>
<h2>Add New Item</h2>
<p>Add food items to your pantry.</p>
<?php if ($message !== ''): ?>
<p style="color: #b02a37;"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>
<form method="POST">
<label>Item Name</label>
<input type="text" name="ItemName" required>
<label>Quantity</label>
<input type="text" name="Quantity" placeholder="e.g. 2 pcs or 1 L" required>
<label>Expiry Date</label>
<input type="date" name="ExpiryDate" required>
<label>Category</label>
<select name="categoryID" required>
<option value="">Select Category</option>
<?php foreach ($categories as $category): ?>
<option value="<?php echo (int)$category['categoryID']; ?>">
<?php echo htmlspecialchars($category['categoryName']); ?>
</option>
<?php endforeach; ?>
</select>
<button type="submit" name="add">Add Item</button>
</form>
<br>
<a href="items.php">Back to My Pantry</a>
</div>
</body>
</html>