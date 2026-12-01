<?php
session_start();
include 'db.php';
if (!isset($_SESSION['UserID'])) {
   header("Location: login.php");
   exit();
}
$itemID = $_GET['id'] ?? 0;
$userID = $_SESSION['UserID'];
$stmt = $conn->prepare("DELETE FROM item WHERE ItemID = :id AND UserID = :uid");
$stmt->execute([':id' => $itemID, ':uid' => $userID]);
header("Location: items.php");
exit();
?>