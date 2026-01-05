<?php
session_start();

include "includes/auth.php";
include "./includes/db.php";


if (isset($_POST['login'])) {
  if ($_POST['email'] == "admin@sabex.com" && $_POST['password'] == "admin123") {
    $_SESSION['admin'] = true;
    header("Location: dashboard.php");
  }
}
?>

<form method="POST">
  <input type="email" name="email" required>
  <input type="password" name="password" required>
  <button name="login">Login</button>
</form>