<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$DeliveryId=$_GET['delivery_id'];
$PaymentId=$_GET['payment_id'];
$QuotStatus=$_GET['Quotation'];

// if($Admission_type !=''){
// $subqry = " and status = ".$Admission_type."";

// }
if($QuotStatus !=''){
$subqry = " and quotation_status = ".$QuotStatus."";
 if($QuotStatus !=''){

    if($QuotStatus == 0){
      $Quote_Name = "Pending";
    }
      if($QuotStatus == 1){
      $Quote_Name = "In Process";
    }
      if($QuotStatus == 2){
      $Quote_Name = "Closed & Unpaid";
    }
      if($QuotStatus == 3){
      $Quote_Name = "Closed & Paid";
    }
    if($QuotStatus == 4){
      $Quote_Name = "Cancelled";
    }
  }


}

if($Submit=='Submit')
{

if($Quotation_status !=''){
  $subqry = "and quotation_status = '".$Quotation_status."'";
  if($Quotation_status !=''){

    if($Quotation_status == 0){
      $Quote_Name = "Pending";
    }
      if($Quotation_status == 1){
      $Quote_Name = "In Process";
    }
      if($Quotation_status == 2){
      $Quote_Name = "Closed & Unpaid";
    }
      if($Quotation_status == 3){
      $Quote_Name = "Closed & Paid";
    }
    if($Quotation_status == 4){
      $Quote_Name = "Cancelled";
    }
  }
}else{
   $subqry = "";
}


if($fromDate !='' && $endDate !='')
  {
  
    $subquery2 =" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."')";
  }}

  $sel_values=mysqli_query($conn,"select * from orders where 1=1 $subqry $subquery2 order by id desc "); 
  $subqy="select * from orders where 1=1 $subqry $subquery2 order by id desc  ";

    
$total=mysqli_num_rows($sel_values);              

                

?>
<style>
.dataTable > thead > tr > th{
  padding:10px 5px !important;
}
table.dataTable tbody th, table.dataTable tbody td{
  padding: 8px 3px !important;
  }

  </style>
<script type="text/javascript">
<!--javascript for displaying from amd to date picker starts Here-->
function function_report_type()
        {
            var objElement = document.form1.report_type.value;
      //alert(objElement);
      if(objElement == 'Month'){
      for_month.style.display = 'block';
      for_month.style.visibility = 'visible';
      for_month.style.height = 'auto';
      }
      else
      {
      for_month.style.display = 'none';
      for_month.style.visibility = 'hidden';
      for_month.style.height = 'inherit';
      }
      if(objElement == 'Day' || objElement == 'Till'){
      for_day_till.style.display = 'block';
      for_day_till.style.visibility = 'visible';
      for_day_till.style.height = 'auto';
      }
      else
      {
      for_day_till.style.display = 'none';
      for_day_till.style.visibility = 'hidden';
      for_day_till.style.height = 'inherit';
      }
        }
<!--javascript for displaying from amd to date picker ends Here-->
</script>
<body>
             <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>Quotation report</h1>
                 <a href=""> <small></small></a>
               </div>
            </section>
            <!-- Main content -->

<form action="#" method="post" enctype="multipart/form-data" name="form1">
            

                  <div class="col-sm-4" style="padding :25px 0px 13px 30px;">
             <select  class="form-control" name="Quotation_status" >
         <option value="" >All Status</option>
        <option value="0" <? if($Quotation_status == '0' || $QuotStatus == '0'){ echo "selected"; } ?>>Pending</option>
        <option value="1" <? if($Quotation_status == '1' || $QuotStatus == '1'){ echo "selected"; } ?>>In Process</option>



        <option value="2" <? if($Quotation_status == '2' || $QuotStatus == '2'){ echo "selected"; } ?>>Closed & Unpaid</option>
        <option value="3" <? if($Quotation_status == '3' || $QuotStatus == '3'){ echo "selected"; } ?>>Closed & paid</option>
        <option value="4" <? if($Quotation_status == '4' || $QuotStatus == '4'){ echo "selected"; } ?>>Cancelled</option>
        
       
    </select>

            </div>

 <? $sel_values=mysqli_query($conn,"select * from orders where 1=1 $subqry $subquery2 order by id desc "); 
 ?>

   <div class="col-md-4" style="padding :19px 0px 13px 30px;">
                    <div class="form-group">

                     <label> Start Date</label>
                      <input type='date' class='dateFilter' value='<?php if(isset($_POST['fromDate'])) echo $_POST['fromDate']; ?>' name='fromDate'><br>
 
