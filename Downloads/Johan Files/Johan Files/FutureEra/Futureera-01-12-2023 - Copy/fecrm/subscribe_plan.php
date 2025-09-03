<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$Password_encode = encrypt_decrypt('encrypt', $Password);

if($Submit=='Add')
{

// $slug_url = UniqueSlugGenerator('category', $category_name, 0);

   $insert_vehicle=mysqli_query($conn,"INSERT INTO subscribe set product_id = '$product_id', status = '$status', quantity='$quantity', days = '$days', total_price = '$total_price', sorting_order = '$sorting_order',  product_price = '$product_price',  plan_name = '$plan_name', AddedDate = NOW() ");

      if($insert_vehicle)
   {
      $msg = 'Subscribe Plan Added Successfully';
      header('Location:subscribe_plan.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }

}

if($Submit=='Update')
{

   $update_vehicle=mysqli_query($conn,"update subscribe set product_id = '$product_id', status = '$status', quantity='$quantity', days = '$days', total_price = '$total_price', sorting_order = '$sorting_order',  product_price = '$product_price',  plan_name = '$plan_name', UpdatedDate = NOW() where id='$ID' ");

      if($update_vehicle)
   {
      $msg = 'Subscribe Plan updated Successfully';
     header('Location:subscribe_plan.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}

if($act=='delete' && $id>0) 
{

    
    $vehicle_DeleteValues = mysqli_query($conn,"delete from subscribe where id = '$ID' ");
   if($vehicle_DeleteValues)
   {
      $msg = 'Subscribe Plan Deleted Successfully';
     header('Location:subscribe_plan.php?msg='.$msg);
   }
   else
   {
      $msg = 'Could not able to delete try once again!!!';
     header('Location:subscribe_plan.php?msg='.$msg);
   }

}
 
if($ID !='') {
$select_vehicle_id=mysqli_query($conn,"select * from  subscribe where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_vehicle_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

?>
            <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>Add Subscribe Plan </h1>
                  <small>Manage Subscribe Plan</small>
               </div>
            </section>
            <!-- Main content -->

              <section class="content">
               <div class="row">
                  <!-- Form controls -->
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                       
                        <div class="panel-body">

                           <form action="#" method="post" enctype="multipart/form-data">
                            

                              <?php    if($msg !=''){ ?>
                            <div class=" alert alert-success alert-dismissible" role="alert">
                            
                                <strong> <?php echo $msg; ?></strong>

                        
                            </div><?php    } ?>

                              <?php    if($alert_msg !=''){ ?>
                            <div class="alert alert-danger alert-dismissible" role="alert">
                            
                                <strong> <?php echo $alert_msg; ?></strong>

                            </div><?php    } ?>
                              <div class="row">
                              <div class="col-sm-6">
                               <div class="form-group">
                                 <label>Select Product</label>
                                 <select data-placeholder="Choose tags ..." name="product_id" id="product_id" class="chosen-select form-control validate[required]" required style="color:#000;font-weight: 600;">
    <option value="">Choose Product</option>
     <? 
                   $product_sql=mysqli_query($conn,"select * from  products where status = '1' ORDER BY id asc"); 
                  while($row_product=mysqli_fetch_array($product_sql))
                 {
                  ?>
    <option value="<?=$row_product['id']?>" <? if($row_product['id'] == $product_id) { ?>selected<? } ?>><? echo stripslashes($row_product['product_code']);?></option>
    <?
                  }
                  ?>
  </select>
                              </div>

                               <div class="form-group">
                                 <label>Select Quantity</label>
                                 <select data-placeholder="Choose tags ..." name="quantity" id="quantity" class="chosen-select form-control validate[required]" required style="color:#000;font-weight: 600;">
    <option value="">select quantity</option>
       <option value="2" <? if($quantity == '2') { ?>selected<? } ?> >2</option>
          <option value="4" <? if($quantity == '4') { ?>selected<? } ?>>4</option>
    
  </select>
                              </div>

                                <div class="form-group">
                                 <label>Select Days</label>
                                 <select data-placeholder="Choose tags ..." name="days" id="days" class="chosen-select form-control validate[required]" required style="color:#000;font-weight: 600;">
    <option value="">select days</option>
       <option value="15" <? if($days == '15') { ?>selected<? } ?>>15 days</option>
          <option value="30" <? if($days == '30') { ?>selected<? } ?>>30 days</option>
    
  </select>
                              </div>


                              <div class="form-group">
                                 <label>Total Price</label>
                                 <input type="number" class="form-control" placeholder="Total Price" name="total_price" value="<? echo $total_price;?>"  id="total_price" onchange="getprice(this.value)" required>
                              </div>
                                <div class="form-group">
                                 <label>Single Product Price : </label>
                                  <label id="single_price" style="color:red"><? if($product_price !='') { echo 'Rs.'.$product_price; } ?></label>
                                 <input type="hidden" class="form-control" placeholder="Total Price" name="product_price" value="<? echo $product_price;?>"  id="product_price" required>
                              </div>
                            
                            
                             
                              

                              
                           </div>
                           <div class="col-sm-6">

                              <div class="form-group">
                                 <label>Plan Name</label>
                                 <input type="text" class="form-control" placeholder="Plan Name" name="plan_name" value="<? echo $plan_name;?>" required>
                              </div>
                            

                              <div class="form-group">
                                 <label>Priority</label>
                                 <input type="number" class="form-control" id="sorting_order" placeholder="1" name="sorting_order" value="<? echo $sorting_order;?>">
                              </div>
                           
                               <div class="form-check">
                                 <label>Status</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="status" value="1" <? if($status =='' || $status =='1' ) { echo 'checked'; } ?> >Active</label>
                                 <label class="radio-inline"><input type="radio" name="status" value="0" <? if($status =='0' ) { echo 'checked'; } ?>>Inctive</label>
                              </div>
                             
                           </div>

                        </div>

                            <div class="reset-button" align="center">
                              
                                 <!-- <a href="#" class="btn btn-success">Add</a> -->
                                 <input type="submit" name="Submit" class="submitbox btn btn-success" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
            </section>


             <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>List Subscribe Plan</h1>
                  <small>Manage Subscribe Plan</small>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       
                       

                        <?  $select_subscribe=mysqli_query($conn,"select * from  subscribe  order by id desc "); 

                        if(mysqli_num_rows($select_subscribe)>>0){ 

                         ?>

                           <div class="table-responsive">
                              <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th">S.No</th>
                                       <th class="list-table-th">Product Code</th>
                                       <th class="list-table-th">Quantity</th>
                                       <th class="list-table-th">No of Days</th>
                                       <th class="list-table-th">Total Price</th>
                                       <th class="list-table-th">Status</th>                                 
                                       <th class="list-table-th">Action</th>
                                    </tr>
                                 </the ad>
                                 <tbody>
                                 <?   
                                 $SNo = 0;
                                 while($row_vehicle=mysqli_fetch_array($select_subscribe))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                   $sub_id=$row_vehicle['id'];
                                  $product_id=$row_vehicle['product_id'];
                                 $quantity=$row_vehicle['quantity'];
                                 $days=$row_vehicle['days'];
                                  $total_price=$row_vehicle['total_price'];
                               
                                 $status=$row_vehicle['status'];

                                 $sel_product=mysqli_query($conn,"select * from  products where id='$product_id' ");
                                 $row=mysqli_fetch_array($sel_product);
                               
                                 $product_code =stripslashes($row['product_code']);


                                 if($status == 1){
                                    $status='<span class="label-custom label label-default">Active</span>';
                                 }else{
                                     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                 }
                                

                                 ?>
                                    <tr>
                                       <td><?=$SNo; ?></td>
                                       <td><?=$product_code; ?></td>
                                       <td><?=$quantity; ?></td>
                                       <td><?=$days; ?></td>
                                       <td>Rs. <?=$total_price; ?></td>
                                       <td><?=$status; ?></td>
                                       <td>

                                          <a href="subscribe_plan.php?id=<?=$sub_id; ?>" class="btn btn-add btn-sm" ><i class="fa fa-pencil"></i></a>
                                          <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='subscribe_plan.php?act=delete&id=<?=$sub_id; ?>' }"><i class="fa fa-trash-o"></i> </a>

                                       </td>
                                    </tr>
                                    
                                 <? } ?>
                                  
                                 </tbody>
                              </table>

                                           
                           </div>

                        <? } else{ echo "No Records Found ";} ?>

                        </div>
                     </div>
                  </div>
               </div>
             
             
               <!-- /.modal -->
            </section>
        
        <script>

function getprice(price){

 var quantity =   $("#quantity").val();
  var days =   $("#days").val();

  if(quantity !='' && days !=''){
var total_product = quantity * days;
var product_price = price / total_product;

var ProductPrice = parseFloat(product_price).toFixed(2);



$("#single_price").html('Rs. '+ProductPrice);
$("#product_price").val(ProductPrice);
  }


}
        </script>

   <?php
   
}

include 'template.php';

?>
