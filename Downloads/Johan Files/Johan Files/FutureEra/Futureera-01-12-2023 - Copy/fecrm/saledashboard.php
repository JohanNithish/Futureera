<?php

function main() {

   if($_SESSION['user_type']=='1' ) header('Location:list-orders.php');

?>

            <section class="content-header">
               <div class="header-icon">
                  <i class="fa fa-dashboard"></i>
               </div>
               <div class="header-title">
                  <h1>Tender CoCo Admin Dashboard </h1>
                  <small>Very detailed & featured admin.</small>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3">
                     <div id="cardbox1">
                        <div class="statistic-box">
                           <i class="glyphicon glyphicon-shopping-cart fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h3> Enquiry</h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3">
                     <div id="cardbox2">
                        <div class="statistic-box">
                           <i class="fa fa-money fa-3x"></i>
                           <div class="counter-number pull-right">
                               </i><span class="count-number"></span> 

                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h3> Processing</h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3">
                     <div id="cardbox3">
                        <div class="statistic-box">
                           <i class="hvr-buzz-out fa fa-truck fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h3>  Completed</h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3">
                     <div id="cardbox4">
                        <div class="statistic-box">
                           <i class="hvr-buzz-out fa fa-warning fa-3x"></i>
                           <div class="counter-number pull-right">
                              <span class="count-number"></span> 
                              <span class="slight"><i class="fa fa-play fa-rotate-270"> </i>
                              </span>
                           </div>
                           <h3> Cancelled</h3>
                        </div>
                     </div>
                  </div>

               </div>
               
               
               
               <!-- /.row -->
               
            </section>

   <?php
   
}

include 'template.php';

?>
