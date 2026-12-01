<?php
session_start();
include 'db.php';
if (!isset($_SESSION['UserID'])) {
   header("Location: login.php");
   exit();
}
$userID = (int)$_SESSION['UserID'];
// جلب أغراض المستخدم الحالي (أرقامها وأسماؤها)
$itemStmt = $conn->prepare("SELECT ItemID, LOWER(TRIM(ItemName)) AS clean_name FROM item WHERE UserID = :uid");
$itemStmt->execute([':uid' => $userID]);
$userRows = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
$userItemIds = [];
$userItemNames = [];
foreach ($userRows as $uRow) {
   $userItemIds[] = (int)$uRow['ItemID'];
   if (!empty($uRow['clean_name'])) {
       $userItemNames[] = $uRow['clean_name'];
   }
}
// جلب الوصفات مع مكوناتها من Recipe_ingredient و item
$sql = "SELECT r.RecipeID, r.RecipeName, r.instruction,
              ri.ItemID AS ReqItemID, ri.RequiredAmount, i.ItemName AS ReqItemName
       FROM Recipe r
       LEFT JOIN Recipe_ingredient ri ON r.RecipeID = ri.RecipeID
       LEFT JOIN item i ON ri.ItemID = i.ItemID
       ORDER BY r.RecipeID ASC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$recipesMap = [];
foreach ($rows as $row) {
   $rId = (int)$row['RecipeID'];
   if (!isset($recipesMap[$rId])) {
       $recipesMap[$rId] = [
           'RecipeID'       => $rId,
           'RecipeName'     => $row['RecipeName'],
           'instruction'    => $row['instruction'],
           'all_ingredients'=> [],
           'matched_items'  => [],
       ];
   }
   if (!empty($row['ReqItemName'])) {
       $amountText = !empty($row['RequiredAmount']) ? " (" . $row['RequiredAmount'] . ")" : "";
       $recipesMap[$rId]['all_ingredients'][] = $row['ReqItemName'] . $amountText;
       $reqId = (int)$row['ReqItemID'];
       $cleanReqName = strtolower(trim($row['ReqItemName']));
       $matched = in_array($reqId, $userItemIds, true);
       if (!$matched) {
           foreach ($userItemNames as $uName) {
               if ($uName !== '' && (str_contains($uName, $cleanReqName) || str_contains($cleanReqName, $uName))) {
                   $matched = true;
                   break;
               }
           }
       }
       if ($matched && !in_array($row['ReqItemName'], $recipesMap[$rId]['matched_items'], true)) {
           $recipesMap[$rId]['matched_items'][] = $row['ReqItemName'];
       }
   }
}
// تصفية الوصفات لعرض المتطابقة فقط
$matchedRecipes = array_filter($recipesMap, function ($rec) {
   return !empty($rec['matched_items']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Recipes - Smart Pantry</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container" style="width: 750px; max-width: 95%;">
<h1>Suggested Recipes</h1>
<p>Showing only recipes matching items in your pantry:</p>
<?php if (empty($userRows)): ?>
<p style="color: #b02a37;">Your pantry is empty. Add items first to get recipe suggestions!</p>
<?php elseif (empty($matchedRecipes)): ?>
<p style="color: #b02a37;">No recipes match your current pantry items yet.</p>
<?php else: ?>
<?php foreach ($matchedRecipes as $recipe): ?>
<div style="border: 1px solid #ddd; border-radius: 10px; padding: 15px; margin-bottom: 15px; text-align: left;">
<h2 style="margin: 0 0 8px;"><?php echo htmlspecialchars($recipe['RecipeName']); ?></h2>
<p style="margin: 4px 0;">
<strong>Recipe Ingredients:</strong>
<?php echo htmlspecialchars(!empty($recipe['all_ingredients']) ? implode(', ', $recipe['all_ingredients']) : 'Not specified'); ?>
</p>
<p style="margin: 4px 0; color: #527A60;">
<strong>Available in your pantry:</strong>
<?php echo htmlspecialchars(implode(', ', $recipe['matched_items'])); ?>
</p>
<p style="margin: 8px 0 0;"><strong>Instructions:</strong> <?php echo htmlspecialchars($recipe['instruction']); ?></p>
</div>
<?php endforeach; ?>
<?php endif; ?>
<!-- تكامل خدمة Django -->
<div style="border: 1px dashed #527A60; border-radius: 10px; padding: 12px; margin-top: 15px; text-align: left;">
<strong>Django Pantry Check:</strong>
<div id="django-status">Checking Django service...</div>
</div>
<br>
<a href="dashboard.php">Back to Dashboard</a>
</div>
<script>
fetch("http://127.0.0.1:8000/api/suggest-recipes/?user_id=<?php echo $userID; ?>")
   .then(res => res.json())
   .then(data => {
       const box = document.getElementById("django-status");
       const count = data.suggestions ? data.suggestions.length : 0;
       box.textContent = "Connected to Django API (" + count + " recipe suggestion(s) returned).";
   })
   .catch(() => {
       document.getElementById("django-status").textContent = "Django server is not running on port 8000.";
   });
</script>
</body>
</html>