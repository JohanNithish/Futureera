<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$sel_orders=mysqli_query($conn,"select * from service_sales where id = '$ID'"); 
if(mysqli_num_rows($sel_orders)>>0){ 
$rows_R=mysqli_fetch_array($sel_orders);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$Order_ID=$rows_R['id'];


$select_customer=mysqli_query($conn,"select * from  customer where id='$cus_id' ");
$row_customer=mysqli_fetch_array($select_customer);

$customer_name =stripslashes($row_customer['customer_name']);
$mobile_number =stripslashes($row_customer['mobile_number']);
$email =stripslashes($row_customer['email']);
$street_1 =stripslashes($row_customer['street_1']);
$street_2 =stripslashes($row_customer['street_2']);
$city =stripslashes($row_customer['city']);
$state =stripslashes($row_customer['state']);
$pincode =stripslashes($row_customer['pincode']);




}

if($Submit=='Update Status')
{

    $update_status=mysqli_query($conn,"update service_sales set service_status = '".$ServiceStatus."',notes='".$Notes."', modify_by='".$_SESSION['USER_ID']."', modify_datetime=NOW() where id='$Order_ID'");


      if($update_status)
   {
      $msg = 'Service Status Successfully';
   
      header('Location:view-sales.php?id='.$Order_ID.'&msg='.$msg);
   }

   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }

}

?>

             <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>View Service</h1>
                 <a href="list-sales.php"> <small>List Service</small></a>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">


                
                 <?php    if($msg !=''){ ?>
                            <div class=" alert alert-success alert-dismissible" role="alert">
                            
                                <strong> <?php echo $msg; ?></strong>

                        
                            </div><?php    } ?>

                              <?php    if($alert_msg !=''){ ?>
                            <div class="alert alert-danger alert-dismissible" role="alert">
                            
                                <strong> <?php echo $alert_msg; ?></strong>

                            </div><?php    } ?>
               <div class="row">
                 <div class="col-sm-5 ">
                 
                    <h5 class="list-title">Service Details</h5>
                    <div class="col-sm-12 list-box">
                      <div class="box">
                  <div class="col-xs-5">
                   <label class="color-000">Service Id</label>
                  </div>
                  <div class="col-xs-1">
                   <label class="color-000">:</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"><?=$Order_ID?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-5">
                   <label class="color-000">Service Date & time</label>
                  </div><br>
                  <div class="col-xs-1">
                   <label class="color-000">:</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=date('d-m-Y h:i A', strtotime($created_datetime))?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-5">
                   <label class="color-000">Service Details</label>
                  </div>
                  <div class="col-xs-1">
                   <label class="color-000">:</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$service_detail?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-5">
                   <label class="color-000">Remarks</label>
                  </div>
                  <div class="col-xs-1">
                   <label class="color-000">:</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$remarks?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-5">
                   <label class="color-000">Charges</label>
                  </div>
                  <div class="col-xs-1">
                   <label class="color-000">:</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <b>Rs</b> : <?=$charges?>
            -
            <b><?=$total_products?> items</b>
            </label>
                  </div>
               </div>

             <div class="box">
                  <div class="col-xs-5">
                   <label class="color-000">Service Status</label>
                  </div>
                  <div class="col-xs-1">
                   <label class="color-000">:</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <? if($service_status =='' || $service_status == '0' ){ echo "Pending"; } else if($service_status == '1'){ echo "In Process"; } else if($service_status == '2'){ echo "Completed"; } else if($service_status == '3'){ echo "Cancelled"; }  ?></label>
                  </div>
               </div> 

                <div class="box">
                 <div class="col-xs-12">
                   <label class="color-000">Service Status</label>
                  </div></div>
                  <form action="#" method="post" enctype="multipart/form-data">
                  <div class="box">
                  <div class="col-xs-12">
                 <input type="radio" name="ServiceStatus" value="0" <? if($service_status =='' || $service_status =='0' ) { echo 'checked'; } ?> > Pending</label><br>
                                 <label class="radio-inline"><input type="radio" name="ServiceStatus" value="1" <? if($service_status =='1' ) { echo 'checked'; } ?>> On Service</label><br>
                                 <input type="radio" name="ServiceStatus" value="2" <? if($service_status == '2' ) { echo 'checked'; } ?>> Completed</label><br>
                                 <input type="radio" name="ServiceStatus" value="3" <? if($service_status =='3' ) { echo 'checked'; } ?>> Cancelled</label><br>
                                
                  </div>
                 
               </div>

                   <div class="box">
                  <div class="col-xs-5">

        
                  
                 <label class="color-000"><b>Notes</b></label><br>
               </div>
               <div class="col-xs-1">
                   <label class="color-000">:</label>
                  </div>
               <div class="col-xs-6" style="padding-bottom: 20px;">

        
        <textarea class="form-control "name="Notes"><?=$notes; ?></textarea>
         
