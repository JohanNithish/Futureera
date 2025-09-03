<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
// $ServStatus=$_GET['Service'];
if($Submit=='Submit')
{

if($rcategory_id !=''){
$select_menu=mysqli_query($conn,"select * from  category where id='$rcategory_id' ");
$row=mysqli_fetch_array($select_menu);

$menu_name =stripslashes($row['category_name']);

$subqry = "and item_name ='$menu_name' ";

}

if($category_id !=''){
$select_category_name=mysqli_query($conn,"select * from  subcategory where id='$category_id' ");
$row_cate_name=mysqli_fetch_array($select_category_name);

$CategoryName =stripslashes($row_cate_name['category_name']);

$subqry .= "and brand_name ='$CategoryName' ";
 }

 if($subcategory_id !=''){
$select_sub_category_name=mysqli_query($conn,"select * from  subcategory where id='$subcategory_id' ");
$row_sub_cate_name=mysqli_fetch_array($select_sub_category_name);

$sub_CategoryName =stripslashes($row_sub_cate_name['category_name']);

$subqry .= "and model_name ='$sub_CategoryName' ";
 }



// if($rcategory_id !='' && $category_id = '' && $subcategory_id = '' ){

// $subqry=".$rcategory_id";
// }

if($fromDate !='' && $endDate !='')
  {
  
    $subquery2 =" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."')";
  }
  if($rcategory_id !='')
  {
  
    
  }
}

  
$sel_values=mysqli_query($conn,"select * from ordered_products where 1=1 $subqry $subquery2 order by id desc ");

$subqy="select * from ordered_products where 1=1 $subqry $subquery2 order by id desc "; 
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

</script>
   <body onLoad="getcategory(<?=$rcategory_id?>); getsubcategory(<?=$rcategory_id?>, <?=$category_id?>);">
            <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>Product report</h1>
                 <a href=""> <small></small></a>
               </div>
            </section>
            <!-- Main content -->
<form action="#" method="post" enctype="multipart/form-data" name="form1">

    <div class="col-sm-2" style="padding :25px 0px 13px 30px;">
     
                  <select name="rcategory_id" id="rcategory_id" class="form-control" onChange="getcategory(this.value);" >
                  <option value="">Select Item</option>
                  <? 
                   $sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); 
                  while($row=mysqli_fetch_array($sql))
                 {
                  ?>
                  <option value="<?=$row['id']?>" <? if($row['id'] == $rcategory_id) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
                  <?
                  }
                  ?>
                  </select>
                              </div>
<div class="col-sm-2" style="padding :25px 0px 13px 30px;">

                               <div class="form-group">
                           
                 <span id="Category_ID" >
              <select name="category_id" id="category_id" class="form-control" >
                <option value="">Select Brand</option>
              </select>
              </span>

                              </div></div>
<div class="col-sm-2" style="padding :25px 0px 13px 30px;">
                                <div class="form-group">
                            

                <span id="Subcategory_ID">
                    <select name="subcategory_id" id="subcategory_id" class="form-control" >
                      <option value="">Select Model</option>
                    </select>
                    </span>

                              </div></div>
                            <?   $sel_values=mysqli_query($conn,"select * from ordered_products where 1=1 $subqry $subquery2 order by id desc "); ?>
                             
                           <div class="col-md-4" style="padding :25 0px 13px 30px;">
                    <div class="form-group">

                     <label> From Date</label>
                      <input type='date' class='dateFilter' value='<?php if(isset($_POST['fromDate'])) echo $_POST['fromDate']; ?>' name='fromDate'><br>

<label>To Date</label><br>
      <input type='date' class='dateFilter' value='<?php if(isset($_POST['endDate'])) echo $_POST['endDate']; ?>' name='endDate'>
                     
                    </div>
                  </div>
                  <div class="col-sm-2"  style="padding :25px 0px 13px 30px;">
             <input type="submit" class="submitbox btn btn-success" name="Submit" value="Submit"></div>
             <div class="col-md-12" style="padding :19px 0px 13px 30px;">


<div class="col-md-4">

<label>From Date : <? if($fromDate !='') { echo date('d-M-Y ', strtotime($fromDate)); } else { echo "All"; } ?></label>
</div>
<div class="col-md-4">
<label>To Date : <? if($endDate !='') { echo date('d-M-Y ', strtotime($endDate)); } else { echo "All"; }?></label>
</div>
   
       <div class="col-md-4">

<label>Total : <?=mysqli_num_rows($sel_values); ?></label>
</div>
            </div>
         </form>

         <div class="col-md-3 col-sm-4 col-xs-12" style="padding :25px 0px 13px 30px;float: right" >
            <?  if($total>0) {  ?>
              <form name="form2" action="export-product-report.php" method="post" target="_blank">
                <input type="hidden" name="q" id="q" value="<? echo $subqy; ?>">
                 <input type="hidden" name="m" id="m" value="<? echo $subqyfirstrow; ?>">
                            
                <input type="hidden" name="report_type" id="report_type" value="<? echo $SREPORTTYPE; ?>">
                <input type="hidden" name="fromDate" id="fromDate" value="<? echo $fromDate; ?>">
                <input type="hidden" name="endDate" id="endDate" value="<? echo $endDate; ?>">
                <input type="hidden" name="sdate" id="sdate" value="<? echo $SDATE; ?>">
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
                     <th class="list-table-th">Date</th>
                   <th class="list-table-th">Item Name</th>
                   <th class="list-table-th">Q.no</th>
                  <th class="list-table-th">Quantity</th>
                  <th class="list-table-th">Total Price</th>
                                        
                                 </tr>
                                 </thead>
                                 <tbody>
                                  <?   
$sno = 0;
                                 while($rows_values=mysqli_fetch_array($sel_values))
                                   
                                 { 
                                   $sno = $sno+1;  
                                  $product_id=$rows_values['id'];
                                  $OrderId=$rows_values['order_id'];
                                  $created_datetime=$rows_values['created_datetime'];
                                  $item_name=$rows_values['item_name'];
                                  $brand_name=$rows_values['brand_name'];
                                  $model_name=$rows_values['model_name'];
                                  $quantity=$rows_values['quantity'];
                                  $total_price=$rows_values['total_price'];


                                  $select_PRO=mysqli_query($conn,"select * from  orders where id ='$OrderId' ");
                                  $row_name=mysqli_fetch_array($select_PRO);

                                  $PRO_NAME =stripslashes($row_name['purchase_order_id']);

                                 ?>
                                    <tr>
                                            <td style="display: none;"><?=$sno; ?></td>
                                      <td><?=date('d-m-y ', strtotime($created_datetime))?></td>
                                       <td><?=$item_name; ?>/
                                        <?=$brand_name; ?>/
                                     <?=$model_name; ?></td>
                                        <td><?=$PRO_NAME; ?></td>
                                        <td><?=$quantity; ?></td>
                                        <td><?=$total_price; ?></td>
                                    
                                    </tr>
<? } ?>
                              </tbody></table></div>


                        <? } ?>

                       
                        </div>
                     </div>
                  </div>
               </div>
          
            </section>

          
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
    var strURL="fetch-category1.php?rcategory_id="+rcategory_id+"&callsubcatfunction=1&category_id=<?=$category_id?>";
      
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

    function getsubcategory(rcategory_id, category_id) {    
     //alert(rcategory_id);
    var strURL="fetch-subcategory1.php?rcategory_id="+rcategory_id+"&category_id="+category_id+"&subcategory_id=<?=$subcategory_id?>";
      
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
