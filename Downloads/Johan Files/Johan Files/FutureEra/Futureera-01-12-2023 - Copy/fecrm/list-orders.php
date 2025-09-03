<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$DeliveryId=$_GET['delivery_id'];
$PaymentId=$_GET['payment_id'];

if($DeliveryId !='')
{

if($DeliveryId == 0){
$deliverStatus = 1;

}
else{
  $deliverStatus = 0;
}

   $update_deliverystatus=mysqli_query($conn,"update order_confirmation set delivery_status = '$deliverStatus' where id='$ID' ");

      if($update_deliverystatus)
   {
      $msg = 'Delivery Status has been changed Successfully';
      header('Location:list-orders.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}


if($Submit=='Submit')
{

 $update_paymentstatus=mysqli_query($conn,"update order_confirmation set payment_mode = '$payment_mode', cheque_no = '$cheque_no', transaction_id = '$transaction_id', payment_status = '1' where id='$ORDERID'");

     if($update_paymentstatus)
   {
      $msg = 'Payment Status has been changed Successfully';
      header('Location:list-orders.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}
if($PaymentId !='')
{

if($PaymentId == 0){
$paymentStatus = 1;
}
else{
  $paymentStatus = 0;
}

   $update_deliverystatus=mysqli_query($conn,"update order_confirmation set payment_status = '$paymentStatus' where id='$ID' ");

      if($update_deliverystatus)
   {
      $msg = 'Payment Status has been changed Successfully';
      header('Location:list-orders.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}

include "pagination/pagination.php";

  $entries_per_page=10;

  $page = (isset($_GET['page'])?$_GET['page']:1);

  $result=mysqli_query($conn,"select * from  order_confirmation order by id desc"); 
  $num_rows = mysqli_num_rows($result);
  $total_pages = ceil($num_rows/$entries_per_page);

  $pagination = pagination_six($total_pages,$page);

  $offset = (($page * $entries_per_page) - $entries_per_page);                    

?>
             <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>List Orders</h1>
                 <a href=""> <small>Orders</small></a>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       
                        <?  $sel_values=mysqli_query($conn,"select * from order_confirmation order by id desc limit $offset,$entries_per_page"); 

                        if(mysqli_num_rows($sel_values)>>0){ 

                         ?>


    <?php    if($msg !=''){ ?>
                            <div class=" alert alert-success alert-dismissible" role="alert">
                            
                                <strong> <?php echo $msg; ?></strong>

                            </div><?php    } ?>

                           <div class="table-responsive">
                              <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th">S.No</th>
                                       <th class="list-table-th">Order Id</th>
                                       <th class="list-table-th">Customer Details</th>
                                       <th class="list-table-th">Address</th>
                                        <th class="list-table-th">Amount & Items</th>
                                       <th class="list-table-th">Pay & Del Status</th>
                                       <th class="list-table-th">Transport Details</th>
                                       <th class="list-table-th">View</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                  <?   

                                  $SNo = 0;
                                  if($offset ==0)
                                  {
                                  $SNo = 0;
                                  }
                                  else
                                  {
                                  $SNo = $offset;
                                  }

                                 while($rows_values=mysqli_fetch_array($sel_values))
                                   
                                 { 
                                  $SNo = $SNo + 1; 
                                  $order_id=$rows_values['id'];
                                  $company_name=$rows_values['company_name'];
                                  $name=$rows_values['name'];
                                  $name=$rows_values['name'];
                                  $lname=$rows_values['lname'];
                                  $assign_to=$rows_values['assign_to'];
                                   $delivery_boy_id=$rows_values['delivery_boy_id'];
                                  
                                  $email=$rows_values['email'];
                                  $mobile=$rows_values['mobile_no'];
                                  $payment_type=$rows_values['payment_type'];
                                  $assign_to=$rows_values['assign_to'];
                                  $payment_status=$rows_values['payment_status'];
                                  $address=$rows_values['address'];
                                  $total_order_amount=$rows_values['total_order_amount'];
                                  $product_count=$rows_values['product_count'];
                                  $zipcode=$rows_values['pincode'];
                                  $landmark=$rows_values['landmark'];
                                  $delivery_status=$rows_values['delivery_status'];

                                  $select_transport=mysqli_query($conn,"select * from  delivery_login where id='$delivery_boy_id' ");
                                  $row_transport=mysqli_fetch_array($select_transport);

                                  $driver_name =stripslashes($row_transport['driver_name']);
                                  $vehicle_no =stripslashes($row_transport['vehicle_no']);
                                  $mobile_no =stripslashes($row_transport['UserName']);
                                  $pincode =stripslashes($row_transport['pincode']);

                                 
 
                                  if($delivery_status == 1){
                                    $delivery_status='<span class="label-custom label label-default">Delivered</span>';
                                 }else{
                                     $delivery_status='<span class="label-danger label label-default">Not Delivered</span>'; 
                                 }

                                  if($payment_status == 1){
                                    $payment_status='<span class="label label-success ">Paid</span>';
                                 }else{
                                     $payment_status='<span class="label label-warning ">Un Paid</span>'; 
                                 }
                                
                                 ?>
                                    <tr>
                                       <td><?=$SNo; ?></td>
                                       <td><?=$order_id; ?></td>
                                        <td><?=$company_name; ?><br><?=$name; ?> <?=$lname; ?><br><strong><?=$mobile; ?> </strong></td>
                                          <td><?=$address; ?> <br><?if($landmark !='') { echo '<strong>Landmark : </strong>'.$landmark; } ?></td>
                                           <td><strong>₹<?=$total_order_amount; ?></strong><br>[<?=$product_count; ?> items]</td>
                                     
                                        <td><?=$payment_type; ?> -
                                       
                                 <a href="#" class="" data-toggle="modal" data-target=<? if($rows_values['payment_status'] == '0'){ ?> "#addhour" <? } ?> onClick="getorderid(<?=$order_id; ?>)"><?=$payment_status; ?></a>  
                             
                                          <br> <br><a href="list-orders.php?id=<?=$order_id; ?>&delivery_id=<?=$rows_values['delivery_status'] ?>"><?=$delivery_status; ?></a>
                                          </td>
                                      
                                       <td><? if($delivery_boy_id !='0') { echo $driver_name ?><br><?=$vehicle_no ?><br><?=$mobile_no; ?> <br><?=$pincode; } else { echo "<span style='color:red;'>No Delivery Boy available</span>"; } ?></td>
                                       
                                       <td>

                                   
                                <a href="view-orders.php?id=<?=$order_id; ?>" class="btn btn-add btn-sm" ><i class="hvr-buzz-out fa fa-eye"></i> </a>

                                       </td>
                                    </tr>

                                 <? } ?>
                                  
                                 </tbody>
                              </table>
           
                           </div>

                        <? } ?>

                        <? if($num_rows > 10) { ?>
  <tr>
    <td height="50" valign="middle"><?=$pagination;?></td>
  </tr>
  <? } ?>
    </tr>
  
  <?   if($num_rows ==0) { ?>
  <tr>
    <td height="50" class="pagination_text">No Products Found</td>
  </tr>
  <?
  }
  ?>

                        </div>
                     </div>
                  </div>
               </div>
             
             
               <!-- /.modal -->
            </section>
        
        <div class="modal fade" id="addhour" tabindex="-1" role="dialog" aria-hidden="true">
                  <div class="modal-dialog">
                     <div class="modal-content">
                        <div class="modal-header modal-header-primary">
                           <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                           <h3><i class="fa fa-plus m-r-5"></i> Add Payment Details</h3> 
                        </div>
                        <div class="modal-body">
                           <div class="row ">
                              <div class="col-md-12">
                                  <form action="#" method="post" enctype="multipart/form-data" name="form1">
                                    <fieldset>
                                      <div class="col-md-12 form-group" align="center">
                                       
                                          
                                 <label>Order Id : <span id="OrderID"></span></label><br>
                                 
                             
                                       </div>

                                      <input type="hidden" id="ORDERID" name="ORDERID">
                                       <div class="col-md-12 form-group" align="center">
                                       
                                          
                                 <label>Payment Mode</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="payment_mode" value="0" onClick="get_payment_id(0)" checked="">Cash</label>
                                 <label class="radio-inline"><input type="radio" name="payment_mode" value="1" onClick="get_payment_id(1)" >Cheque</label>
                                 <label class="radio-inline"><input type="radio" name="payment_mode" value="2" onClick="get_payment_id(2)" >Net Banking</label>
                             
                                       </div>
                                       <!-- Text input-->
                                       <div class="col-md-6 col-md-offset-3" align="center" id="cheque_no_value" style="margin-bottom: 15px;">
                                          <label class="">Cheque No</label>
                                          <input type="text" placeholder="Cheque No" name="cheque_no" class="form-control">
                                       </div>
                                        <div class="col-md-6 col-md-offset-3" align="center" id="transaction_id_value" style="margin-bottom: 15px;">
                                          <label class="">Transaction ID</label>
                                          <input type="text" placeholder="Transaction ID" id="transaction_id" name="transaction_id" class="form-control" >
                                       </div>
                                       <div class="col-md-12 form-group user-form-group" align="center">
                                          <div class="">
                                           
                                           

                                             <button type="submit" name="Submit" class="btn btn-add btn-sm" value="Submit">Submit</button>
                                          </div>
                                       </div>
                                    </fieldset>
                                 </form>
                              </div>
                           </div>

                        </div>
                        <div class="modal-footer">
                           <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Close</button>
                        </div>
                     </div>
                     <!-- /.modal-content -->
                  </div>
                  <!-- /.modal-dialog -->
               </div>
             

<script type="text/javascript">
function getXMLHTTP() {
      var xmlhttp=false;
      try{
         xmlhttp=new XMLHttpRequest();
      }
      catch(e) {     
         try{        
            xmlhttp= new ActiveXObject("Microsoft.XMLHTTP");
         }
         catch(e){
            try{
            xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
            }
            catch(e1){
               xmlhttp=false;
            }
         }
      }
         
      return xmlhttp;
    }
   function getcategory(rcategory_id) {      
    // alert(rcategory_id);
      var strURL="fetch-category.php?rcategory_id="+rcategory_id+"&category_id=<?=$CategoryId?>";
         
      var req = getXMLHTTP();
      
      if (req) {
         
         req.onreadystatechange = function() {
            if (req.readyState == 4) {
               // only if "OK"
               if (req.status == 200) {                  
                  document.getElementById('Category_ID').innerHTML=req.responseText;      
                  
               } else {
                  alert("There was a problem while using XMLHTTP:\n" + req.statusText);
               }
            }           
         }        
         req.open("GET", strURL, true);
         req.send(null);
      }     
   }
</script>

<script>

 
// $('#transaction_id_value').hide();
//  $('#cheque_no_value').hide();


function getorderid(val)
{

  $("#OrderID").html(val);
$("#ORDERID").val(val);
}



document.getElementById("transaction_id_value").style.display = "none";
document.getElementById("cheque_no_value").style.display = "none";
function get_payment_id(value) {

if (value == '1') {
$('#cheque_no_value').show();
$('#transaction_id_value').hide();
}
else if(value == '2'){
$('#cheque_no_value').hide();
$('#transaction_id_value').show();
}
else{
  $('#cheque_no_value').hide();
$('#transaction_id_value').hide();
}


  }
  </script>

   <?php
   
}

include 'template.php';

?>