</div></div>
              <div class="box" style="margin-top:30px">
               <div class="col-xs-4">
                    <input type="submit" name="Submit" class="submitbox btn btn-success" value="Update Status" >
                      
                  </div>
                </div></form> 
                </div>
               </div> 
                <div class="col-sm-1">
              
               </div>

               <div class="col-sm-6">
                 
                    <h5 class="list-title">Customer Details</h5>
                    <div class="col-sm-12 list-box">
                     <? if($customer_name !=''){?> <div class="box">
                  <div class="col-xs-5 col-sm-3">
                   <label class="color-000">Customer Name</label>
                  </div><br>
                  <div class="col-xs-1 col-sm-1">
                   <label class="color-000">:</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                   <label class="list-subdetails"> <?=$customer_name?></label>
                  </div>
               </div>
              
              <? } ?>
              
                <div class="box">
                  <div class="col-xs-5 col-sm-3">
                   <label class="color-000">Email</label>
                  </div>
                  <div class="col-xs-1 col-sm-1">
                   <label class="color-000">:</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                   <label class="list-subdetails"> <?=$email?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-5 col-sm-3">
                   <label class="color-000">Mobile No</label>
                  </div>
<div class="col-xs-1 col-sm-1">
                   <label class="color-000">:</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                   <label class="list-subdetails"> <?=$mobile_number?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-5 col-sm-3">
                   <label class="color-000">Address</label>
                  </div>
                  <div class="col-xs-1 col-sm-1">
                   <label class="color-000">:</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                   <label class="list-subdetails"> <?=$address; ?><?=$city; ?>,<?=$state ;?></label>
                  </div>
               </div>
                
              
              
                </div>
               </div>

                <div class="col-sm-12" style="margin-top: 30px;">
                  <h5 class="list-title">Service Product Details</h5>
                 <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body" >
                       
                           <div class="table-responsive">
                              <? 
      //fetch cart details for confirmation from temporary table
      
     
      $cartinfo=mysqli_query($conn,"select * from service_products where service_id = '$ID'"); 
       $totalcart = mysqli_num_rows($cartinfo);
                       
      if($totalcart >0)
      {


    ?>

     <table id="dataTableExample1" class="table table-bordered table-striped table-hover" >
                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th">Item Type</th>
                                       <th class="list-table-th">Brand - Model</th>
                                       <th class="list-table-th">Quantity</th>
                                       <th class="list-table-th">Warranty</th>
                                       
                                       <th class="list-table-th">Service Details</th>
                                       
                                       
                                    </tr>
                                 </thead>
                                 <tbody>
                                  
                                  <?
                  $cnt = 0;
                   while($vw_carts=mysqli_fetch_array($cartinfo))
                                   
                                 { 
                                 $cnt = $cnt + 1;
                 

                   
               
                  ?>
                                    <tr>
                                       <td><?php echo $vw_carts['item_name'];?></td>
                                       <td><?php echo stripslashes($vw_carts['brand_name']);?> - <?php echo stripslashes($vw_carts['model_name']);?></td>
                                        <td><?php echo $vw_carts['qty'];?></td>
                                          <td><?php echo $vw_carts['warranty_type'];?></td>
                                            <td><?php echo $vw_carts['service_type'];?> <br><? if($vw_carts['service_type'] == 'Out Sourcing'){ echo "<b>Company Name</b> - ".$vw_carts['company_name']; } ?><br></td>
                                          
                                     
                                    </tr>
                                    <? } ?>
                             
                                  
                                 </tbody>
                              </table>
            <? }?>
                           </div>
               </div>
                     </div>

               </div>

                 

             </div>
             
            </section>
        
   <?php
   
}

include 'template.php';

?>