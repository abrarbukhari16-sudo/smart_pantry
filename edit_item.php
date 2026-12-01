<?php
session_start();
include 'db.php';
if (!isset($_SESSION['UserID'])) {
   header("Location: login.php");
   exit();
}
$userID = (int)$_SESSION['UserID'];
$itemID = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM item WHERE ItemID = :id AND UserID = :uid");
$stmt->execute([':id' => $itemID, ':uid' => $userID]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$item) {
   header("Location: items.php");
   exit();
}
$catStmt = $conn->prepare("SELECT categoryID, categoryName FROM category ORDER BY categoryName ASC");
$catStmt->execute();
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
$message = "";
if (isset($_POST['update'])) {
   $itemName   = trim($_POST['ItemName'] ?? '');
   $quantity   = trim($_POST['Quantity'] ?? '');
   $expiryDate = $_POST['ExpiryDate'] ?? '';
   $categoryID = (int)($_POST['categoryID'] ?? 0);
   if ($itemName === '' || $quantity === '' || $expiryDate === '' || $categoryID <= 0) {
       $message = "Please fill in all fields.";
   } else {
       $sql = "UPDATE item
               SET ItemName = :name,
                   Quantity = :quantity,
                   ExpiryDate = :expiry,
                   categoryID = :categoryID
               WHERE ItemID = :id AND UserID = :uid";
       $upd = $conn->prepare($sql);
       $upd->execute([
           ':name'       => $itemName,
           ':quantity'   => $quantity,
           ':expiry'     => $expiryDate,
           ':categoryID' => $categoryID,
           ':id'         => $itemID,
           ':uid'        => $userID
       ]);
       header("Location: items.php");
       exit();
   }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Item - Smart Pantry</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
<h1>Smart Pantry</h1>
<h2>Edit Item</h2>
<?php if ($message !== ''): ?>
<p style="color: #b02a37;"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>
<form method="POST">
<label>Item Name</label>
<input type="text" name="ItemName" value="<?php echo htmlspecialchars($item['ItemName']); ?>" required>
<label>Quantity</label>
<input type="text" name="Quantity" value="<?php echo htmlspecialchars($item['Quantity']); ?>" required>
<label>Expiry Date</label>
<input type="date" name="ExpiryDate" value="<?php echo htmlspecialchars($item['ExpiryDate']); ?>" required>
<label>Category</label>
<select name="categoryID" required>
<?php foreach ($categories as $category): ?>
<option value="<?php echo (int)$category['categoryID']; ?>"
<?php echo ((int)$category['categoryID'] === (int)$item['categoryID']) ? 'selected' : ''; ?>>
<?php echo htmlspecialchars($category['categoryName']); ?>
</option>
<?php endforeach; ?>
</select>
<button type="submit" name="update">Save Changes</button>
</form>
<br>
<a href="items.php">Back to My Pantry</a>
</div>
</body>
</html>