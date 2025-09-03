<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$sel_timesheet=mysqli_query($conn,"select * from time_sheet where id = '$ID'"); 
if(mysqli_num_rows($sel_timesheet)>>0){ 
$rows_R=mysqli_fetch_array($sel_timesheet);


// $select_exe=mysqli_query($conn,"select * from employee where id='$type'");
//   $exe_fetch=mysqli_fetch_array($select_exe); 
//   $exe_name =stripslashes($exe_fetch);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$timesheet_id=$rows_R['id'];

}

?>

             <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>View Time Sheet</h1>
                 <small>List Time Sheet</small></a>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">

                <div class="col-sm-6 ">
                 
                    <h5 class="list-title">Time Sheet Details</h5>
                    <div class="col-sm-12 list-box">


                      <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Date</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$timesheet_date?></label>
                  </div>
               </div>



                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Client Name</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$client_name?></label>
                  </div>
               </div>


               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Location</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$location?></label>
                  </div>
               </div>

               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Contact Person Name</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$contact_name?></label>
                  </div>
               </div>
                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Designation</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$designation?></label>
                  </div>
               </div>
               
               
                 <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Email</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$email?></label>
                  </div>
               </div>
              
  
              

                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Phone Number </label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"><?=$phone_number?></label>
                  </div>
               </div>
                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Product/Service</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$product_service?></label>
                  </div>
               </div>
                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">remarks </label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"><?=$remarks?></label>
                  </div>
               </div>
                
              
             </div>
              
                </div>
               <? /*  <div class="col-sm-6 list-box">
                      <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Product Price</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> Rs.<?=$offer_price?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Is B2B ?</label>
                  </div>
                  <div class="col-xs-6">
                    <? if($product_type == 1){  ?>
                   <label class="list-subdetails"> Yes</label> <? }  else{  ?>
                   <label class="list-subdetails"> No</label> <? } ?>
                  </div>
               </div>
                <? if($product_type == 1){  ?>
                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">B2B Min Quantity</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$b_min_quantity?></label>
                  
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">B2B Price</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> Rs.<?=$b_selling_price?></label>
                  
                  </div>
               </div>
             <? } ?>
              <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Is New ?</label>
                  </div>
                  <div class="col-xs-6">
                    <? if($is_new == 1){  ?>
                   <label class="list-subdetails"> Yes</label> <? }  else{  ?>
                   <label class="list-subdetails"> No</label> <? } ?>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Is Deal of the Day ?</label>
                  </div>
                  <div class="col-xs-6">
                    <? if($is_feature == 1){  ?>
                   <label class="list-subdetails"> Yes</label> <? }  else{  ?>
                   <label class="list-subdetails"> No</label> <? } ?>
                  </div>
               </div>

              
                </div> */ ?>
               </div>

              <? /*   <div class="col-sm-5 ">
                 
                    <h5 class="list-title">Menu Details</h5>
                    <div class="col-sm-12 list-box">
                      <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Menu Name</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$menu_name?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Category Name</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$CategoryName?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Sub Category Name</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$sub_CategoryName?></label>
                  </div>
               </div>

                </div>
               </div> */ ?>
                <div class="col-sm-1">
              
               </div> 

               
                    
               


              
             </div>
             
            </section>
        
   <?php
   
}

include 'template.php';

?>