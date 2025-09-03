<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
// if($_SESSION['user_type']=='1' ) header('Location:list-admission.php');

$ID=$_GET['id'];


$total_pend="select * from service_sales where service_status = 0";
$ser_pend=mysqli_query($conn,$total_pend);
$total_service_pending = mysqli_num_rows($ser_pend);


$total_in="select * from service_sales where service_status = 1";
$ser_proces=mysqli_query($conn,$total_in);
$total_service_process = mysqli_num_rows($ser_proces);


$total_complete="select * from service_sales where service_status = 2";
$ser_complete=mysqli_query($conn,$total_complete);
$total_service_complete = mysqli_num_rows($ser_complete);


$total_can="select * from service_sales where service_status = 3";
$ser_cancel=mysqli_query($conn,$total_can);
$total_service_cancel = mysqli_num_rows($ser_cancel);


$total_get_admission="select * from service_sales";
$get_admission=mysqli_query($conn,$total_get_admission);
$total_service=mysqli_num_rows($get_admission);

$tot_quo="select * from orders ";
$to_quo=mysqli_query($conn,$tot_quo);
$total_quotation = mysqli_num_rows($to_quo);

$pend="select * from orders where quotation_status=0 ";
$get_pend=mysqli_query($conn,$pend);
$total_pending= mysqli_num_rows($get_pend);


$tot_onpro="select * from orders where quotation_status=1 ";
$get_onpro=mysqli_query($conn,$tot_onpro);
$total_onprocess = mysqli_num_rows($get_onpro);

$tot_unpaid="select * from orders where quotation_status=2 ";
$get_unpaid=mysqli_query($conn,$tot_unpaid);
$total_unpaid = mysqli_num_rows($get_unpaid);

$tot_paid="select * from orders where quotation_status=3 ";
$get_paid=mysqli_query($conn,$tot_paid);
$total_paid = mysqli_num_rows($get_paid);

$tot_cancel="select * from orders where quotation_status=4 ";
$get_cancel=mysqli_query($conn,$tot_cancel);
$total_cancelled = mysqli_num_rows($get_cancel);



?>

            <section class="content-header">
               <div class="header-icon">
                  <i class="fa fa-dashboard"></i>
               </div>
               <div class="header-title">
                  <h1>Future Era Admin Dashboard </h1>
                  <small>Very detailed & featured admin.</small>
               </div>
            </section>
            <!-- Main content -->
<br>
<? if($_SESSION['user_type'] =='0' || $_SESSION['user_type'] =='6' ) { ?> 
            <center></center><h3  class="list-title">Quotation Reports</h3>
<br>

            <section class="content">
               <div class="row">
                  
                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                     <a href="quotation-report.php?Quotation=0">

                     <div id="cardbox5">
                        <div class="statistic-box">
                           <i class="glyphicon glyphicon-shopping-cart fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_pending?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Pending Quotation</h4>
                        </div>
                     </div></a>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                     <a href="quotation-report.php?Quotation=1">
                     <div id="cardbox6">
                        <div class="statistic-box">
                           <i class="fa fa-gear fa-3x"></i>
                           <div class="counter-number pull-right">
                               </i><span class="count-number"><?php echo $total_onprocess?></span> 

                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4>  On Process</h4>
                        </div>
                     </div></a>
                  </div>

                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                     <a href="quotation-report.php?Quotation=2">
                     <div id="cardbox5">
                        <div class="statistic-box">
                           <i class="fa fa-envelope-o fa-3x"></i>
                           <div class="counter-number pull-right">
                               </i><span class="count-number"><?php echo $total_unpaid?></span> 

                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Unpaid</h4>
                        </div>
                     </div></a>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                     <a href="quotation-report.php?Quotation=3">
                     <div id="cardbox7">
                        <div class="statistic-box">
                           <i class="fa fa-thumbs-up fa-3x"></i>
                           <div class="counter-number pull-right">
                               </i><span class="count-number"><?php echo $total_paid?></span> 

                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Paid</h4>
                        </div>
                     </div></a>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                       <a href="quotation-report.php?Quotation=4">
                     <div id="cardbox8">
                        <div class="statistic-box">
                           <i class="hvr-buzz-out fa fa-check-square-o fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_cancelled?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4>Cancelled  </h4>
                        </div>
                     </div></a>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                     <a href="quotation-report.php">
                     <div id="cardbox9">
                        <div class="statistic-box">
                           <i class="glyphicon glyphicon-shopping-cart fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_quotation?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Total Quotation</h4>
                        </div>
                     </div></a>
                  </div>
                  

               </div>
               </section>
          

            <center></center><h3  class="list-title">Service Reports</h3>
<br>



            <section class="content">
             
               <div class="row">
<div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                  
                   <a href="service-report.php?Service=0">
                     <div id="cardbox5">

                        <div class="statistic-box">
                           <i class="glyphicon glyphicon fa fa-check-square-o fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_service_pending?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Pending Service</h4>
                        </div>
                     </div></a>
                  </div>

  

                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                  
                     <a href="service-report.php?Service=1">
                     <div id="cardbox6">

                        <div class="statistic-box">
                           <i class="glyphicon glyphicon fa fa-check-square-o fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_service_process?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> On Service</h4>
                        </div>
                     </div></a>
                  </div>



                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                  
                     <a href="service-report.php?Service=2">
                     <div id="cardbox7">

                        <div class="statistic-box">
                           <i class="glyphicon glyphicon fa fa-check-square-o fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_service_complete?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Completed</h4>
                        </div>
                     </div></a>
                  </div>


                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                  
                      <a href="service-report.php?Service=3">
                     <div id="cardbox8">

                        <div class="statistic-box">
                           <i class="glyphicon glyphicon fa fa-check-square-o fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_service_cancel?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Cancelled</h4>
                        </div>
                     </div></a>
                  </div>

                 <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                    <a href="service-report.php">
                     <div id="cardbox9">
                        <div class="statistic-box">
                           <i class="glyphicon glyphicon-shopping-cart fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_service?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Total Services</h4>
                        </div>
                     </div></a>
                  </div>
               </div></section>

<? } ?>


