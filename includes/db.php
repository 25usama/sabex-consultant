<?php
$host = "localhost";
$dbname = "sabexblogs";
$user = "root";
$pass = "";

try {
  $db = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8",
    $user,
    $pass,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
  );
} catch (PDOException $e) {
  die("Database Connection Failed");
}
