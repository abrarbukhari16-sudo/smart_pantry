<?php
session_start();
include 'db.php';
if (!isset($_SESSION['UserID'])) {
   header("Location: login.php");
   exit();
}
$userID = (int)$_SESSION['UserID'];
$search = trim($_GET['search'] ?? '');
if ($search !== '') {
   $sql = "SELECT i.*, c.categoryName
           FROM item i
           LEFT JOIN category c ON i.categoryID = c.categoryID
           WHERE i.UserID = :uid AND i.ItemName LIKE :search
           ORDER BY i.ExpiryDate ASC";
   $stmt = $conn->prepare($sql);
   $stmt->execute([':uid' => $userID, ':search' => "%$search%"]);
} else {
   $sql = "SELECT i.*, c.categoryName
           FROM item i
           LEFT JOIN category c ON i.categoryID = c.categoryID
           WHERE i.UserID = :uid
           ORDER BY i.ExpiryDate ASC";
   $stmt = $conn->prepare($sql);
   $stmt->execute([':uid' => $userID]);
}
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Pantry - Smart Pantry</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container" style="width: 750px; max-width: 95%;">
<h1>My Pantry</h1>
<a href="add_item.php"><button>+ Add New Item</button></a>
<a href="dashboard.php"><button style="background-color: #6c757d;">Dashboard</button></a>
<form method="GET" style="margin-top: 15px;">
<input type="text" name="search" placeholder="Search item name..." value="<?php echo htmlspecialchars($search); ?>">
<button type="submit">Search</button>
</form>
<table border="1" cellpadding="10" cellspacing="0" width="100%" style="margin-top: 20px; border-collapse: collapse;">
<thead>
<tr>
<th>Item</th>
<th>Category</th>
<th>Qty</th>
<th>Expiry</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if (count($items) === 0): ?>
<tr><td colspan="5">No items found.</td></tr>
<?php else: ?>
<?php foreach ($items as $row): ?>
<tr>
<td><?php echo htmlspecialchars($row['ItemName']); ?></td>
<td><?php echo htmlspecialchars($row['categoryName'] ?? '-'); ?></td>
<td><?php echo htmlspecialchars($row['Quantity']); ?></td>
<td><?php echo htmlspecialchars($row['ExpiryDate']); ?></td>
<td>
<a href="edit_item.php?id=<?php echo $row['ItemID']; ?>">Edit</a> |
<a href="delete_item.php?id=<?php echo $row['ItemID']; ?>" onclick="return confirm('Delete this item?');">Delete</a>
</td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
</div>
</body>
</html>