<?php
session_start(); if(!isset($_SESSION['user'])){ header('Location:index.php'); exit; }
require __DIR__.'/db.php';
// BUG 2 (Typo): Use $usr instead of $user to break greeting
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Dashboard</title>
<link rel="stylesheet" href="assets/style.css"></head>
<body><div class="container">
<h1>Welcome</h1> <!-- typo: $usr undefined -->
<div class="small">
<div class="nav">
  <a class="btn" href="task_form.php">Add Task</a>
  <a class="btn" href="tasks.php">View Tasks</a>
  <a class="btn" href="maintenance.html">Maintenance Page</a>
  <a class="btn" href="logout.php">Logout</a>
</div>
</div></body></html>
