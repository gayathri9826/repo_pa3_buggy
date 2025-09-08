<?php
session_start();
// BUG 1: No password check at all — immediately logs in whoever posts the form.
if(isset($_POST['username'],$_POST['password'])){
 $u=$_POST['username']; $p=$_POST['password'];
 if($p=='2611'){ 
  $_SESSION['user']=$u; header('Location:dashboard.php'); exit;
 } else { header('Location: index.php'); exit; }
}
?>