<? if($_SESSION['user_type'] =='5' ) { ?>

            <center></center><h3  class="list-title">Service Reports</h3>
<br>



            <section class="content">
             
               <div class="row">
<div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                  
                   <a href="service-report.php?Service=0">
                     <div id="cardbox5">

                        <div class="statistic-box">
                           <i class="glyphicon glyphicon fa fa-check-square-o fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_service_pending?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Pending Service</h4>
                        </div>
                     </div></a>
                  </div>

  

                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                  
                     <a href="service-report.php?Service=1">
                     <div id="cardbox6">

                        <div class="statistic-box">
                           <i class="glyphicon glyphicon fa fa-check-square-o fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_service_process?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> On Service</h4>
                        </div>
                     </div></a>
                  </div>



                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                  
                     <a href="service-report.php?Service=2">
                     <div id="cardbox7">

                        <div class="statistic-box">
                           <i class="glyphicon glyphicon fa fa-check-square-o fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_service_complete?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Completed</h4>
                        </div>
                     </div></a>
                  </div>


                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                  
                      <a href="service-report.php?Service=3">
                     <div id="cardbox8">

                        <div class="statistic-box">
                           <i class="glyphicon glyphicon fa fa-check-square-o fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_service_cancel?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Cancelled</h4>
                        </div>
                     </div></a>
                  </div>

                 <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                    <a href="service-report.php?">
                     <div id="cardbox9">
                        <div class="statistic-box">
                           <i class="glyphicon glyphicon-shopping-cart fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_service?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Total Services</h4>
                        </div>
                     </div></a>
                  </div>
               </div></section>
                   
                   <? } ?>
                   <? if($_SESSION['user_type'] =='4' ) { ?>

                <center></center><h3  class="list-title">Quotation Reports</h3>
<br>

            <section class="content">
               <div class="row">
                  
                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                     <a href="quotation-report.php?Quotation=0">

                     <div id="cardbox5">
                        <div class="statistic-box">
                           <i class="glyphicon glyphicon-shopping-cart fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_pending?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Pending Quotation</h4>
                        </div>
                     </div></a>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                     <a href="quotation-report.php?Quotation=1">
                     <div id="cardbox6">
                        <div class="statistic-box">
                           <i class="fa fa-gear fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_onprocess?></span> 

                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4>  On Process</h4>
                        </div>
                     </div></a>
                  </div>

                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                     <a href="quotation-report.php?Quotation=2">
                     <div id="cardbox5">
                        <div class="statistic-box">
                           <i class="fa fa-envelope-o fa-3x"></i>
                           <div class="counter-number pull-right">
                               <span class="count-number"><?php echo $total_unpaid?></span> 

                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Unpaid</h4>
                        </div>
                     </div></a>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                     <a href="quotation-report.php?Quotation=3">
                     <div id="cardbox7">
                        <div class="statistic-box">
                           <i class="fa fa-thumbs-up fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_paid?></span> 

                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Paid</h4>
                        </div>
                     </div></a>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                       <a href="quotation-report.php?Quotation=4">
                     <div id="cardbox8">
                        <div class="statistic-box">
                           <i class="hvr-buzz-out fa fa-check-square-o fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_cancelled?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4>Cancelled  </h4>
                        </div>
                     </div></a>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-md-3 col-lg-4">
                     <a href="quotation-report.php?">
                     <div id="cardbox9">
                        <div class="statistic-box">
                           <i class="glyphicon glyphicon-shopping-cart fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"><?php echo $total_quotation?></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h4> Total Quotation</h4>
                        </div>
                     </div></a>
                  </div>
                  

               </div>
               </section>
          

                     <? } ?>


   <?php
   
}

include 'template.php';

?>
