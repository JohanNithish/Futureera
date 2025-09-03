<?php
session_start();
setcookie('UUSER_ID',$_SESSION['USER_ID'],60);
setcookie('UUserName',$_SESSION['UserName'],60);
setcookie('Uuser_type',$_SESSION['user_type'],60);
setcookie('Uemp_name',$_SESSION['emp_name'],60);
// unset($_COOKIE['USER_ID']);
unset($_SESSION['USER_ID']);
unset($_SESSION['UserName']);
unset($_SESSION['user_type']);
unset($_SESSION['emp_name']);
header('Location:index.php');
?>