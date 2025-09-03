<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

include "pagination/products-pagination.php";

  $entries_per_page=10;

  $page = (isset($_GET['page'])?$_GET['page']:1);


  $result=mysqli_query($conn,"select * from  products order by id desc"); 
  $num_rows = mysqli_num_rows($result);
  $total_pages = ceil($num_rows/$entries_per_page);

  $pagination = pagination_six($total_pages,$page);

  $offset = (($page * $entries_per_page) - $entries_per_page);                    


$StatusId=$_GET['status_id'];

if($StatusId !='')
{

if($StatusId == 0){
$StatusId = 1;

}
else{
  $StatusId = 0;
}

   $update_status=mysqli_query($conn,"update products set status = '$StatusId' where id='$ID' ");

      if($update_status)
   {
      $msg = 'Status has been changed Successfully';
      header('Location:list-product.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}


if($act=='delete' && $id>0) 
{

$select_product_image=mysqli_query($conn,"select * from  products where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_product_image);


      if($img_rows['image1'] !='')
      {

        unlink('uploads/'.$img_rows['image1']);
        unlink('uploads/'.$img_rows['thumb_image1']);

            }
       
      if($img_rows['image2'] !='')
      {

        unlink('uploads/'.$img_rows['image2']);
        unlink('uploads/'.$img_rows['thumb_image2']);

            }
   
      if($img_rows['image3'] !='')
      {

        unlink('uploads/'.$img_rows['image3']);
        unlink('uploads/'.$img_rows['thumb_image3']);

            }
  
      if($img_rows['image4'] !='')
      {

        unlink('uploads/'.$img_rows['image4']);
        unlink('uploads/'.$img_rows['thumb_image4']);

            }
    

    $product_DeleteValues = mysqli_query($conn,"delete from products where id = '$ID' ");
   if($product_DeleteValues)
   {
      $msg = 'Product Details Deleted Successfully';
      header('Location:list-product.php?msg='.$msg);
   }
   else
   {
      $msg = 'Could not able to delete try once again!!!';
      header('Location:list-product.php?msg='.$msg);
   }

}

?>

             <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>List Product</h1>
                 <a href="add-product.php"> <small>Add Product</small></a>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       

                        <?  $select_product=mysqli_query($conn,"select * from  products order by id desc limit $offset,$entries_per_page"); 

                        if(mysqli_num_rows($select_product)>>0){ 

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
                                       <th class="list-table-th">Product Title</th>
                                       <th class="list-table-th">Image</th>
                                       <th class="list-table-th">Price</th>
                                       <th class="list-table-th">Product Code</th>
                                       
                                       <th class="list-table-th">Priority</th>
                                       <th class="list-table-th">Status</th>                                 
                                       <th class="list-table-th">Action</th>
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

                                 while($row_product=mysqli_fetch_array($select_product))
                                   
                                 { 
                                  $SNo = $SNo + 1; 
                                  $product_id=$row_product['id'];
                                  $rcategory_id=$row_product['rcategory_id'];
                                  $category_id=$row_product['category_id'];
                                  $sub_category_id=$row_product['subcategory_id'];
                                  $product_name=$row_product['product_name'];
                                   $product_code=$row_product['product_code'];
                                    $offer_price=$row_product['offer_price'];
                                  $product_priority=$row_product['sorting_order'];
                                  $status=$row_product['status'];
                                  $thumb_image1=$row_product['thumb_image1'];

                                 

                                 if($status == 1){
                                    $status='<span class="label-custom label label-default">Active</span>';
                                 }else{
                                     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                 }
                                

                                 ?>
                                    <tr>
                                       <td><?=$SNo; ?></td>
                                       <td><?=$product_name; ?></td>
                                       <td><img src="<? echo 'uploads/'.$thumb_image1; ?>" width="70px;"></td>
                                        <td>Rs.<?=$offer_price; ?></td>
                                        <td><?=$product_code; ?></td>
                                       <td><?=$product_priority; ?></td>
                                       <td><a href="list-product.php?id=<?=$product_id; ?>&status_id=<?=$row_product['status'] ?>"><?=$status; ?></a>
                                       </td>
                                       <td>
                                     <a href="view-products.php?id=<?=$product_id; ?>" class="btn btn-add btn-sm" ><i class="hvr-buzz-out fa fa-eye"></i> </a>
                                  <a href="add-product.php?id=<?=$product_id; ?>" class="btn btn-add btn-sm" ><i class="fa fa-pencil"></i></a>
                                  <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-product.php?act=delete&id=<?=$product_id ?> ' }"><i class="fa fa-trash-o"></i> </a>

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

   <?php
   
}

include 'template.php';

?>
