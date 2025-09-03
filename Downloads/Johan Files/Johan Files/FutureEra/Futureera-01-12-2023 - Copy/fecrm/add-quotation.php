<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
if($_SESSION['user_type'] == 1 || $_SESSION['user_type'] == 3 ){   header('Location:list-quotation.php'); }
$ID=$_GET['id'];

$customer_name = addslashes($customer_name);
$mobile_number = addslashes($mobile_number);
$email = addslashes($email);
$contact_person = addslashes($contact_person);
$street_1 = addslashes($street_1);
$street_2 = addslashes($street_2);
$city = addslashes($city);
$state = addslashes($state);
$pincode = addslashes($pincode);

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d h:i:s');

if($Submit=='Add')
{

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


    $Order_InsValues=mysqli_query($conn,"insert into orders set purchase_order_id = '$purchase_order_id', cus_id = '$cus_id', bank_id = '$bank_id', contact_name = '$contact_name',terms_condition = '$terms_condition', total_products = '$netqty', gst_amount = '$netgstamt', netprice = '$netprice', total_price = '$nettotalamount', total_order_amount = '$netamount',gst_status='$gst_status',description = '$description',created_by='".$_SESSION['USER_ID']."',created_datetime = '$currentTime'"); 




$order_id = $conn->insert_id;
 
 $tot_count = 0;

for($i=0; $i<=count($item_name); $i++)
  {
    if($item_name[$i] !='')
    { 

      $tot_count = $tot_count +1;
      
      $product_id_value=addslashes($item_name[$i]);      
      $product_ID = $product_id_value;

       $rs_InsValues=mysqli_query($conn,"insert into ordered_products set order_id='$order_id', item_name='$product_ID', brand_name = '$brand_name[$i]',model_name = '$model_name[$i]',desc_notes='$desc_notes[$i]', product_amount = '$price[$i]', quantity = '$qty[$i]', gst_amount = '$gstamt[$i]',  desc_check='$desc_check',total_price = '$totalAmount[$i]', item_total_amount = '$total[$i]',created_by='".$_SESSION['USER_ID']."', created_datetime = '$currentTime'");

    }
  }
  
  if($Order_InsValues && $rs_InsValues)
  {
$msg = 'Order has been added successfully!!!';
    header('Location:list-quotation.php?msg='.$msg);
  }
  else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}

