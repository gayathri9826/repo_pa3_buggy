<?php
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
$DB_NAME = getenv('DB_NAME') ?: 'pa3_repo';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS);
if ($conn->connect_error) { die('Connection failed: '.$conn->connect_error); }

$conn->query("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($DB_NAME);

$conn->query("CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  due_date DATE NOT NULL,
  status ENUM('Pending','In Progress','Completed') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$cnt = $conn->query("SELECT COUNT(*) c FROM tasks"); $n = $cnt ? intval($cnt->fetch_assoc()['c']) : 0;
if ($n === 0) {
  $today = date('Y-m-d');
  $tomorrow = date('Y-m-d', strtotime('+1 day'));
  $stmt = $conn->prepare("INSERT INTO tasks (title, due_date, status) VALUES (?,?,?)");
  $samples = [
    ['Prepare materials', $today, 'In Progress'],
    ['Clean workspace', $tomorrow, 'Pending']
  ];
  foreach ($samples as $s) { $stmt->bind_param('sss', $s[0], $s[1], $s[2]); $stmt->execute(); }
  $stmt->close();
}

function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>