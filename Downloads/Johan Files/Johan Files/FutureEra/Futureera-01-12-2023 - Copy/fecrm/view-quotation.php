<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];





$sel_orders=mysqli_query($conn,"select * from orders where id = '$ID'"); 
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

$select_quo_created=mysqli_query($conn,"select * from  user where Id='$modified_by' ");
                                  $row_quo_created=mysqli_fetch_array($select_quo_created);

                                  $Modified_by =stripslashes($row_quo_created['emp_name']);
$select_bank=mysqli_query($conn,"select * from  bank where id='$bank_id' ");
$row_bank=mysqli_fetch_array($select_bank);

$bank_name =stripslashes($row_bank['bank_name']);
$acc_no =stripslashes($row_bank['acc_no']);
$branch =stripslashes($row_bank['branch']);
$ifsc_code =stripslashes($row_bank['ifsc_code']);

}

if($Submit=='Update Status')
{

    $update_status=mysqli_query($conn,"update orders set quotation_status = '".$QuotationStatus."',notes='".$Notes."', modified_by='".$_SESSION['USER_ID']."', modified_datetime=NOW() where id='$Order_ID'");


      if($update_status)
   {
      $msg = 'Quotation Status Successfully';
      header('Location:view-quotation.php?id='.$Order_ID.'&msg='.$msg);
     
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
                  <h1>View Quotation</h1>
                 <a href="list-quotation.php"> <small>List Quotation</small></a>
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
                 
                    <h5 class="list-title">Quotation Details</h5>
                    <div class="col-sm-12 list-box">
                      <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000" >Quotation Id</label>
                  </div>
                  
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$purchase_order_id?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Quotation Date & time</label>
                  </div>
                  
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=date('d-m-Y h:i A', strtotime($created_datetime))?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Contact Person Name</label>
                  </div><br>
                 
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$contact_name?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Notes</label>
                  </div>
                  
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$description?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Order Amount & Products</label>
                  </div>
                  
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <b>Rs</b> : <?=$total_order_amount?>
            -
            <b><?=$total_product_count?> <?=$total_products?> items</b>
            </label>
                  </div>
               </div>

               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Quotation Status</label>
                  </div>
                  
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <? if($quotation_status =='' || $quotation_status == '0' ){ echo "Pending"; } else if($quotation_status == '1'){ echo "On Process"; } else if($quotation_status == '2'){ echo "Closed Unpaid"; } else if($quotation_status == '3'){ echo "Closed paid"; } else { ?>Cancelled <? } ?></label>
                  </div>
               </div><br>

                <div class="box">
                 <div class="col-xs-6">
                   <label class="color-000">Update Status</label>
                  </div></div>
                  <form action="#" method="post" enctype="multipart/form-data">
                  <div class="box">
                  <div class="col-xs-12">
                     <label class="radio-inline">
                 <input type="radio" name="QuotationStatus" value="0" <? if($quotation_status =='' || $quotation_status =='0' ) { echo 'checked'; } ?> > Pending</label>
                 <br>
                                 <label class="radio-inline"><input type="radio" name="QuotationStatus" value="1" <? if($quotation_status =='1' ) { echo 'checked'; } ?>> On process</label><br>
                                 <input type="radio" name="QuotationStatus" value="2" <? if($quotation_status == '2' ) { echo 'checked'; } ?>> Closed & Unpaid</label><br>
                                 <input type="radio" name="QuotationStatus" value="3" <? if($quotation_status =='3' ) { echo 'checked'; } ?>> Closed & Paid</label><br>
                                 <input type="radio" name="QuotationStatus" value="4" <? if($quotation_status =='4' ) { echo 'checked'; } ?>> Cancelled</label>
                  </div>
                 
               </div>

               <div class="box">
                  <div class="col-xs-6">

        
                  
                 <label class="color-000"><b>Notes</b></label><br>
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
                 
                    <h5 class="list-title">Customer and Bank Details</h5>
                    <div class="col-sm-12 list-box">
                     <? if($customer_name !=''){?> <div class="box">
                  <div class="col-xs-6 col-sm-6">
                   <label class="color-000">Customer Name</label>
                  </div>
                 
                  <div class="col-xs-6 col-sm-6">
                   <label class="list-subdetails"> <?=$customer_name?></label>
                  </div>
               </div>
              
              <? } ?>
              
                <div class="box">
                  <div class="col-xs-6 col-sm-6">
                   <label class="color-000">Email</label>
                  </div>
        
                  <div class="col-xs-6 col-sm-6">
                   <label class="list-subdetails"> <?=$email?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6 col-sm-6">
                   <label class="color-000">Mobile No</label>
                  </div>
                  
                  <div class="col-xs-6 col-sm-6">
                   <label class="list-subdetails"> <?=$mobile_number?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6 col-sm-6">
                   <label class="color-000">Address</label>
                  </div>
                  
                  <div class="col-xs-6 col-sm-6">
                   <label class="list-subdetails"> <?=$address; ?><?=$city; ?><?=$state ;?></label>
                  </div>
               </div>
                 <div class="box">
                  <div class="col-xs-6 col-sm-6">
                   <label class="color-000">Bank Name</label>
                  </div>
                  
                  <div class="col-xs-6 col-sm-6">
                   <label class="list-subdetails"> <?=$bank_name?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6 col-sm-6">
                   <label class="color-000">Account Number</label>
                  </div>
                  
                  <div class="col-xs-6 col-sm-6">
                   <label class="list-subdetails"> <?=$acc_no?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6 col-sm-6">
                   <label class="color-000">IFSC Code</label>
                  </div>
                  
                  <div class="col-xs-6 col-sm-6">
                   <label class="list-subdetails"> <?=$ifsc_code?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6 col-sm-6">
                   <label class="color-000">Branch</label>
                  </div>
                  
                  <div class="col-xs-6 col-sm-6">
                   <label class="list-subdetails"> <?=$branch?></label>
                  </div>
               </div>
              
              <div class="box">
                  <div class="col-xs-6 col-sm-6">
                   <label class="color-000">PDF Download</label>
                  </div>
                  
                  <div class="col-xs-6 col-sm-6">
                   <label class="list-subdetails"></label> <a class="btn btn-add btn-sm"  download href="export-file.php?id=<?=$ID ?>" target="_blank"><i class="hvr-buzz-out fa fa-download"></i></a>
                  </div>
               </div>


 <div class="box">
                  <div class="col-xs-6 col-sm-6">
                   <label class="color-000">View PDF</label>
                  </div>
                  
                  <div class="col-xs-6 col-sm-6">
                     <label class="list-subdetails"> <a class="btn btn-add btn-sm" href="export-file.php?id=<?=$ID ?>" target="_blank"><i class="hvr-buzz-out fa fa-eye"></i></a></label>
                  </div>
               </div>

 <div class="box">
                  <div class="col-xs-6 col-sm-6">
                   <label class="color-000">Modified By</label>
                  </div>
                  
                  <div class="col-xs-6 col-sm-6">
                   <label class="list-subdetails"> <?=$Modified_by?></label>
                  </div>
               </div>

                </div>
               </div>
<!-- <i class="hvr-buzz-out fa fa-download"> -->
<!--  --><!-- View Quotation Pdf</a> -->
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
                                       <th class="list-table-th">Item Type</th>
                                       <th class="list-table-th">Brand - Model</th>
                                       <th class="list-table-th">Price</th>
                                       <th class="list-table-th">Quantity</th>
                                       <th class="list-table-th">Item Price</th>
                                       <th class="list-table-th">GST</th>
                                       <th class="list-table-th">GST Amount</th>
                                        <th class="list-table-th">Total Amount</th>
                                       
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
                                        <td><b>Rs</b> :<?php echo $vw_carts['product_amount'];?></td>
                                          <td><?php echo round($vw_carts['quantity']);?></td>
                                            <td><b>Rs</b> :<?php echo $vw_carts['total_price'];?></td>
                                            <td><?php echo $vw_carts['gst'];?></td>
                                            <td><?php echo $vw_carts['gst_amount'];?></td>
                                           <td><B>Rs:<B><?=number_format((float)($vw_carts['item_total_amount']), 2, '.', '')?></td>
                                     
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