<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$sel_orders=mysqli_query($conn,"select * from order_confirmation where id = '$ID'"); 
if(mysqli_num_rows($sel_orders)>>0){ 
$rows_R=mysqli_fetch_array($sel_orders);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$Order_ID=$rows_R['id'];

$count_products=mysqli_query($conn,"SELECT SUM(product_quantity) FROM ordered_products where order_id = '$Order_ID'"); 
$rows_product=mysqli_fetch_array($count_products);
$total_product_count=$rows_product['SUM(product_quantity)'];

if($delivery_boy_id !=''){
$select_vehicle=mysqli_query($conn,"select * from delivery_login where Id='$delivery_boy_id' ");
$row_vehicle=mysqli_fetch_array($select_vehicle);

$vehicle_type =stripslashes($row_vehicle['vehicle_type']);
$driver_name =stripslashes($row_vehicle['driver_name']);
$vehicle_no =stripslashes($row_vehicle['vehicle_no']);
$UserName =stripslashes($row_vehicle['UserName']);
$pincode =stripslashes($row_vehicle['pincode']);

}

}

if($Submit=='Assign Delivery Boy')
{

    $update_assign=mysqli_query($conn,"update order_confirmation set delivery_boy_id = '".$Delivery_Boy_id."', modified_by='".$_SESSION['USER_ID']."', modified_datetime=NOW() where id='$Order_ID'");


      if($update_assign)
   {
      $msg = 'Delivery Boy Assigned Successfully';
      echo ("<SCRIPT LANGUAGE='JavaScript'> window.alert('$msg'); window.location.href='view-orders.php?id=$Order_ID'; </SCRIPT>");
      // header('Location:view-orders.php?id='.$Order_ID.'&msg='.$msg);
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
                  <h1>View Orders</h1>
                 <a href="list-orders.php"> <small>List Orders</small></a>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                 <div class="col-sm-5 ">
                 
                    <h5 class="list-title">Order Details</h5>
                    <div class="col-sm-12 list-box">
                      <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Order Id</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$Order_ID?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Order Date & time</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=date('d-m-Y h:i A', strtotime($order_datetime))?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Payment Type & Status</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$payment_type?>
            -
            <? if($payment_status == '1') { echo 'Paid'; if($payment_datetime != '0000-00-00 00:00:00') { echo ' - '.date('d-m-Y h:i A', strtotime($payment_datetime)); } } else { echo 'Not Paid'; }?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Order Amount & Products</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails">  ₹<?=$total_order_amount?>
            -
            <b><?=$total_product_count?> Products( <?=$product_count?> items)</b>
            </label>
                  </div>
               </div>

               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Delivery Status</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <? if($delivery_status == '1'){ ?>Delivered<? } else { ?>Not Delivered <? } ?></label>
                  </div>
               </div>
              
                </div>
               </div>
                <div class="col-sm-1">
              
               </div>

               <div class="col-sm-6">
                 
                    <h5 class="list-title">Customer Details</h5>
                    <div class="col-sm-12 list-box">
                     <? if($company_name !=''){?> <div class="box">
                  <div class="col-xs-6 col-sm-4">
                   <label class="color-000">Company Name</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                   <label class="list-subdetails"> <?=$company_name?></label>
                  </div>
               </div>
              
              <? } ?>
               <div class="box">
                  <div class="col-xs-6 col-sm-4">
                   <label class="color-000">Name</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                   <label class="list-subdetails"> <?=$name?> <?=$lname?></label>
                  </div>
               </div>
                <div class="box">
                  <div class="col-xs-6 col-sm-4">
                   <label class="color-000">Email</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                   <label class="list-subdetails"> <?=$email?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6 col-sm-4">
                   <label class="color-000">Mobile No</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                   <label class="list-subdetails"> <?=$mobile_no?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6 col-sm-4">
                   <label class="color-000">Address</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                   <label class="list-subdetails"> <?=$address?> - <?=$pincode?></label>
                  </div>
               </div>
                 <div class="box">
                  <div class="col-xs-6 col-sm-4">
                   <label class="color-000">Landmark</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                   <label class="list-subdetails"> <?=$landmark?></label>
                  </div>
               </div>
              
                </div>
               </div>

                <div class="col-sm-12" style="margin-top: 30px;">
                  <h5 class="list-title">Product Details</h5>
                 <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body" >
                       
                           <div class="table-responsive">
                              <? 
      //fetch cart details for confirmation from temporary table
      
     
      $cartinfo=mysqli_query($conn,"select * from ordered_products where order_id = '$ID'"); 
       $totalcart = mysqli_num_rows($cartinfo);
                       
      if($totalcart >0)
      {


    ?>

     <table id="dataTableExample1" class="table table-bordered table-striped table-hover" >
                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th">Product Code</th>
                                       <th class="list-table-th">Product Name</th>
                                       <th class="list-table-th">Price</th>
                                       <th class="list-table-th">Quantity</th>
                                        <th class="list-table-th">Total Amount</th>
                                       
                                    </tr>
                                 </thead>
                                 <tbody>
                                  
                                  <?
                  $cnt = 0;
                   while($vw_carts=mysqli_fetch_array($cartinfo))
                                   
                                 { 
                                 $cnt = $cnt + 1;
                    $prid = $vw_carts['product_id'];

                    $q1=mysqli_query($conn,"SELECT * FROM products WHERE id = '$prid' and status = '1' ");
                    $r1=mysqli_fetch_array($q1);
               
                  ?>
                                    <tr>
                                       <td><?php echo $r1['product_code'];?></td>
                                       <td><?php echo stripslashes($r1['product_name']);?><br><?php echo stripslashes($vw_carts['product_size']);?></td>
                                        <td>₹<?php echo $vw_carts['product_amount'];?></td>
                                          <td><?php echo $vw_carts['product_quantity'];?></td>
                                           <td>₹<?=number_format((float)($vw_carts['total_amount']), 2, '.', '')?></td>
                                     
                                    </tr>
                                    <? } ?>
                             
                                  
                                 </tbody>
                              </table>
            <? }?>
                           </div>
               </div>
                     </div>

               </div>

                 <div class="col-sm-12" style="margin-top: 30px;">
                  <h5 class="list-title">Transport Details</h5>
                 <div class="col-sm-12 list-box">
                  <? if($delivery_status == '0') { ?>
                      <div class="box">
                  <div class="col-xs-4">
                   <label class="color-000">Assign to</label>
                  </div>
                  
                   <form action="#" method="post" enctype="multipart/form-data">
                  
                  <div class="col-xs-3">
                  <select name="Delivery_Boy_id" id="Delivery_Boy_id" class="form-control" required>
                  <option value="">Select Pin Code</option>
                  <? 
                   $sql=mysqli_query($conn,"select * from  delivery_login where status = '1' ORDER BY Id asc "); 
                  while($row=mysqli_fetch_array($sql))
                 {
                  ?>
                  <option value="<?=$row['Id']?>" <? if($row['Id'] == $delivery_boy_id) { ?>selected<? } ?> ><? echo stripslashes($row['pincode']);?></option>
                  <?
                  }
                  ?>
                  </select>
                  </div>
                  <div class="col-xs-4">
                    <input type="submit" name="Submit" class="submitbox btn btn-success" value="Assign Delivery Boy" >
                      
                  </div>
                </form>
               </div> <? } ?>
               <?if($delivery_boy_id !='0'){ ?>
               <div class="box">
                  <div class="col-xs-4">
                   <label class="color-000">Vehicle No</label>
                  </div>
                  <div class="col-xs-8">
                   <label class="list-subdetails"> <?=$vehicle_no?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-4">
                   <label class="color-000">Driver Name</label>
                  </div>
                  <div class="col-xs-8">
                   <label class="list-subdetails"> <?=$driver_name?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-4">
                   <label class="color-000">Vehicle Type</label>
                  </div>
                  <div class="col-xs-8">
                   <label class="list-subdetails"> <?=$vehicle_type?></label>
                  </div>
               </div>

               <div class="box">
                  <div class="col-xs-4">
                   <label class="color-000">Mobile Number</label>
                  </div>
                  <div class="col-xs-8">
                   <label class="list-subdetails"> <?=$UserName?></label>
                  </div>
               </div>
                <div class="box">
                  <div class="col-xs-4">
                   <label class="color-000">Pin Code</label>
                  </div>
                  <div class="col-xs-8">
                   <label class="list-subdetails"> <?=$pincode?></label>
                  </div>
               </div>
              <? } ?>
                </div>

               </div>

             </div>
             
            </section>
        
   <?php
   
}

include 'template.php';

?>