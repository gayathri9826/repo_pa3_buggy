<?php
session_start(); if(!isset($_SESSION['user'])){ header('Location:index.php'); exit; }
require __DIR__.'/db.php';
$res = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Tasks</title>
<link rel="stylesheet" href="assets/style.css"></head>
<body><div class="container">
<h1>Tasks</h1>
<div class="nav"><a class="btn" href="dashboard.php">Back</a> <a class="btn" href="task_form.php">Add Task</a></div>
<table>
<thead><tr><th>#</th><th>Title</th><th>Due</th><th>Status</th></tr></thead>
<tbody>
<?php $i=1; while($r=$res->fetch_assoc()): ?>
<tr><td><?php echo $i++; ?></td><td><?php echo e($r['title']); ?></td><td><?php echo e($r['due_date']); ?></td><td><?php echo e($r['status']); ?></td></tr>
<?php endwhile; ?>
</tbody></table>
</div></body></html>
