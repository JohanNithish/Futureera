<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$sel_product=mysqli_query($conn,"select * from products where id = '$ID'"); 
if(mysqli_num_rows($sel_product)>>0){ 
$rows_R=mysqli_fetch_array($sel_product);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$Product_ID=$rows_R['id'];



$select_brand_name=mysqli_query($conn,"select * from  brand where id='$brand_id' ");
$row_brand_name=mysqli_fetch_array($select_brand_name);

$brand_name =stripslashes($row_brand_name['brand_name']);

}

?>

             <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>View Product</h1>
                 <a href="list-product.php"> <small>List Products</small></a>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">

                <div class="col-sm-5 ">
                 
                    <h5 class="list-title">Product Details</h5>
                    <div class="col-sm-12 list-box">
                      <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Product Name</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$product_name?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Brand Name</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$brand_name?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Product Code</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$product_code?></label>
                  </div>
               </div>
              <? /*  <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Size</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$product_size?></label>
                  </div>
               </div>
                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Available Colors</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$available_colors?></label>
                  </div>
               </div> */ ?>
  <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Is Out of Stock?</label>
                  </div>
                  <div class="col-xs-6">
                    <? if($is_out_of_stock == 1){  ?>
                   <label class="list-subdetails"> Yes</label> <? }  else{  ?>
                   <label class="list-subdetails"> No</label> <? } ?>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Product Price</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> Rs.<?=$offer_price?></label>
                  </div>
               </div>
              
                </div>
               <? /*  <div class="col-sm-6 list-box">
                      <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Product Price</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> Rs.<?=$offer_price?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Is B2B ?</label>
                  </div>
                  <div class="col-xs-6">
                    <? if($product_type == 1){  ?>
                   <label class="list-subdetails"> Yes</label> <? }  else{  ?>
                   <label class="list-subdetails"> No</label> <? } ?>
                  </div>
               </div>
                <? if($product_type == 1){  ?>
                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">B2B Min Quantity</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$b_min_quantity?></label>
                  
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">B2B Price</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> Rs.<?=$b_selling_price?></label>
                  
                  </div>
               </div>
             <? } ?>
              <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Is New ?</label>
                  </div>
                  <div class="col-xs-6">
                    <? if($is_new == 1){  ?>
                   <label class="list-subdetails"> Yes</label> <? }  else{  ?>
                   <label class="list-subdetails"> No</label> <? } ?>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Is Deal of the Day ?</label>
                  </div>
                  <div class="col-xs-6">
                    <? if($is_feature == 1){  ?>
                   <label class="list-subdetails"> Yes</label> <? }  else{  ?>
                   <label class="list-subdetails"> No</label> <? } ?>
                  </div>
               </div>

              
                </div> */ ?>
               </div>

              <? /*   <div class="col-sm-5 ">
                 
                    <h5 class="list-title">Menu Details</h5>
                    <div class="col-sm-12 list-box">
                      <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Menu Name</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$menu_name?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Category Name</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$CategoryName?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-6">
                   <label class="color-000">Sub Category Name</label>
                  </div>
                  <div class="col-xs-6">
                   <label class="list-subdetails"> <?=$sub_CategoryName?></label>
                  </div>
               </div>

                </div>
               </div> */ ?>
                <div class="col-sm-1">
              
               </div> 

               <div class="col-sm-5">
                 
                    <h5 class="list-title">Images</h5>
                    <div class="col-sm-12 list-box">
                     <div class="box">
                  <div class="col-xs-6 col-sm-4">
                   <label class="color-000">Featured image</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                 <? if($image1 !='') { if(file_exists('uploads/'.$thumb_image1)) { $thumb_img_src1 = 'uploads/'.$thumb_image1; } else { $thumb_img_src1 = 'uploads/'.$image1; } ?><img src="<?=$thumb_img_src1?>" style=" max-height:60px;margin-bottom: 15px;"><? } ?>
                  </div>
               </div>
                 <? if($image2!='') { ?>
                <div class="box">
                  <div class="col-xs-6 col-sm-4">
                   <label class="color-000">Image2</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                 <? if($image2 !='') { if(file_exists('uploads/'.$thumb_image2)) { $thumb_img_src2 = 'uploads/'.$thumb_image2; } else { $thumb_img_src2 = 'uploads/'.$image2; } ?><img src="<?=$thumb_img_src2?>" style=" max-height:60px;margin-bottom: 15px;"><? } ?>
                  </div>
               </div>
             <? } ?>
               <? if($image3!='') { ?>
                <div class="box">
                  <div class="col-xs-6 col-sm-4">
                   <label class="color-000">Image3</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                <? if($image3 !='') { if(file_exists('uploads/'.$thumb_image3)) { $thumb_img_src3 = 'uploads/'.$thumb_image3; } else { $thumb_img_src3 = 'uploads/'.$image3; } ?><img src="<?=$thumb_img_src3?>" style=" max-height:60px;margin-bottom: 15px;"><? } ?>
                  </div>
               </div>
             <? } ?>
                <? if($image4 !='') { ?>
                <div class="box">
                  <div class="col-xs-6 col-sm-4">
                   <label class="color-000">Image4</label>
                  </div>
                  <div class="col-xs-6 col-sm-8">
                <? if($image4 !='') { if(file_exists('uploads/'.$thumb_image4)) { $thumb_img_src4 = 'uploads/'.$thumb_image4; } else { $thumb_img_src4 = 'uploads/'.$image4; } ?><img src="<?=$thumb_img_src4?>" style=" max-height:60px;margin-bottom: 15px;"><? } ?>
                  </div>
               </div>
            <? } ?>
                </div>
               </div>


                <div class="col-sm-12 ">
                 
                    <h5 class="list-title">SEO Details</h5>
                    <div class="col-sm-12 list-box">
                      <div class="box">
                  <div class="col-xs-3">
                   <label class="color-000">Meta Title</label>
                  </div>
                  <div class="col-xs-9">
                   <label class="list-subdetails"> <?=$meta_title?></label>
                  </div>
               </div>
               <div class="box">
                  <div class="col-xs-3">
                   <label class="color-000">Meta Description</label>
                  </div>
                  <div class="col-xs-9">
                   <label class="list-subdetails"> <?=$meta_description?></label>
                  </div>
               </div>

                <div class="box">
                  <div class="col-xs-3">
                   <label class="color-000">Meta Keywords</label>
                  </div>
                  <div class="col-xs-9">
                   <label class="list-subdetails"> <?=$meta_keywords?></label>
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