if($Submit=='Update')
{

   $update_customer=mysqli_query($conn,"update customer set customer_name = '$customer_name',mobile_number = '$mobile_number',email = '$email',contact_person = '$contact_person',street_1 = '$street_1',street_2 = '$street_2',city = '$city',state = '$state',pincode = '$pincode',status = '$status',modify_datetime = NOW() $img_subqry where id='$ID'");

      if($update_customer)
   {
      $msg = 'Customer updated Successfully';
      header('Location:add-customer.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}

if($act=='delete' && $id>0) 
{
    
    $customer_DeleteValues = mysqli_query($conn,"delete from customer where id = '$ID' ");
   if($customer_DeleteValues)
   {
      $alert_msg = 'Customer Details Deleted Successfully';
      header('Location:add-customer.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:add-customer.php?alert_msg='.$alert_msg);
   }

}
 
if($ID !='') {
$select_customer_id=mysqli_query($conn,"select * from  orders where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_customer_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}
  
$sel_values=mysqli_query($conn,"select * from ordered_products where 1=1 $subqry $subquery2 order by id desc ");

$subqy="select * from ordered_products where 1=1 $subqry $subquery2 order by id desc "; 
$total=mysqli_num_rows($sel_values);

?>
<style>
.table{
  border: 1px solid #e4e5e7;
  width: 100%;
    max-width: 100%;
    margin-bottom: 20px;
}
.table td{
  border-top: 1px solid #e4e5e7;
  padding: 8px;
    line-height: 1.42857143;
    vertical-align: top;
        border: 1px solid #ddd;
}
.table tr{
margin-left: 0;
  }
  .quattable{
    width: 125px !important;
  }
  .quattable1{
     width: 75px !important;
  }
.mt-3{
margin-top: 10px;
}
.dot-img {
    width: 20px;
}
.dot-td{
  text-align: center;
    /*vertical-align: middle !important;*/
  }
  </style>
   
       <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
       
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.3/js/bootstrap.min.js"></script>
    <script src="assets/bootstrap/js/jquery-3.6.0.min.js"></script>
    <script src="assets/bootstrap/js/jquery-ui.min.js"></script>

    <body onLoad="getcategory(<?=$rcategory_id?>); getsubcategory(<?=$rcategory_id?>, <?=$category_id?>);  ">
    
          <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>Add Quotation </h1>
                  <small>Manage Quotation</small>
               </div>
            </section>

           

            <!-- Main content -->

              <section class="content">
                
               <div class="row">
                  <!-- Form controls -->
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                       
                        <div class="panel-body">

                          <form action="#" method="post" enctype="multipart/form-data" class="form-inline" role="form" >
                           <div class="col-sm-12" style="margin-bottom:20px; ">
                            
                                  <a href="add-customer.php" class="submitbox btn btn-success" style="float: right;margin-right:30px;">New Customer +</a>
                            </div>
                            
                              <?php    if($msg !=''){ ?>
                            <div class=" alert alert-success alert-dismissible" role="alert">
                            
                                <strong> <?php echo $msg; ?></strong>

                        
                            </div><?php    } ?>
                            <div class="col-sm-12">
                            <div class=" alert alert-success alert-dismissible" id="success_msg" role="alert" style="display: none">
                            
                                <strong> <?php echo "Quotation has been added successfully!!!"; ?></strong>

                            </div>
                          </div>
                           <div class="col-sm-12"  >
                            <div class=" alert alert-success alert-dismissible" id="update_msg" role="alert" style="display: none">
                            
                                <strong> <?php echo "Quotation Updated successfully!!!"; ?></strong>

                            </div>
                          </div>

                              <?php    if($alert_msg !=''){ ?>
                            <div class="alert alert-danger alert-dismissible" role="alert">
                            
                                <strong> <?php echo $alert_msg; ?></strong>

                            </div><?php    } ?>
                            <div class="col-sm-6" style="margin-bottom:20px;">

                              <div class="form-group" style="display: block;">
                                 <label>Select Customer</label><br>
                                 <select name="cus_id" id="cus_id" class="form-control " onchange="getcontact(this.value)"  style="width: 95%;" required>
                  <option value="">Select Customer</option>
                  <? 
                   $sql=mysqli_query($conn,"select * from  customer where status = '1'"); 
                  while($row=mysqli_fetch_array($sql))
                 {
                  ?>
                  <option value="<?=$row['id']?>" <? if($row['id'] == $cus_id) { ?>selected<? } ?> ><? echo stripslashes($row['customer_name']);?></option>
                  <?
                  }
                  ?>
                  </select>
                              </div>
                              <div class="form-group" style="display: block;margin-top:20px;">
                                 <label>Contact Person Name</label><br>
                                 <input type="text" class="form-control" placeholder="Contact Person Name" id="contact_name" name="contact_name" value="<? echo stripslashes($contact_name);?>" style="width: 95%;">
                              </div>
                                
                            </div>
                           <div class="col-sm-6" style="margin-bottom:20px;">

                              <div class="form-group" style="display: block;">
                                 <label>Select Bank</label><br>
                                 <select name="bank_id" id="bank_id" class="form-control "  style="width: 95%;" required>
                  <option value="">Select Bank</option>
                  <? 
                   $sql=mysqli_query($conn,"select * from  bank where status = '1'"); 
                  while($row=mysqli_fetch_array($sql))
                 {
                  ?>
                  <option value="<?=$row['id']?>" <? if($row['id'] == $bank_id) { ?>selected<? } ?> ><? echo stripslashes($row['bank_name']);?></option>
                  <?
                  }
                  ?>
                  </select>
                              </div>
                              <div class="form-group" style="display: block;margin-top:20px;">
                                 <label>Subject</label><br>
                                 <textarea class="form-control" placeholder="Subject"  id="description" name="description" style="width: 95%;"><? echo stripslashes($description);?></textarea>  
                              </div>
                            </div>


                             <div class="col-sm-12" id="p_scents" style="margin-bottom:20px;">

                 <h5 class="list-title">Add Quotation</h5>
                            </div>
                             <div class="col-sm-2" style="margin-bottom:20px;"><div class="form-group" style="display: block;">
                                 <label>Select Item</label><br>
                                   <select name="rcategory_id[]" id="rcategory_id" class="form-control tx-md" onChange="getcategory(this.value,1);" style="width: 95%;" required>
                                
                  <option value="">Select Item</option>
                  <? 
                   $sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY cast(sorting_order as unsigned) ASC"); 
                  while($row=mysqli_fetch_array($sql))
                 {
                  ?>
                  <option value="<?=$row['category_name']?>" <? if($row['category_name'] == $rcategory_id) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
                  <?
                  }
                  ?>
                  </select></div></div>

                             <div class="col-sm-3" style="margin-bottom:20px;">  <div class="form-group" style="display: block;">
                                 <label>Select Brand</label><br>

                 <span id="Category_ID" >
              <select name="category_id" id="category_id" class="form-control" style="width: 95%;">
                <option value="">Select Brand</option>
              </select>
              </span>

                              </div></div>

                             <div class="col-sm-3" style="margin-bottom:20px;"><div class="form-group" style="display: block;">
                                 <label>Select Model</label>

               <span id="Subcategory_ID">
                    <select name="subcategory_id" id="subcategory_id" class="form-control" style="width: 95%;">
                      <option value="">Select Model</option>
                    </select>
                    </span>

                              </div></div>


                             <div class="col-sm-2" style="margin-bottom:20px;"><div class="form-group" style="display: block;">
                                 <label>Description</label>
                                 <textarea class="form-control" placeholder="Description"  id="desc_notes" name="desc_notes" style="width: 95%;"><? echo stripslashes($desc_notes);?></textarea> 
                              </div></div>
                               <div class="col-sm-1" style="margin-bottom:20px;"> <label>Remove Desc</label><br><input type="checkbox" value="1" name="desck_check"<?php if($desck_check=='1' || $desck_check=='')?>></div>
                             <div class="col-sm-1" style="margin-bottom:20px;"> <label></label><br><button id="btn-add" type="button" class="btn btn-primary" onclick="teee();">Add</button></div>
                             
                          <!--  <select id="item" class="form-control "><option value="june">June</option><option value="july">july</option><option value="aug">aug</option><option value="sep">sep</option></select>
                               <select id="item" class="form-control "><option value="june">June</option><option value="july">july</option><option value="aug">aug</option><option value="sep">sep</option></select>
                                   <select id="item" class="form-control "><option value="june">June</option><option value="july">july</option><option value="aug">aug</option><option value="sep">sep</option></select> -->

<? if($ID =='') { ?>
 <div class="col-sm-12" style="margin-bottom:20px;">
<div class="table-responsive">
 <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                 <thead>
                                    <tr class="info">
                                      <th class="list-table-th" style="width:4%;"></th>
                                       <th class="list-table-th" style="width:15%;">Brand</th>
                                       <th class="list-table-th" style="width:15%;">Item type</th>
                                       <th class="list-table-th" style="width:15%;">Model</th>

                                        <th class="list-table-th" style="width:15%;">Description</th>
                                        <th class="list-table-th">Price</th>
                                       <th class="list-table-th">No of Item(Qty)</th>
                                        <th class="list-table-th" style="width:12%;">Total Price</th>
                                       <th class="list-table-th">GST</th>
                                       <th class="list-table-th">GST Amount</th>
                                       <th class="list-table-th" style="width:10%;">Net Amount</th>
                                       <th class="list-table-th">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody id="form-placeholder" class="row_position" style="cursor: move;" >
                                </tbody><tr><td></td><td></td><td></td><td></td><td><!-- Rs.<label id="netprices">0</label> --><input type="hidden" id="netprice" name="netprice"><input type="checkbox" value="1" name="total_status" <?php if($total_status=='1'  ) echo "checked"; ?>><br>Hide Total</td><td><label id="netqtys">0</label><input type="hidden" id="netqty" name="netqty"></td><td>Rs.<label id="nettotalamounts">0</label><input type="hidden" id="nettotalamount" name="nettotalamount"></td><td></td><td>Rs.<label id="netgstamts">0</label><input type="hidden" id="netgstamt" name="netgstamt"></td><td>Rs.<label id="netamounts">0</label><input type="hidden" id="netamount" name="netamount"></td>
                                    <td><input type="checkbox" value="1" name="gst_status"<?php if($gst_status=='1' || $gst_status=='')?>><br>Hide GST</td></tr></table></div></div> <? }  else { ?>

    <div class="col-sm-12" style="margin-bottom:20px;">
<div class="table-responsive">
 <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th" style="width:4%;"></th>
                                       <th class="list-table-th" style="width:15%;">Brand</th>
                                       <th class="list-table-th" style="width:15%;">Item type</th>
                                       <th class="list-table-th" style="width:15%;">Model</th>

                                        <th class="list-table-th" style="width:15%;">Description</th>
                                        <th class="list-table-th">Price</th>
                                       <th class="list-table-th">No of Item(Qty)</th>
                                        <th class="list-table-th" style="width:12%;">Total Price</th>
                                       <th class="list-table-th">GST</th>
                                       <th class="list-table-th">GST Amount</th>
                                       <th class="list-table-th" style="width:10%;">Net Amount</th>
                                       <th class="list-table-th">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody id="form-placeholder" class="row_position" style="cursor: move;">
                                   <? 
                   $sql=mysqli_query($conn,"select * from  ordered_products where order_id = '$ID' ORDER BY cast(sorting_order as unsigned) ASC "); 
                 $cnt=0;
                 $RowCount=mysqli_num_rows($sql);
                  while($row=mysqli_fetch_array($sql))
                 {
                  $cnt=$cnt+1;
                  ?>
                  
                  <tr id="sho<?=$cnt; ?>" >
                    <td class="dot-td">
                      <input type="hidden" id="setssho<?=$cnt; ?>" name="s_order[]" value="<?=$cnt; ?>">
                      <img src="assets/dist/img/dots.png" class="dot-img">
                      </td>
           <td>
               <label id="brand<?=$cnt; ?>"><?=$row['brand_name']; ?></label>
            
                <input type="hidden" id="brand_name<?=$cnt; ?>" name="brand_name[]" value="<?=$row['brand_name']; ?>">
            </td>
           <td>
               <label id="item<?=$cnt; ?>"><?=$row['item_name']; ?></label>
            
                <input type="hidden" id="item_name<?=$cnt; ?>" name="item_name[]" value="<?=$row['item_name']; ?>">
            </td>
           <td>
               <label id="model<?=$cnt; ?>"><?=$row['model_name']; ?></label>
            
                <input type="hidden" id="model_name<?=$cnt; ?>" name="model_name[]" value="<?=$row['model_name']; ?>">
            </td>
           <td>
               <label id="desc<?=$cnt; ?>"><?=$row['desc_notes']; ?></label>
            
                <input type="hidden" id="desc_notes<?=$cnt; ?>" name="desc_notes[]" value="<?=$row['desc_notes']; ?>">
            </td>
            <td>
                <input required="" type="text" class="form-control quattable Itemprice" id="price<?=$cnt; ?>" name="price[]" placeholder="Price" value="<?=$row['product_amount']; ?>" onkeyup="getpri(this.value,<?=$cnt; ?>)">
            </td>
            <td>
                <input required="" type="text" class="form-control quattable1 Itemqty" id="qty<?=$cnt; ?>" name="qty[]" placeholder="Qty" value="<?=$row['quantity']; ?>" onkeyup="getpri(this.value,<?=$cnt; ?>)">
            </td>
           <td>
               Rs.<label id="totalsAmount<?=$cnt; ?>"><?=$row['total_price']; ?></label>
            
                <input type="hidden" id="totalAmount<?=$cnt; ?>" name="totalAmount[]" value="<?=$row['total_price']; ?>" class="form-control quattable ItemTotalAmount">
            </td>
            <td>
                <select required="" type="text" class="form-control quattable1" id="gst<?=$cnt; ?>" name="gst[]" onchange="getpri(this.value,<?=$cnt; ?>)"><option value="0" <? if($row['gst'] == 0){ echo "selected"; } ?>>0%</option><option value="5" <? if($row['gst'] == 5){ echo "selected"; } ?>>5%</option><option value="12" <? if($row['gst'] == 12){ echo "selected"; } ?>>12%</option><option value="18" <? if($row['gst'] == 18){ echo "selected"; } ?>>18%</option><option value="28" <? if($row['gst'] == 28){ echo "selected"; } ?>>28%</option></select>
            </td>
           <td>
               Rs.<label id="gstamts<?=$cnt; ?>"><?=$row['gst_amount']; ?></label>
            
                <input type="hidden" id="gstamt<?=$cnt; ?>" name="gstamt[]" value="<?=$row['gst_amount']; ?>" class="form-control quattable Itemgstamt">
            </td>
           <td>
               <label id="totals<?=$cnt; ?>"><?=$row['item_total_amount']; ?></label>
            
                <input type="hidden" id="total<?=$cnt; ?>" name="total[]" value="<?=$row['item_total_amount']; ?>" class="form-control quattable ItemTotal">
            </td>
            <td>
             <button type="button" onclick="delRow(<?=$cnt; ?>)" class="btn btn-danger">Remove</button>
            </td>
        </tr><? } ?>
                                </tbody><tr><td></td><td></td><td></td><td></td><td><!-- Rs.<label id="netprices">0</label> --><input type="hidden" id="netprice" name="netprice" value="<? echo $netprice; ?>"><input type="checkbox" value="1" name="total_status" <?php if($total_status=='1'  ) echo "checked"; ?>><br>Hide Total</td><td><label id="netqtys"><?=$total_products; ?></label><input type="hidden" id="netqty" name="netqty" value="<?=$total_products; ?>"></td><td>Rs.<label id="nettotalamounts"><?=$total_price; ?></label><input type="hidden" id="nettotalamount" name="nettotalamount" value="<?=$total_price; ?>"></td><td></td><td>Rs.<label id="netgstamts"><?=$gst_amount; ?></label><input type="hidden" id="netgstamt" name="netgstamt" value="<?=$gst_amount; ?>"></td><td>Rs.<label id="netamounts"><?=$total_order_amount; ?></label><input type="hidden" id="netamount" name="netamount" value="<?=$total_order_amount; ?>"></td>
                                    <td><input type="checkbox" value="1" name="gst_status"<?php if($gst_status=='1'  ) echo "checked"; ?>><br>Hide GST</td></tr></table></div></div>

                                  <? } ?>


                                  
                <div class="col-lg-12">
                        <div class="row" style="display: block;margin-bottom:20px;">
                          <div class="col-lg-6">
                                 <label>Prepared By</label><br>
                                 <input type="text" class="form-control" placeholder="Prepared By" id="prepared_by" name="prepared_by" value="<? echo stripslashes($prepared_by);?>" style="width: 95%;">
                                 </div>
                                 <div class="col-lg-6">
                               <label for="order_in_for" class="form-label">Order In Favour</label>
                               <input type="text" class="form-control " placeholder="Order In Favour" id="order_in_for" name="order_in_for" value="<?=$order_in_for; ?>" style="width: 95%;"></div>
                              </div>
                              <h5 class="list-title">Terms & Condition</h5>
                          <div class="row">
                              
                               <!-- <textarea id="ckplot2" name="terms_condition" ><?=($terms_condition)?></textarea> -->
                               <div class="col-lg-6">
                               <label for="payment_terms" class="form-label mt-3">Payment Terms</label>
                               <input type="text" class="form-control " placeholder="Payment Terms" id="payment_terms" name="payment_terms" value="<?=$payment_terms; ?>" style="width: 95%;">
                               </div><div class="col-lg-6">
                               <label for="delivery" class="form-label mt-3">Delivery</label>
                               <input type="text" class="form-control " placeholder="Delivery" id="delivery" name="delivery" value="<?=$delivery; ?>" style="width: 95%;"></div><div class="col-lg-6">
                               <label for="freight_charges" class="form-label mt-3">Freight Charges</label>
                               <input type="text" class="form-control " placeholder="Freight Charges" id="freight_charges" name="freight_charges" value="<?=$freight_charges; ?>" style="width: 95%;"></div><div class="col-lg-6">
                               <label for="quotation_validation" class="form-label mt-3">Quotation Validation</label>
                               <input type="text" class="form-control " placeholder="Quotation Validation" id="quotation_validation" name="quotation_validation" value="<?=$quotation_validation; ?>" style="width: 95%;">
                             </div>
                           </div>
                           <? // } ?>
                       </div>

  <? /* <div class="col-sm-11"  style="margin-top:20px;">
    <div class="form-group" style="float: right;margin-right: 75px;">
        <labe><b>Net Total</b></labe><br><br>
        <input type="text" class="form-control tx-md" name="netamount" id="netamount1" placeholder="Net Amount" readonly="" />
      </div>
    </div> */ ?>



 <div class="col-sm-12"  style="margin-top:20px;">
              <div class="reset-button" align="center">
                              
                                 <!-- <a href="#" class="btn btn-success">Add</a> -->
                             <? /*    <input type="submit" name="Submit" class="submitbox btn btn-success" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" > */ ?>
                                 <div id="output">
                                  <? if($ID =='') { ?>
<a class="submitbox btn btn-success" onclick="add_quotation(0);" id="addclick" >Save Quotation</a> <? } else { ?>
                                 <a class="submitbox btn btn-success" onclick="add_quotation(<?=$ID; ?>);">Update Quotation</a>

<a class="btn btn-primary" href="export-file.php?id=<?=$ID; ?>" target="_blank">View Quotation Pdf</a> <? } ?>
</div>
                              </div>  
                              </div>
                             
                                         
                           </form>
                            <form name="form2" action="export-file.php" method="post" target="_blank">
                            
                            <div class="col-sm-4"  style="margin-top:20px;">
              <div class="reset-button" align="center">
                              
                         
                                 
                              </div>  
                              </div>
                          </form>

                        </div>
                     </div>
                  </div>
               </div>
               
              
            </section>
        <div id="outss"></div>
        <script type="text/javascript">



    $(".row_position").sortable({
        delay: 150,
        stop: function() {

            var selectedData = new Array();
            $(".row_position>tr").each(function() {
                selectedData.push($(this).attr("id"));
            });
            updateOrder(selectedData);
        }
    });

    function updateOrder(aData) {
        $.ajax({
            url: 'ajaxPost.php',
            type: 'POST',
            data: {
                allData : aData
            },
            success: function(result) {

              $("#outss").html(result);
            }
        });
    }

</script>
    <script>


function appendUserRow(id, user) {

   var rcategory_id =   $("#rcategory_id").val();
   var category_id =   $("#category_id").val();
   var subcategory_id =   $("#subcategory_id").val();
const desck_check = $('input[name=desck_check]:checked').val();

if(desck_check != 1){
var desc_notes = $("#desc_notes").val();
var desc_notes = desc_notes.replaceAll("," , "_");
} else {
 var desc_notes=''; 
}


            var html = "<tr id=\"sho" + id + "\" class=\"\">\n" +
                "           <td  class=\"dot-td\">\n" +
                "                <input type=\"hidden\" id=\"setssho" + id + "\" name=\"s_order[]\" value=\""+ id +"\">\n" +  
                "                 <img src=\"assets/dist/img/dots.png\" class=\"dot-img\"> \n" + 
                "            </td>\n" +
                "           <td >\n" +
                "               <label id=\"brand" + id + "\"></label>\n" +
                "            \n" +
                "                <input type=\"hidden\" id=\"brand_name" + id + "\" name=\"brand_name[]\" value=\"" +  "\">\n" +  
                "            </td>\n" +
                "           <td >\n" +
                "               <label id=\"item" + id + "\"></label>\n" +
                "            \n" +
                "                <input type=\"hidden\" id=\"item_name" + id + "\" name=\"item_name[]\" value=\"" +  "\">\n" +  
                "            </td>\n" +
                "           <td >\n" +
                "               <label id=\"model" + id + "\" ></label>\n" +
                "            \n" +
                "                <input type=\"hidden\" id=\"model_name" + id + "\" name=\"model_name[]\" value=\"" +  "\">\n" +  
                "            </td>\n" +
                "           <td >\n" +
                "               <label id=\"desc" + id + "\" ></label>\n" +
                "            \n" +
                "                <input type=\"hidden\" id=\"desc_notes" + id + "\" name=\"desc_notes[]\" value=\"" +  "\">\n" +  
                "            </td>\n" +

                 "            <td>\n" +
                "                <input  required type=\"text\" class=\"form-control quattable Itemprice\" id=\"price" + id + "\" name=\"price[]\" placeholder=\"Price\"  onkeyup=\"getpri(this.value," +id+ ")\" >\n" +
                "            </td>\n" +
                 "            <td>\n" +
                "                <input  required type=\"text\" class=\"form-control quattable1 Itemqty\" id=\"qty" + id + "\" name=\"qty[]\" placeholder=\"Qty\"  onkeyup=\"getpri(this.value," +id+ ")\" >\n" +
                "            </td>\n" +
                "           <td >\n" +
                "               Rs.<label id=\"totalsAmount" + id + "\"></label>\n" +
                "            \n" +
                "                <input type=\"hidden\" id=\"totalAmount" + id + "\" name=\"totalAmount[]\" value=\"" +  "\" class=\"form-control quattable ItemTotalAmount\">\n" +  
                "            </td>\n" +
                 "            <td>\n" +
                "                <select required type=\"text\" class=\"form-control quattable1\" id=\"gst" + id + "\" name=\"gst[]\"  onchange=\"getpri(this.value," +id+ ")\" ><option value=\"" + 0 +  "\">0%</option><option value=\"" + 5 +  "\">5%</option><option value=\"" + 12 +  "\">12%</option><option value=\"" + 18 +  "\">18%</option><option value=\"" + 28 +  "\">28%</option></select>\n" +
                "            </td>\n" +
                "           <td >\n" +
                "               Rs.<label id=\"gstamts" + id + "\"></label>\n" +
                "            \n" +
                "                <input type=\"hidden\" id=\"gstamt" + id + "\" name=\"gstamt[]\" value=\"" +  "\" class=\"form-control quattable Itemgstamt\">\n" +  
                "            </td>\n" +
                "           <td >\n" +
                "               <label id=\"totals" + id + "\"></label>\n" +
                "            \n" +
                "                <input type=\"hidden\" id=\"total" + id + "\" name=\"total[]\" value=\"" +  "\" class=\"form-control quattable ItemTotal\">\n" +  
                "            </td>\n" +
                  "            <td>\n" +
                "             <button type=\"button\" onclick=\"delRow(" + id + ")\" class=\"btn btn-danger\">Remove</button>\n" +
                 "            </td>\n" +
                "        </tr>";
            $("#form-placeholder").append(html);
     
            $('#brand'+id).html(category_id);
            $('#brand_name'+id).val(category_id);
            $('#item'+id).html(rcategory_id);
            $('#item_name'+id).val(rcategory_id);
            $('#model'+id).html(subcategory_id);
            $('#model_name'+id).val(subcategory_id);
            $('#desc'+id).html(desc_notes);
            $('#desc_notes'+id).val(desc_notes);
             
           

     //        function rasss(id) {
  

     // $('#ttttt0').val('150');
     //  alert(id);
     //    }
        }

function delRow(id) {


            var element = document.getElementById("sho" + id);
            element.parentNode.removeChild(element);
             getpri();
        }



$(document).ready(function () {
  <? if($ID =='') { ?>

            var count = 1; <? }  else { ?>
              var count = <?=$RowCount; ?>+1; 
            
            <? } ?>
$("#btn-add").click(function () {
                appendUserRow(count++, {
                    type: "",
                    name: "",
                    email: "",
                    no: ""
                })
            });
});


   </script> 
  
<? /*<script>
var scntDiv = $("#frm_scents");
var i = $("#p_scents").length + 1;

$(function() {
  $("#addScnt").click(function() {
    $(
      '<div class="col-sm-12" id="p_scents" style="margin-bottom:20px;"> <div class="form-group"><select name="rcategory_id[]" id="rcategory_id'+i+'" class="form-control tx-md" onchange="getcategory(this.value,'+i+');"><option value="">Select Item</option><?$sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc");while($row=mysqli_fetch_array($sql)){ ?> <option value="<?=$row['id']?>" <? if($row['id'] == $rcategory_id) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option><? } ?></select></div> <div class="form-group"> <div id="Category_ID'+i+'"> <select class="form-control tx-md" id="Field_Type" onchange="fun(this.value,0);"> <option>Select Brand</option></select></div></div> <div class="form-group"><div id="Subcategory_ID'+i+'"> <select class="form-control tx-md" id="Field_Type" ><option>Select Model</option></select></div></div> <div class="form-group"> <input type="text" class="form-control tx-md" id="price' +i +'" name="price[]" placeholder="Price" onkeyup="getprice(this.value,'+i+')"/></div><div class="form-group"> <input type="text" class="form-control tx-md" id="qty' +i +'" name="qty[]" value="1" placeholder="Qty" onkeyup="getprice(this.value,'+i+')" /></div> <div class="form-group"> <select class="form-control tx-md" id="gst'+i+'" name="gst[]" onchange="getprice(this.value,'+i+');"><option value="0">0%</option><option value="5">5% </option><option value="12">12%</option><option value="18">18% </option><option value="28">28% </option></select></div> <div class="form-group"> <input type="text" class="form-control tx-md ItemTotal" id="total' +i +'" name="total[]" placeholder="Total" readonly/></div><a href="#" id="remScnt" onclick="removeCont(this);"><i class="fa fa-minus-circle" aria-hidden="true"></i> Remove</a></div>'
    ).appendTo(scntDiv);
    i++;
    return false;
  });
});

function removeCont(_this) {
  if (i > 1) {
    $(_this).parent().remove();
    i--;
  }
  getprice();

}

function fun(val) {

 var amount =   $("#amount").val();
 alert(val);
}
</script> */ ?>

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
 function getcategory(rcategory_id,cnt) {   
    // alert(rcategory_id);
    var strURL="fetch-category-array.php?rcategory_id="+rcategory_id+"&cnt="+cnt+"&callsubcatfunction=1&category_id=<?=$CategoryId?>";
      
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

    function getsubcategory(rcategory_id, category_id,cnt) {    
     // alert(category_id);
    var strURL="fetch-subcategory-array.php?rcategory_id="+rcategory_id+"&category_id="+category_id+"&cnt="+cnt+"&subcategory_id=<?=$subcategory_id?>";
      
    var req = getXMLHTTP();
    
    if (req) {
      
      req.onreadystatechange = function() {
        if (req.readyState == 4) {
          // only if "OK"
          if (req.status == 200) {            
            document.getElementById('Subcategory_ID').innerHTML=req.responseText;   
            
          } else {
            alert("There was a problem while using XMLHTTP:\n" + req.statusText);
          }
        }       
      }     
      req.open("GET", strURL, true);
      req.send(null);
    }   
  }

function getprice(val,cnt){
    

   var price =   $("#price"+cnt).val();
   var qty =   $("#qty"+cnt).val();
   var total = price * qty;
   var GST =   $("#gst"+cnt).val();
  
    var gstamount = Math.round((GST / 100) * total);
   var TotalAmount = total + gstamount;
    
   // alert(total);
  $("#total"+cnt).val(TotalAmount);

      var sum = 0;
      $('.ItemTotal').each(function() {
      console.log(!(isNaN($(this).val())))
      if((!(isNaN($(this).val()))) && $(this).val())
      {              
      sum = sum + parseFloat($(this).val()); 
      }
      });
      $('#netamount1').val(sum);
    
}

function getpri(val,cnt) {
  var price =   $("#price"+cnt).val();
   var qty =   $("#qty"+cnt).val();
    var GST =   $("#gst"+cnt).val();
   var total = price * qty;
   var gstamount =(GST / 100) * total;
    var TotalAmount = total + gstamount;
    $("#total"+cnt).val(TotalAmount.toFixed(2));
    $("#totals"+cnt).html(TotalAmount.toFixed(2));
     $("#totalAmount"+cnt).val(total.toFixed(2));
    $("#totalsAmount"+cnt).html(total.toFixed(2));
      $("#gstamt"+cnt).val(gstamount.toFixed(2));
    $("#gstamts"+cnt).html(gstamount.toFixed(2));
    
   var sum = 0;
      $('.ItemTotal').each(function() {
      console.log(!(isNaN($(this).val())))
      if((!(isNaN($(this).val()))) && $(this).val())
      {              
      sum = sum + parseFloat($(this).val()); 
      }
      });

       var qty = 0;
      $('.Itemqty').each(function() {
      console.log(!(isNaN($(this).val())))
      if((!(isNaN($(this).val()))) && $(this).val())
      {              
      qty = qty + parseFloat($(this).val()); 
      }
      });

      var gstamt = 0;
      $('.Itemgstamt').each(function() {
      console.log(!(isNaN($(this).val())))
      if((!(isNaN($(this).val()))) && $(this).val())
      {              
      gstamt = gstamt + parseFloat($(this).val()); 
      }
      });
      var price = 0;
      $('.Itemprice').each(function() {
      console.log(!(isNaN($(this).val())))
      if((!(isNaN($(this).val()))) && $(this).val())
      {              
      price = price + parseFloat($(this).val()); 
      }
      });

       var total_amount = 0;
      $('.ItemTotalAmount').each(function() {
      console.log(!(isNaN($(this).val())))
      if((!(isNaN($(this).val()))) && $(this).val())
      {              
      total_amount = total_amount + parseFloat($(this).val()); 
      }
      });
     
      $('#netqty').val(qty);
      $('#netqtys').html(qty);
      $('#netprice').val(price);
      $('#netprices').html(price);
      $('#nettotalamount').val(total_amount);
      $('#nettotalamounts').html(total_amount);
      $('#netgstamt').val(gstamt);
      $('#netgstamts').html(gstamt);
      $('#netamount').val(sum);
      $('#netamounts').html(sum);
     
// alert(gstamount);
}

// function gettotalgst(val,cnt){

// var total =   $("#total"+cnt).val();
// var GST =   $("#gst"+cnt).val();
// var totalgst = (total * GST) / 100;

// alert(totalgst);

// }
function add_quotation(val){

var cus_id = $("#cus_id").val(); 
var bank_id = $("#bank_id").val(); 
var contact_name = $("#contact_name").val();
var prepared_by = $("#prepared_by").val();
var ckplot2 = $("#ckplot2").val();
// var terms_condition = CKEDITOR.instances.ckplot2.getData();
//alert(terms_condition);
var netqty = $("#netqty").val(); 
var netgstamt = $("#netgstamt").val(); 
var netprice = $("#netprice").val(); 
var OrdId = $("#OrdId").val(); 
var nettotalamount = $("#nettotalamount").val();   
var netamount = $("#netamount").val(); 
var order_in_for = $("#order_in_for").val(); 
var payment_terms = $("#payment_terms").val();
var delivery = $("#delivery").val();
var freight_charges = $("#freight_charges").val();
var quotation_validation = $("#quotation_validation").val();
const total_status = $('input[name=total_status]:checked').val();
const gst_status = $('input[name=gst_status]:checked').val();
const desc_check = $('input[name=desc_check]:checked').val();
var description = $("#description").val(); 
var item_name = [];
var brand_name = [];
var s_order = [];
var model_name = [];
var desc_notes = [];
var price = [];
var qty = [];
var gst = [];
var gstamt = [];
var totalAmount = [];
var total = [];
$('input[name="item_name[]"]').each( function() {
        item_name.push(this.value);
    });
$('input[name="brand_name[]"]').each( function() {
        brand_name.push(this.value);
    });
$('input[name="s_order[]"]').each( function() {
        s_order.push(this.value);
    });
$('input[name="model_name[]"]').each( function() {
        model_name.push(this.value);
    });
$('input[name="desc_notes[]"]').each( function() {
        desc_notes.push(this.value);
    });
$('input[name="price[]"]').each( function() {
        price.push(this.value);
    });
$('input[name="qty[]"]').each( function() {
        qty.push(this.value);
    });
$('select[name="gst[]"]').each( function() {
        gst.push(this.value);
    });
$('input[name="gstamt[]"]').each( function() {
        gstamt.push(this.value);
    });
$('input[name="totalAmount[]"]').each( function() {
        totalAmount.push(this.value);
    });
$('input[name="total[]"]').each( function() {
        total.push(this.value);
    });
   $.ajax({
     url: "fetch-quotation.php", 
     type: "POST",
     data: "type="+val+"&cus_id="+cus_id+"&bank_id="+bank_id+"&contact_name="+contact_name+"&order_in_for="+order_in_for+"&payment_terms="+payment_terms+"&delivery="+delivery+"&freight_charges="+freight_charges+"&quotation_validation="+quotation_validation+"&netqty="+netqty+"&netgstamt="+netgstamt+"&netprice="+netprice+"&nettotalamount="+nettotalamount+"&prepared_by="+prepared_by+"&netamount="+netamount+"&total_status="+total_status+"&gst_status="+gst_status+"&desc_check="+desc_check+"&description="+description+"&item_name="+item_name+"&brand_name="+brand_name+"&s_order="+s_order+"&model_name="+model_name+"&desc_notes="+desc_notes+"&price="+price+"&qty="+qty+"&gst="+gst+"&gstamt="+gstamt+"&totalAmount="+totalAmount+"&total="+total+"&act=ChkProductExist",
     success: function(result){

       $("#output").html(result);
  }});
}
</script>
<script>
function getcontact(val){


$.ajax({
     url: "ajax-get-customer1.php", 
     type: "POST",
     data: "cus_id="+val,
     success: function(result){

       $("#contact_name").val(result);
  }});
  }


  </script>
  <script>
function getdescription(val){

// alert(val);
$.ajax({
     url: "ajax-get-description.php", 
     type: "POST",
     data: "model_name="+val,
     success: function(result){

       $("#desc_notes").val(result);
  }});
  }


  </script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js" ></script>
    <script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
    <script>

CKEDITOR.replace("ckplot");
CKEDITOR.instances["ckplot"].setData()
    </script>
    <script>

CKEDITOR.replace("ckplot1");
CKEDITOR.instances["ckplot1"].setData()
    </script>
        <script>

CKEDITOR.replace("ckplot2");
CKEDITOR.instances["ckplot2"].setData()
    </script>
   <?php
   
}

include 'template.php';

?>
