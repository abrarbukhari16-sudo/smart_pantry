<?php
$host = "127.0.0.1";
$port = "3316";
$dbname = "smart_pantry";
$username = "root";
$password = '';
try {
   $conn = new PDO(
       "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
       $username,
       $password
   );
   $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  
} catch (PDOException $e) {
   die("Connection failed: " . $e->getMessage());
}
?>