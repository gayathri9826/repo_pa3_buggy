<?php
session_start(); if(!isset($_SESSION['user'])){ header('Location:index.php'); exit; }
require __DIR__.'/db.php';

$title = trim($_POST['title'] ?? ''); // expects 'title' but form uses 'tsk'
$due = $_POST['due_date'] ?? null;
$status = $_POST['status'] ?? 'Pending';

if (!$due || !$status) { header('Location: task_form.php?err=1'); exit; }

$stmt = $conn->prepare("INSERT INTO tasks (title, due_date, status) VALUES (?,?,?)");
$stmt->bind_param('sss', $title, $due, $status);
$stmt->execute();
$stmt->close();

header('Location: tasks.php?saved=1'); exit;
