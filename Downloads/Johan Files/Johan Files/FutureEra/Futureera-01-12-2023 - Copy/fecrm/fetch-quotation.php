<?
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];


$Type = $_POST['type'];
$cus_id = $_POST['cus_id'];
$OrdId = $_POST['OrdId'];
$bank_id = $_POST['bank_id'];
$contact_name = $_POST['contact_name'];
$prepared_by = $_POST['prepared_by'];
$terms_condition = $_POST['terms_condition'];
$netqty = $_POST['netqty'];
$netgstamt = $_POST['netgstamt'];
$netprice = $_POST['netprice'];
$nettotalamount = $_POST['nettotalamount'];
$netamount = $_POST['netamount'];
$gst_status = $_POST['gst_status'];
$total_status = $_POST['total_status'];

$order_in_for = $_POST['order_in_for'];
$payment_terms = $_POST['payment_terms'];
$delivery = $_POST['delivery'];
$freight_charges = $_POST['freight_charges'];
$quotation_validation = $_POST['quotation_validation'];
$description = $_POST['description'];
$item_name = $_POST['item_name'];
$brand_name = $_POST['brand_name'];
$model_name = $_POST['model_name'];
$desc_notes = $_POST['desc_notes'];
$desc_notes = addslashes($desc_notes);
$price = $_POST['price'];
$qty = $_POST['qty'];
$gst = $_POST['gst'];
$gstamt = $_POST['gstamt'];
$totalAmount = $_POST['totalAmount'];
$total = $_POST['total'];
$s_order = $_POST['s_order'];

$item_name = explode(',', $item_name);
$brand_name = explode(',', $brand_name);
$s_order = explode(',', $s_order);

$model_name = explode(',', $model_name);
$desc_notes = explode(',', $desc_notes);
$price = explode(',', $price);
$qty = explode(',', $qty);
$gst = explode(',', $gst);
$gstamt = explode(',', $gstamt);
$totalAmount = explode(',', $totalAmount);
$total = explode(',', $total);
if($gst_status == 'undefined'){
 $gst_status =0;   
}else{
   $gst_status =$gst_status;    
}
if($total_status == 'undefined'){
 $total_status =0;   
}else{
   $total_status =$total_status;    
}


date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d h:i:s');

if($Type == 0){
$rows_MaxR = mysqli_fetch_object(mysqli_query($conn,"SHOW TABLE STATUS WHERE `Name` = 'orders'"));
  if($rows_MaxR->Auto_increment > 0)
  {
    $max_order_id = $rows_MaxR->Auto_increment;
  }
  else
  {
    $max_order_id = 1000;
  }
 
  $purchase_order_id = 'FE'.$max_order_id;

$NetTotalAmount = array_sum($total);
 $total_products = count($item_name);

 $Order_InsValues=mysqli_query($conn,"insert into orders set purchase_order_id = '$purchase_order_id', cus_id = '$cus_id', prepared_by = '$prepared_by', bank_id = '$bank_id', contact_name = '$contact_name', total_products = '$netqty', gst_amount = '$netgstamt', terms_condition = '$terms_condition', order_in_for= '$order_in_for', payment_terms= '$payment_terms', delivery= '$delivery', freight_charges= '$freight_charges', quotation_validation= '$quotation_validation', netprice = '$netprice', total_price = '$nettotalamount', total_order_amount = '$netamount',gst_status='$gst_status', total_status='$total_status', quotation_status = '0' , description = '$description',created_by=".$_SESSION['USER_ID'].",created_datetime = '$currentTime'");
 //echo $terms_condition;

$order_id = $conn->insert_id;
 
 $tot_count = 0;


for($i=0; $i<count($item_name); $i++)
   {
    if($item_name[$i] !='')
    { 

      $tot_count = $tot_count +1;
      
      $product_id_value=addslashes($item_name[$i]);      
      $product_ID = $product_id_value;
      
  $rs_InsValues=mysqli_query($conn,"insert into ordered_products set order_id='$order_id', item_name='$product_ID', brand_name = '$brand_name[$i]', sorting_order = '$s_order[$i]', model_name = '$model_name[$i]',desc_notes='$desc_notes[$i]', product_amount = '$price[$i]', quantity = '$qty[$i]', gst = '$gst[$i]',gst_amount = '$gstamt[$i]', total_price = '$totalAmount[$i]', item_total_amount = '$total[$i]', created_datetime = '$currentTime'");


    }
  }

 
?>
<script>
document.getElementById("success_msg").style.display = 'block';
document.getElementById("addclick").style.display = 'none'; 

</script>

<? } ?>


<a class="submitbox btn btn-success" onclick="add_quotation(<? if($Type == 0) echo $order_id; else echo $Type; ?>);">Update Quotation</a>

<a class="btn btn-primary" href="export-file.php?id=<? if($Type == 0) echo $order_id; else echo $Type; ?>" target="_blank">View Quotation Pdf</a>


  <? if($Type != 0){ 

$update_Order_InsValues=mysqli_query($conn,"update orders set cus_id = '$cus_id', bank_id = '$bank_id', contact_name = '$contact_name', prepared_by = '$prepared_by', total_products = '$netqty', gst_amount = '$netgstamt', terms_condition='$terms_condition', order_in_for= '$order_in_for', payment_terms= '$payment_terms', delivery= '$delivery', freight_charges= '$freight_charges', quotation_validation= '$quotation_validation', netprice = '$netprice', total_price = '$nettotalamount', total_order_amount = '$netamount',total_status='$total_status', gst_status='$gst_status', description = '$description',modified_by=".$_SESSION['USER_ID'].", modified_datetime = '$currentTime' where id='$Type'");

if($update_Order_InsValues){

   $customer_DeleteValues = mysqli_query($conn,"delete from ordered_products where order_id = '$Type' ");

} 
if($customer_DeleteValues){

for($i=0; $i<count($item_name); $i++)
   {
    if($item_name[$i] !='')
    { 

      $tot_count = $tot_count +1;
      
      $product_id_value=addslashes($item_name[$i]);      
      $product_ID = $product_id_value;
      
  $rs_InsValues=mysqli_query($conn,"insert into ordered_products set order_id='$Type', item_name='$product_ID', brand_name = '$brand_name[$i]',sorting_order = '$s_order[$i]', model_name = '$model_name[$i]',desc_notes='$desc_notes[$i]', product_amount = '$price[$i]', quantity = '$qty[$i]', gst = '$gst[$i]', gst_amount = '$gstamt[$i]', total_price = '$totalAmount[$i]', item_total_amount = '$total[$i]', created_datetime = '$currentTime'");

    }
  }

}

?>

<script>
document.getElementById("update_msg").style.display = 'block';
document.getElementById("success_msg").style.display = 'none'; 

</script>

<?

}

?>