<label>&nbsp&nbspEnd Date</label>
      <input type='date' class='dateFilter' value='<?php if(isset($_POST['endDate'])) echo $_POST['endDate']; ?>' name='endDate'>
                     
                    </div>
                  </div>

             <div class="col-sm-4"  style="padding :19px 0px 13px 30px;">
             <input type="submit" class="submitbox btn btn-success" name="Submit" value="Submit">
            </div>

                  <div class="col-md-12" style="padding :19px 0px 13px 30px;">
<div class="col-md-3">

<label>From Date : <? if($fromDate !='') { echo date('d-M-Y ', strtotime($fromDate)); } else { echo "All"; } ?></label>
</div>
<div class="col-md-3">
<label>To Date : <? if($endDate !='') { echo date('d-M-Y ', strtotime($endDate)); } else { echo "All"; }?></label>
</div>
       
       <div class="col-md-3">

<label>Status : <? if($Quotation_status !='' || $QuotStatus != '' ){ echo $Quote_Name; } else { echo "All"; }?> </label>
</div>
       
       <div class="col-md-3">

<label>Total : <?=mysqli_num_rows($sel_values); ?></label>
</div>
       
                  </div>
          </section></form>

          <div class="col-md-3 col-sm-4 col-xs-12" style="padding :25px 0px 13px 30px;float: right" >
            <?  if($total>0) {  ?>
              <form name="form2" action="export-quotation-report.php" method="post" target="_blank">
                <input type="hidden" name="q" id="q" value="<? echo $subqy; ?>">
                 <input type="hidden" name="m" id="m" value="<? echo $subqyfirstrow; ?>">
                            
                <input type="hidden" name="Quote_Name" id="Quote_Name" value="<? echo $Quote_Name; ?>">
                <input type="hidden" name="fromDate" id="fromDate" value="<? echo $fromDate; ?>">
                <input type="hidden" name="endDate" id="endDate" value="<? echo $endDate; ?>">
               
                <input type="submit" name="generate_pdf" value="PDF Report" class="btn btn-primary" style=" height:34px;" />
              </form>
             <? }  ?>
            </div>
           <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js" type="text/javascript"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.min.js" type="text/javascript"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js" type="text/javascript"></script>

  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
  <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" ></script>
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       
                        <?  

                        if(mysqli_num_rows($sel_values)>>0){ 

                         ?>


    <?php    if($msg !=''){ ?>
                            <div class=" alert alert-success alert-dismissible" role="alert">
                            
                                <strong> <?php echo $msg; ?></strong>

                            </div><?php    } ?>

                           <div class="table-responsive">
                             <table class="table table-fluid dataTable" id="myTable">
                                 <thead>
                                    <tr class="info">
                                        <th class="list-table-th" style="display: none;">sno</th>
                                    <th class="list-table-th" style="width:10%;">Date</th>
                                       <th class="list-table-th">Q.No</th>

                                       <th class="list-table-th">Customer Details</th>
                                       <th class="list-table-th">Total Items</th>
                                      
                                        <th class="list-table-th">Total Amount</th>
                                        <th class="list-table-th">Notes</th>
                                        <th class="list-table-th">Status</th>
                                         
                                      
                                       <th class="list-table-th">View</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                  <?   

                                  
$sno = 0;

                                 while($rows_values=mysqli_fetch_array($sel_values))
                                   
                                 { 
                                  $sno = $sno+1; 
                                  $row_id=$rows_values['id'];
                                  $order_id=$rows_values['purchase_order_id'];
                                  $cus_id=$rows_values['cus_id'];
                                  $bank_id=$rows_values['bank_id'];
                                  $contact_name=$rows_values['contact_name'];
                                  $total_order_amount=$rows_values['total_order_amount'];
                                  $total_products=$rows_values['total_products'];
                                  $created_datetime= $rows_values['created_datetime'];

                                  $select_customer=mysqli_query($conn,"select * from  customer where id='$cus_id' ");
                                  $row_customer=mysqli_fetch_array($select_customer);

                                  $customer_name =stripslashes($row_customer['customer_name']);
                                  $mobile_number =stripslashes($row_customer['mobile_number']);
                                  $email =stripslashes($row_customer['email']);
                                  $city =stripslashes($row_customer['city']);

$notes =stripslashes($rows_values['notes']);
$quotation_status =stripslashes($rows_values['quotation_status']);

                                  $select_bank=mysqli_query($conn,"select * from  bank where id='$bank_id' ");
                                  $row_bank=mysqli_fetch_array($select_bank);

                                  $bank_name =stripslashes($row_bank['bank_name']);
                                  $acc_no =stripslashes($row_bank['acc_no']);
                                  $branch =stripslashes($row_bank['branch']);
                                  $ifsc_code =stripslashes($row_bank['ifsc_code']);

                                 if($quotation_status == 0){
                                    $quotation_status=
                                    '<span class="label label-pending ">Pending</span>';
                                 }
                                 elseif($quotation_status == 1){
                                     $quotation_status='<span class="label label-process ">On Process</span>';
                                 }

                                 elseif($quotation_status == 2){
                                     $quotation_status=
                                    '<span class="label label-pending ">Closed & Unpaid</span>';
                                 }
                                 elseif($quotation_status == 3){
                                     $quotation_status='<span class="label label-paid ">Closed & Paid</span>'; 
                                 }
                                 elseif($quotation_status == 4){
                                     $quotation_status='<span class="label label-cancel ">Cancelled</span>'; 
                                 }






            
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
                                         <td style="display: none;"><?=$sno; ?></td>
                                      <td><?=date('d-m-y ', strtotime($created_datetime))?></td>
                                       <td><?=$order_id; ?></td>
                                        <td><?=$customer_name; ?><br><?=$mobile_number; ?> <br><?=$email; ?></td>
                                        <td><strong><?=$total_products; ?> items</td>
                                          <td><b>Rs</b> : <?=$total_order_amount; ?></td>
<td><?=$notes; ?></td>
                                          <td><?=$quotation_status; ?></td>
                                     
                                       <? /* <td><?=$payment_type; ?> -
                                       
                                 <a href="#" class="" data-toggle="modal" data-target=<? if($rows_values['payment_status'] == '0'){ ?> "#addhour" <? } ?> onClick="getorderid(<?=$order_id; ?>)"><?=$payment_status; ?></a>  
                             
                                          <br> <br><a href="list-orders.php?id=<?=$order_id; ?>&delivery_id=<?=$rows_values['delivery_status'] ?>"><?=$delivery_status; ?></a>
                                          </td>
                                      
                                       <td><? if($delivery_boy_id !='0') { echo $driver_name ?><br><?=$vehicle_no ?><br><?=$mobile_no; ?> <br><?=$pincode; } else { echo "<span style='color:red;'>No Delivery Boy available</span>"; } ?></td> */ ?>
                                       
                                       <td>

                                   
                                <a href="view-quotation.php?id=<?=$row_id; ?>" class="btn btn-add btn-sm" ><i class="hvr-buzz-out fa fa-eye"></i> </a>

                                       </td>
                                       <!-- <td>

                                   
                              <a href="#" class="btn btn-add btn-sm" ><i class="glyphicon glyphicon-print"></i> </a>

                                       </td> -->
                                    </tr>
<? } ?>
                              </tbody></table></div>








                        <? } ?>

                        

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
<script>
    $(document).ready(function (){
    var table = $('#myTable').dataTable({
   "order": [[ 0, 'asc' ]]
   });    
  });
    </script>

   <?php
   
}

include 'template.php';

?>