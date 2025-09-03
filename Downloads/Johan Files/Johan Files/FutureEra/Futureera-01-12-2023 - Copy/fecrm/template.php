<?
ob_start();
ob_clean();
session_start();
extract($_REQUEST);

$_SESSION['USER_ID'] = $_COOKIE['UUSER_ID'];
$_SESSION['UserName'] = $_COOKIE['UUserName'];
$_SESSION['user_type'] = $_COOKIE['Uuser_type'];
$_SESSION['emp_name'] = $_COOKIE['Uemp_name'];

if($_SESSION['USER_ID']=='' ) header('Location:index.php');

$Pagename=basename($_SERVER['PHP_SELF']);
// if($_SESSION['user_type']=='1' ){
// if($Pagename !='list-orders.php') { 
// header('Location:index.php');
// }
// }

include 'dilg/cnt/join.php';
// include 'global-values.php';
// include 'global-functions.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Future Era Admin Panel</title>
      <!-- Favicon and touch icons -->
      <link rel="shortcut icon" href="assets/dist/img/Our/logo.png" type="image/x-icon">
     
    <?php include "top-includes.php"; ?>
   </head>
   <body class="hold-transition sidebar-mini">
    
      <div id="preloader">
         <div id="status"></div>
      </div>
      
      <div class="wrapper">

          <?php include "header.php"; ?>
      
         <aside class="main-sidebar">
           
             <?php include "side-bar.php"; ?>
            
         </aside>
      
         <div class="content-wrapper">
           <?php main(); ?>
         </div>
      
         <?php include "footer.php"; ?>

      </div>
     
     <?php include "bottom-includes.php"; ?>
   </body>

</html>