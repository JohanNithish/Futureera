<?php

ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';

// $msg='';

if(isset($_SESSION['USER_ID']) || isset($_COOKIE['UUSER_ID'])){
    header('location:usertype-page.php');
    die();
}

if(isset($_POST['Login']))
{
    $UserName=$_POST['username'];
   $password=$_POST['password'];

   $encrypted_password = encrypt_decrypt('encrypt', $password );


  $login_select=mysqli_query($conn,"select * from  user where UserName = '$UserName' and Password = '$encrypted_password' ");

if(mysqli_num_rows($login_select)>>0){ 

$row=mysqli_fetch_array($login_select);
  
// echo $row['UserName'];
      


 // echo$row['emp_name'];

setcookie('UUSER_ID',$row['Id'],time()+60*60*24*30);
setcookie('UUserName',$row['UserName'],time()+60*60*24*30);
setcookie('Uuser_type',$row['user_type'],time()+60*60*24*30);
setcookie('Uemp_name',$row['emp_name'],time()+60*60*24*30);
$_SESSION['USER_ID'] =$row['Id'];
$_SESSION['UserName'] =$row['UserName'];
$_SESSION['user_type'] =$row['user_type'];
$_SESSION['emp_name'] =$row['emp_name'];

header('Location:usertype-page.php');

// if($_SESSION['user_type'] == 0  ){   header('Location:home.php'); }
// if($_SESSION['user_type'] == 1  ){   header('Location:list-quotation.php'); }
// if($_SESSION['user_type'] == 2  ){   header('Location:list-sales.php'); }
// if($_SESSION['user_type'] == 3  ){   header('Location:list-quotation.php'); }
// if($_SESSION['user_type'] == 4  ){   header('Location:home.php'); }

// if($_SESSION['user_type'] == 5  ){   header('Location:home.php'); }
// if($_SESSION['user_type'] == 6  ){   header('Location:home.php'); }


      
       
    }
    else
    {
        $msg = "Incorrect Username or Password";
    }
}

 ?>

<!DOCTYPE html>
<html lang="en">
   
<head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
      
        <title>Future Era Login</title>

        <!-- Favicon and touch icons -->
        <link rel="shortcut icon" href="assets/dist/img/Our/favs.png" type="image/x-icon">
        <!-- Bootstrap -->
        <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <!-- Bootstrap rtl -->
        <!--<link href="assets/bootstrap-rtl/bootstrap-rtl.min.css" rel="stylesheet" type="text/css"/>-->
        <!-- Pe-icon-7-stroke -->
        <link href="assets/pe-icon-7-stroke/css/pe-icon-7-stroke.css" rel="stylesheet" type="text/css"/>
        <!-- style css -->
        <link href="assets/dist/css/stylecrm.css" rel="stylesheet" type="text/css"/>
        <!-- Theme style rtl -->
        <!--<link href="assets/dist/css/stylecrm-rtl.css" rel="stylesheet" type="text/css"/>-->
    </head>
    <body class="login-body">
        <!-- Content Wrapper -->
        <div class="login-wrapper">
           <!--  <div class="back-link">
                <a href="index-2.html" class="btn btn-add">Back to Dashboard</a>
            </div> -->
            <div class="container-center">
            <div class="login-area">
                <div class="panel panel-bd panel-custom">
                    <div class="panel-heading">
                        <div class="view-header">
                            <div class="header-icon">
                                <i class="pe-7s-unlock"></i>
                            </div>
                            <div class="header-title">
                                <h3>Login</h3>
                                <small><strong>Future Era</strong></small>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body">
                        <form action="#" class="validation-engine" method="post">
                            <?php    if($msg !=''){ ?>
                            <div class="alert alert-danger alert-dismissible" role="alert">
                            
                                <strong> <?php echo $msg; ?></strong>

                        
                            </div><?php    } ?>
                            <div class="form-group">
                                <label class="control-label" for="username">Username</label>
                                <input type="text" placeholder="username" title="Please enter you username" name="username" id="username" class="form-control validate[required]">                               
                            </div>
                            <div class="form-group">
                                <label class="control-label" for="password">Password</label>
                                <input type="password" title="Please enter your password" placeholder="******" name="password" id="password" class="form-control validate[required,minSize[6],maxSize[20]">
                               
                            </div>
                            <div>

                            <!--   <input type="submit" name="Sujith"> -->
                                <button type="submit" class="btn btn-add login-button" name="Login">Login</button>
                             <!--    <a class="btn btn-warning" href="register.html">Register</a> -->
                            </div>
                        </form>
                        </div>
                        </div>
                </div>
            </div>
        </div>
        <!-- /.content-wrapper -->
        <!-- jQuery -->
        <script src="assets/plugins/jQuery/jquery-1.12.4.min.js" type="text/javascript"></script>
        <!-- bootstrap js -->
        <script src="assets/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>


      <link rel="stylesheet" href="assets/bootstrap/js/jquery-validation/validation-engine.css" />
<script src="assets/bootstrap/js/jquery-validation/jquery.validationEngine-en.js" type="text/javascript" charset="utf-8"></script> 
<script src="assets/bootstrap/js/jquery-validation/jquery.validationEngine.js" type="text/javascript" charset="utf-8"></script> 

<script>
$(document).ready(function(){
   $(".validation-engine").validationEngine();
  });
</script>  




    </body>


</html>

