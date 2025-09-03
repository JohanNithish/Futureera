<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$sel_product=mysqli_query($conn,"select * from user where id = '$ID'"); 
if(mysqli_num_rows($sel_product)>>0){ 
$rows_R=mysqli_fetch_array($sel_product);


// $select_exe=mysqli_query($conn,"select * from employee where id='$type'");
//   $exe_fetch=mysqli_fetch_array($select_exe); 
//   $exe_name =stripslashes($exe_fetch);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$Product_ID=$rows_R['id'];
if($status == 1){
                                    $Status='<span class="label-custom label label-default">Active</span>';
                                 }
                                 
                                 else{
                                     $Status='<span class="label-danger label label-default">Active</span>'; 
                                 }
                                 if($type == 0){
                                    $type='Sales';
                                 }elseif($type == 1){
                                     $type='Service'; 
                                 }  
                                 elseif($type == 2){
$type='Sales & Service';
}
elseif($type == 3){
$type='Sales Admin';
}
elseif($type == 4){
$type='Service Admin';
}
elseif($type == 5){
$type='Sales & Service Admin';
}

                                 if($gender == 1){
                                  $gender='male';
                                 }
                                 else{
                                  $gender='female';
                                 }





}

?>

             <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>View Employee</h1>
                 <small>List Employee</small></a>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">

                <div class="col-sm-12 ">
                 
                    <h5 class="list-title">Employee Details</h5>
                    <div class="col-sm-12 list-box">


                      <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Emp Code</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$usercode?></label>
                  </div>
               </div>



               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Emp Name</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$emp_name?></label>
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
                   <label class="color-000">Gender</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$gender?></label>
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
                   <label class="color-000">Address </label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"><?=$address?></label>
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
                   <label class="color-000">Password </label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"><?=encrypt_decrypt('decrypt',$Password)?></label>
                  </div>
               </div>
              
                
                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Type </label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"><?=$type?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Status</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails">
                            <?                                     echo $Status;
                                 ?>
                                  
                                 </label>
                   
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