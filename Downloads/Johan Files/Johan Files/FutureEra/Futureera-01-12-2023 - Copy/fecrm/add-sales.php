<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
if($_SESSION['user_type'] == 2 || $_SESSION['user_type'] == 3 ){   header('Location:list-sales.php'); }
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

  // $rows_MaxR = mysqli_fetch_object(mysqli_query($conn,"SHOW TABLE STATUS WHERE `Name` = 'orders'"));
  // if($rows_MaxR->Auto_increment > 0)
  // {
  //   $max_order_id = $rows_MaxR->Auto_increment;
  // }
  // else
  // {
  //   $max_order_id = 1000;
  // }
 
  // $purchase_order_id = 'FYG'.$max_order_id;

$NetTotalAmount = array_sum($total);
 $total_products = count($item_name);


    $Order_InsValues=mysqli_query($conn,"insert into service_sales set  cus_id = '$cus_id', service_detail = '$service_details', total_products = '$netqty', remarks = '$remarks', charges = '$charges', created_by=".$_SESSION['USER_ID'].", created_datetime = '$currentTime'");

$service_id = $conn->insert_id;
 
 $tot_count = 0;

for($i=0; $i<=count($item_name); $i++)
  {
    if($item_name[$i] !='')
    { 

      $tot_count = $tot_count +1;
      
      $product_id_value=addslashes($item_name[$i]);      
      $product_ID = $product_id_value;

       $rs_InsValues=mysqli_query($conn,"insert into service_products set service_id='$service_id', item_name='$product_ID', brand_name = '$brand_name[$i]',model_name = '$model_name[$i]', qty = '$qty[$i]', warranty_type = '$WarrantyType[$i]',service_type = '$ServiceType[$i]',company_name = '$CompanyName[$i]', created_datetime = '$currentTime'");

    }
  }
  if($Order_InsValues && $rs_InsValues)
  {
$msg = 'Order has been added successfully!!!';
    header('Location:list-sales.php?msg='.$msg);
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
$select_customer_id=mysqli_query($conn,"select * from  customer where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_customer_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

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

  </style>
   
       <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
       
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.3/js/bootstrap.min.js"></script>
    
   <body onLoad="getcategory(<?=$rcategory_id?>); getsubcategory(<?=$rcategory_id?>, <?=$category_id?>); ">
          <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>Add Service </h1>
                  <small>Manage Service</small>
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
                             <div class="form-group" style="display: block;margin-top:20px;">
                                  <a href="add-customer.php" class="submitbox btn btn-success" style="float: right;margin-right:30px;">New Customer +</a>
                                  
                              </div>
                            </div>
                            
                              <?php    if($msg !=''){ ?>
                            <div class=" alert alert-success alert-dismissible" role="alert">
                            
                                <strong> <?php echo $msg; ?></strong>

                        
                            </div><?php    } ?>

                              <?php    if($alert_msg !=''){ ?>
                            <div class="alert alert-danger alert-dismissible" role="alert">
                            
                                <strong> <?php echo $alert_msg; ?></strong>

                            </div><?php    } ?>
                         <? /*   <div class="col-sm-6" style="margin-bottom:20px;">

                              <div class="form-group" style="display: block;">
                                 <label>Select Customer</label><br>
                                 <select name="cus_id" id="cus_id" class="form-control "  style="width: 95%;" required>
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
                                 <label>Service Details</label><br>
                                 <textarea class="form-control" placeholder="service_details" id="service_details" name="service_details" style="width: 95%;"><? echo stripslashes($service_details);?></textarea>  
                              </div>
                               <div class="form-group" style="display: block;margin-top:20px;">
                                 <label>Remarks</label><br>
                                 <textarea class="form-control" placeholder="remarks" id="remarks" name="remarks" style="width: 95%;"><? echo stripslashes($remarks);?></textarea>  
                              </div>
                            
                            </div>
                           <div class="col-sm-6" style="margin-bottom:20px;">
                            <div class="form-check" style="padding: 6px 0px;">
                                 <label>Service Type</label><br>
                                 <label class="radio-inline">
                                 <input type="radio"  onclick="formChoice(0)"  name="service_type" value="0" <? if($service_type =='' || $service_type =='0' ) { echo 'checked'; } ?> >Inhouse</label>



                                 <label class="radio-inline"><input type="radio" onclick="formChoice(1)"  name="service_type"  value="1" <? if($service_type =='1' ) { echo 'checked'; } ?>>Outsourcing</label>
                               </div>
                                <div class="form-group" style="display: block;">

                                 <!-- <label>Company Name</label> -->

                  <select name="company_name" id="company_name" class="form-control" style="width: 95%;" >
                  <option value="">Select Company </option>
                  <? 
                   $sql=mysqli_query($conn,"select * from  service where status = '1' ORDER BY id asc"); 
                  while($row=mysqli_fetch_array($sql))
                 {
                  ?>
                  <option value="<?=$row['id']?>" ><? echo stripslashes($row['company_name']);?></option>
                  <?
                  }
                  ?>
                  </select>

                              </div>
                            
                              <div class="form-group" style="display: block;margin-top:20px;">
                                 <label>Notes</label><br>
                                 <textarea class="form-control" placeholder="Notes" id="description" name="description" style="width: 95%;"><? echo stripslashes($description);?></textarea>  
                              </div>
                            </div> */ ?>
                             <div class="col-sm-12" id="p_scents" style="margin-bottom:20px;">

                 <h5 class="list-title">Add Service</h5>
                            </div>
                             <div class="col-sm-3" style="margin-bottom:20px;"><div class="form-group" style="display: block;">
                                 <label>Select Item</label><br>
                                   <select name="rcategory_id[]" id="rcategory_id" class="form-control tx-md" onChange="getcategory(this.value,1);" style="width: 95%;" required>
                                
                  <option value="">Select Item</option>
                  <? 
                   $sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); 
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
                                 <label>Select Model</label><br>

               <span id="Subcategory_ID">
                    <select name="subcategory_id" id="subcategory_id" class="form-control" style="width: 95%;">
                      <option value="">Select Model</option>
                    </select>
                    </span>

                              </div></div>
                              <div class="col-sm-3" style="margin-bottom:25px;">
                                <div class="form-check" style="padding: 6px 0px;">
                                 <label>Warranty</label><br>
                                 <label class="radio-inline">
                                 <input type="radio"  name="warranty_type" id="warranty_type1" value="0" <? if($warranty_type =='' || $warranty_type =='0' ) { echo 'checked'; } ?>  >Warranty</label>



                                 <label class="radio-inline"><input type="radio"  id="warranty_type2" name="warranty_type"  value="1" <? if($warranty_type =='1' ) { echo 'checked'; } ?> >Out of Warranty</label>
                               </div></div>
                                <div class="col-sm-3" style="margin-bottom:20px;">
                                <div class="form-check" style="padding: 6px 0px;">
                                 <label>Service Type</label><br>
                                 <label class="radio-inline">
                                 <input type="radio"  onclick="showservice_company(0)"  id="service_type1" name="service_type" value="0" <? if($service_type =='' || $service_type =='0' ) { echo 'checked'; } ?> >Inhouse</label>

                                 <label class="radio-inline"><input type="radio" id="service_type2" onclick="showservice_company(1)"  name="service_type"  value="1" <? if($service_type =='1' ) { echo 'checked'; } ?>>Outsourcing</label>
                               </div></div>
<div class="col-sm-3" style="margin-bottom:20px;" id="service_company">
  <div class="form-group" style="display: block;">
    <label>Select Company</label><br>
                               <select name="company_name" id="company_name" class="form-control" style="width: 95%;" >
                  <option value="">Select Company </option>
                  <? 
                   $sql=mysqli_query($conn,"select * from  service where status = '1' ORDER BY id asc"); 
                  while($row=mysqli_fetch_array($sql))
                 {
                  ?>
                  <option value="<?=$row['company_name']?>" ><? echo stripslashes($row['company_name']);?></option>
                  <?
                  }
                  ?>
                  </select></div></div>

                             <div class="col-sm-3" style="margin-bottom:20px;"> <label></label><br><button id="btn-add" type="button" class="btn btn-primary" onclick="teee();">Add</button></div>
                          <!--  <select id="item" class="form-control "><option value="june">June</option><option value="july">july</option><option value="aug">aug</option><option value="sep">sep</option></select>
                               <select id="item" class="form-control "><option value="june">June</option><option value="july">july</option><option value="aug">aug</option><option value="sep">sep</option></select>
                                   <select id="item" class="form-control "><option value="june">June</option><option value="july">july</option><option value="aug">aug</option><option value="sep">sep</option></select> -->

 <div class="col-sm-12" style="margin-bottom:20px;">
<div class="table-responsive">
 <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th" style="width:15%;">Brand</th>
                                       <th class="list-table-th" style="width:15%;">Item type</th>
                                       <th class="list-table-th" style="width:15%;">Model</th>
                                        <th class="list-table-th" >Qty</th>
                                       <th class="list-table-th">Waranty Details</th>
                                        <th class="list-table-th">Service Details</th>
                                       
                                       <th class="list-table-th">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody id="form-placeholder">
                                </tbody></table></div></div>
                                <input type="hidden" id="netqty" name="netqty">

  <? /* <div class="col-sm-11"  style="margin-top:20px;">
    <div class="form-group" style="float: right;margin-right: 75px;">
        <labe><b>Net Total</b></labe><br><br>
        <input type="text" class="form-control tx-md" name="netamount" id="netamount1" placeholder="Net Amount" readonly="" />
      </div>
    </div> */ ?>

     <div class="col-sm-6" style="margin-bottom:20px;">
      <div class="form-group" style="display: block;margin-top:20px;">
                                 <label>Select Customer</label><br>
                                 <select name="cus_id" id="cus_id" class="form-control "  style="width: 95%;" required>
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
                                 <label>Service Details</label><br>
                                 <textarea class="form-control" placeholder="Service Details" id="service_details" name="service_details" style="width: 95%;"><? echo stripslashes($service_details);?></textarea>  
                              </div>
                              
     </div>
      <div class="col-sm-6" style="margin-bottom:20px;">

          <div class="form-group" style="display: block;margin-top:20px;">
                                 <label>Charges</label><br>
                                 <input type="text" class="form-control" id="charges" placeholder="charges" name="charges" value="<? echo $charges;?>" style="width: 95%;">
                              </div>
                               <div class="form-group" style="display: block;margin-top:20px;">
                                 <label>Remarks</label><br>
                                 <textarea class="form-control" placeholder="remarks" id="remarks" name="remarks" style="width: 95%;"><? echo stripslashes($remarks);?></textarea>  
                              </div>
      </div>
 <div class="col-sm-12"  style="margin-top:20px;">
              <div class="reset-button" align="center">
                              
                                 <!-- <a href="#" class="btn btn-success">Add</a> -->
                                 <input type="submit" name="Submit" class="submitbox btn btn-success" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
                              </div>  
                              </div>           
                           </form>

                        </div>
                     </div>
                  </div>
               </div>
              
            </section>
        
    <script>

function appendUserRow(id, user) {

   
   var rcategory_id =   $("#rcategory_id").val();
   var category_id =   $("#category_id").val();
   var subcategory_id =   $("#subcategory_id").val();
    var warranty_type =   $("#warranty_type").val();
    var service_type =   $("#service_type").val();

   if ($('[id="warranty_type1"]').is(':checked')){
      var warranty_type =  "Warranty";

   }if ($('[id="warranty_type2"]').is(':checked')){
    var warranty_type =  "Out Of Warranty";
   }

    if ($('[id="service_type1"]').is(':checked')){
      var service_type =  "In house";
      var sevice_companyy =   "";

   }if ($('[id="service_type2"]').is(':checked')){
    var service_type =  "Out Sourcing";
     var sevice_companyy =   $("#company_name").val();
      var sevice_companyys =   'Company name - '+sevice_companyy;
   }


            var html = "<tr id=\"opt-row." + id + "\" class=\"\">\n" +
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
                 "            <td>\n" +
                "                <input  required type=\"text\" class=\"form-control quattable1 Itemqty\" id=\"qty" + id + "\" name=\"qty[]\" placeholder=\"Qty\" onkeyup=\"getpri(this.value," +id+ ")\" >\n" +
                "            </td>\n" +
                "           <td >\n" +
                "               <label id=\"WarrantyTypes" + id + "\"></label>\n" +
                "            \n" +
                "                <input type=\"hidden\" id=\"WarrantyType" + id + "\" name=\"WarrantyType[]\" value=\"" +  "\" class=\"form-control quattable Itemgstamt\">\n" +  
                "            </td>\n" +
                "           <td >\n" +
                "               <label id=\"ServiceTypes" + id + "\"></label>\n" +
                "            \n" +
                "                <input type=\"hidden\" id=\"ServiceType" + id + "\" name=\"ServiceType[]\" value=\"" +  "\" class=\"form-control quattable ItemTotal\">\n" +  
                "            <br>\n" +
                "               <label id=\"CompanyNames" + id + "\"></label>\n" +
                "            \n" +
                "                <input type=\"hidden\" id=\"CompanyName" + id + "\" name=\"CompanyName[]\" value=\"" +  "\" class=\"form-control quattable ItemTotal\">\n" +  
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
            $('#model_name'+id).val(subcategory_id);
            $('#WarrantyTypes'+id).html(warranty_type);
            $('#WarrantyType'+id).val(warranty_type);
             $('#ServiceTypes'+id).html(service_type);
            $('#ServiceType'+id).val(service_type);
              $('#CompanyNames'+id).html(sevice_companyys);
            $('#CompanyName'+id).val(sevice_companyy);
             


     //        function rasss(id) {
  

     // $('#ttttt0').val('150');
     //  alert(id);
     //    }
        }

function delRow(id) {


            var element = document.getElementById("opt-row." + id);
            element.parentNode.removeChild(element);
             getpri();
        }



$(document).ready(function () {
            var count = 0;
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
   var gstamount = Math.round((GST / 100) * total);
    var TotalAmount = total + gstamount;
    $("#total"+cnt).val(TotalAmount);
    $("#totals"+cnt).html(TotalAmount);
      $("#gstamt"+cnt).val(gstamount);
    $("#gstamts"+cnt).html(gstamount);
    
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
     

      
      $('#netqty').val(qty);
      $('#netqtys').html(qty);
      $('#netprice').val(price);
      $('#netprices').html(price);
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
</script>

<script>

   
 document.getElementById("service_company").style.display = 'none'; 
    function showservice_company(val) {  
  document.getElementById("service_company").style.display = 'none';  

  if(val == '1'){
document.getElementById("service_company").style.display = 'revert'; 
  }
else{
  document.getElementById("service_company").style.display = 'none';  
}

}

  </script>

   <?php
   
}

include 'template.php';

?>
