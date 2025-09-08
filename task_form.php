<?php
session_start(); if(!isset($_SESSION['user'])){ header('Location:index.php'); exit; }
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Add Task</title>
<link rel="stylesheet" href="assets/style.css"></head>
<body><div class="container">
<h1>Add Task</h1>
<form action="save_task.php" method="post" autocomplete="off">
  <label>Task Title</label>
  <!-- BUG 3 (Easy): Wrong field name 'tsk' instead of 'title' expected by backend -->
  <input class="input" type="text" name="title" placeholder="e.g., Fix login bug">
  <label>Due Date</label><input class="input" type="date" name="due_date" required>
  <label>Status</label>
  <select class="input" name="status">
    <option>Pending</option><option>In Progress</option><option>Completed</option>
  </select>
  <div style="margin-top:10px"><button class="btn" type="submit">Save</button></div>
</form>
</div></body></html>
