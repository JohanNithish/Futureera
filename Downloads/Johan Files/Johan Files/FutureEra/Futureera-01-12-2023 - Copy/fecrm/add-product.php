<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

include "image-upload-script.php";

$product_name = addslashes($product_name);
  $product_code = addslashes($product_code);
  $product_description = addslashes($product_description);
  $product_care = addslashes($product_care);
  $meta_title = addslashes($meta_title);
  $meta_keywords = addslashes($meta_keywords);
  $meta_description = addslashes($meta_description);
  $short_description = addslashes($short_description);
  $product_care = addslashes($product_care);
  $weight = addslashes($weight);


if($Submit=='Add')
{

// $slug_url = UniqueSlugGenerator('category', $category_name, 0);

   $insert_product=mysqli_query($conn,"insert into products set rcategory_id = '$rcategory_id', category_id = '$category_id', subcategory_id = '$subcategory_id', product_name = '$product_name', brand_id = '$brand_id', product_code = '$product_code', product_description = '$product_description', short_description = '$short_description', product_size = '$product_size', weight = '$weight', available_colors = '$available_colors', price_inr = '$price_inr', is_offer_available = '$is_offer_available', offer_price = '$offer_price', is_out_of_stock = '$is_out_of_stock',  product_care='$product_care', is_new = '$is_new', is_feature = '$is_feature', product_type = '$product_type', b_min_quantity = '$b_min_quantity', b_selling_price = '$b_selling_price', is_fast_selling = '$is_fast_selling', sorting_order = '$sorting_order', slug_url='$slug_url',  status = '$status', meta_title = '$meta_title', meta_description = '$meta_description', meta_keywords = '$meta_keywords', created_datetime = NOW() $img_subqry ");


      if($insert_product)
   {
      $msg = 'Product Added Successfully';
      header('Location:list-product.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }

}


if($Submit=='Update')
{

$select_product_image=mysqli_query($conn,"select * from  products where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_product_image);

if($path1 !='')
   { 
      if($img_rows['image1'] !='')
      {

        unlink('uploads/'.$img_rows['image1']);
        unlink('uploads/'.$img_rows['thumb_image1']);

            }
    }

    if($path2 !='')
   { 
      if($img_rows['image2'] !='')
      {

        unlink('uploads/'.$img_rows['image2']);
        unlink('uploads/'.$img_rows['thumb_image2']);

            }
    }

    if($path3 !='')
   { 
      if($img_rows['image3'] !='')
      {

        unlink('uploads/'.$img_rows['image3']);
        unlink('uploads/'.$img_rows['thumb_image3']);

            }
    }

    if($path4 !='')
   { 
      if($img_rows['image4'] !='')
      {

        unlink('uploads/'.$img_rows['image4']);
        unlink('uploads/'.$img_rows['thumb_image4']);

            }
    }

   $update_product=mysqli_query($conn,"update products set rcategory_id = '$rcategory_id', category_id = '$category_id', subcategory_id = '$subcategory_id', product_name = '$product_name', brand_id = '$brand_id', product_code = '$product_code', product_description = '$product_description', short_description = '$short_description', product_size = '$product_size', weight = '$weight', available_colors = '$available_colors', price_inr = '$price_inr', is_offer_available = '$is_offer_available', offer_price = '$offer_price', is_out_of_stock = '$is_out_of_stock',  product_care='$product_care', is_new = '$is_new', is_feature = '$is_feature', product_type = '$product_type', b_min_quantity = '$b_min_quantity', b_selling_price = '$b_selling_price', is_fast_selling = '$is_fast_selling', sorting_order = '$sorting_order', slug_url='$slug_url',  status = '$status', meta_title = '$meta_title', meta_description = '$meta_description', meta_keywords = '$meta_keywords', modified_datetime=NOW() $img_subqry where id='$ID' ");


      if($update_product)
   {
      $msg = 'Product Updated Successfully';
      header('Location:list-product.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}


if($ID !='') {
$select_product_id=mysqli_query($conn,"select * from  products where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_product_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$CategoryId=$rows_R['category_id'];
}

?>

<!-- <body onLoad="getcategory(<?=$rcategory_id?>)"> -->
  <body onLoad="show_b2b(val=0); <? if($ID > 0) { ?>getcategory(<?=$rcategory_id?>); getsubcategory(<?=$rcategory_id?>, <?=$category_id?>); show_b2b(val=<?=$product_type ?>); <? } ?> ">
            <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>Add Product </h1>
                  <a href="list-product.php">  <small>List Product</small></a>
               </div>
            </section>
            <!-- Main content -->

              <section class="content">
               <div class="row">
                  <!-- Form controls -->
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                        <!-- <div class="panel-heading">
                           <div class="btn-group" id="buttonlist"> 
                              <a class="btn btn-add " href="clist.html"> 
                              <i class="fa fa-list"></i>  Customer List </a>  
                           </div>
                        </div> -->
                        <div class="panel-body" >

                           <form action="#" method="post" enctype="multipart/form-data" name="form1">
                            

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
                             <? /*   <h5 class="list-title">Menu Info</h5> */ ?>
                               <div class="boxproduct"> 
                                
<? /*
                                  <div class="form-group">
                                 <label>Select Menu</label>

                  <select name="rcategory_id" id="rcategory_id" class="form-control" onChange="getcategory(this.value);" required>
                  <option value="">Select Menu</option>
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

                               <div class="form-group">
                                 <label>Select Category</label>

                 <span id="Category_ID" >
              <select name="category_id" id="category_id" class="form-control" >
                <option value="">Select Category</option>
              </select>
              </span>

                              </div>

                                <div class="form-group">
                                 <label>Select Sub Category</label>

                <span id="Subcategory_ID">
                    <select name="subcategory_id" id="subcategory_id" class="form-control" >
                      <option value="">Select Sub Category</option>
                    </select>
                    </span>

                              </div>
                               <div class="form-group">
                                 <label>Is New?</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="is_new" value="1" <? if($is_new =='1' ) { echo 'checked'; } ?> >Yes</label>
                                 <label class="radio-inline"><input type="radio" name="is_new" value="0" <? if($is_new =='0' || $is_new == '') { echo 'checked'; } ?>>No</label>
                              </div>
                           
                                <div class="form-group">
                                 <label>Deal of the Day</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="is_feature" value="1" <? if($is_feature =='1' ) { echo 'checked'; } ?> >Yes</label>
                                 <label class="radio-inline"><input type="radio" name="is_feature" value="0" <? if($is_feature =='0' || $is_feature == '') { echo 'checked'; } ?>>No</label>
                              </div>
  <div class="form-group">
                                 <label>Is Fast Selling?</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="is_fast_selling" value="1" <? if($is_fast_selling =='1' ) { echo 'checked'; } ?> >Yes</label>
                                 <label class="radio-inline"><input type="radio" name="is_fast_selling" value="0" <? if($is_fast_selling =='0' || $is_fast_selling == '') { echo 'checked'; } ?>>No</label>
                              </div> */ ?>
                               <div class="form-group">
                                 <label>Is Out of Stock?</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="is_out_of_stock" value="1" <? if($is_out_of_stock =='1' ) { echo 'checked'; } ?> >Yes</label>
                                 <label class="radio-inline"><input type="radio" name="is_out_of_stock" value="0" <? if($is_out_of_stock =='0' || $is_out_of_stock == '') { echo 'checked'; } ?>>No</label>
                              </div>

                                 </div>

                            <h5 class="list-title">Images</h5>
                               <div class="boxproduct">
                              <div class="form-group">
                                 <label>Featured Image</label>
                                 <input type="file" name="file1" id="file1" <? if($ID <= 0) { ?>required<? } else { if($image1 == '') {?>required<? } } ?> >
                    <br />
                    <span style="font-size:11px; color:#FF0000">Image dimension should be 800px * 800px (Width*Height)</span>
                    <? if($image1 !='') { if(file_exists('uploads/'.$thumb_image1)) { $thumb_img_src1 = 'uploads/'.$thumb_image1; } else { $thumb_img_src1 = 'uploads/'.$image1; } ?>
                    <img src="<?=$thumb_img_src1?>" style=" max-height:100px;">
                    <? } ?>
                              </div>
                               <div class="form-group">
                                 <label>Image 2 </label>
                                <input type="file" name="file2" id="file2">
                    <br />
                    <span style="font-size:11px; color:#FF0000">Image dimension should be 800px * 800px (Width*Height)</span>
                    <? if($image2 !='') { if(file_exists('uploads/'.$thumb_image2)) { $thumb_img_src2 = 'uploads/'.$thumb_image2; } else { $thumb_img_src2 = 'uploads/'.$image2; } ?>
                    <img src="<?=$thumb_img_src2?>" style=" max-height:100px;" >
                    <? } ?>
                              </div>
                               <div class="form-group">
                                 <label>Image 3 </label>
                                 <input type="file" name="file3" id="file3">
                    <br />
                    <span style="font-size:11px; color:#FF0000">Image dimension should be 800px * 800px (Width*Height)</span>
                    <? if($image3 !='') { if(file_exists('uploads/'.$thumb_image3)) { $thumb_img_src3 = 'uploads/'.$thumb_image3; } else { $thumb_img_src3 = 'uploads/'.$image3; } ?>
                    <img src="<?=$thumb_img_src3?>" style=" max-height:100px;" >
                    <? } ?>
                              </div>
                               <div class="form-group">
                                 <label>Image 4 </label>
                                <input type="file" name="file4" id="file4" >
                    <br />
                    <span style="font-size:11px; color:#FF0000">Image dimension should be 800px * 800px (Width*Height)</span>
                    <? if($image4 !='') { if(file_exists('uploads/'.$thumb_image4)) { $thumb_img_src4 = 'uploads/'.$thumb_image4; } else { $thumb_img_src4 = 'uploads/'.$image4; } ?>
                    <img src="<?=$thumb_img_src4?>" style=" max-height:100px;">
                    <? } ?>
                              </div>
                           </div>
                           <h5 class="list-title">SEO</h5>
                              <div class="boxproduct">
                                <div class="form-group">
                                 <label>Meta Title</label>
                                 <textarea class="form-control" rows="3" name="meta_title" ><?=stripslashes($meta_title)?></textarea>
                              </div>
                           
                               <div class="form-group">
                                 <label>Meta Description</label>
                                 <textarea class="form-control" rows="3" name="meta_description" ><?=stripslashes($meta_description)?></textarea>
                              </div>
                               <div class="form-group">
                                 <label>Meta Keywords</label>
                                 <textarea class="form-control" rows="3" name="meta_keywords" ><?=stripslashes($meta_keywords)?></textarea>
                              </div>
                              </div>
                           </div>
                           <div class="col-sm-6">
                            <h5 class="list-title">Product Details</h5>
                            <div class="boxproduct">
                              <div class="form-group">
                                 <label>Product title</label>
                                 <input type="text" name="product_name" id="product_name" value="<?=stripslashes($product_name);?>" class="form-control" required>
                                
                              </div>

                             <div class="form-group">
                                 <label>Select Brand</label>
                                <select name="brand_id" id="brand_id" class="form-control" required>
                  <option value="">Select Brand</option>
                  <? 
                   $brand_sql=mysqli_query($conn,"select * from  brand where status = '1' ORDER BY id asc"); 
                  while($row_band=mysqli_fetch_array($brand_sql))
                 {
                  ?>
                  <option value="<?=$row_band['id']?>" <? if($row_band['id'] == $brand_id) { ?>selected<? } ?> ><? echo stripslashes($row_band['brand_name']);?></option>
                  <?
                  }
                  ?>
                  </select>
                                
                              </div>


                              <div class="form-group">
                                 <label>Priority</label>
                                 <input type="number" class="form-control" id="sorting_order" placeholder="1" name="sorting_order" value="<? echo $sorting_order;?>">
                              </div>
                                <div class="form-group">
                                 <label>Product Code</label>
                                 <input type="text" class="form-control" id="product_code" placeholder="" name="product_code" value="<? echo $product_code;?>">
                              </div>

                              <div class="form-group">
                                 <label>Product Price</label>
                                 <input type="number" class="form-control" id="price_inr" placeholder="" name="price_inr" min="1" value="<? echo $price_inr;?>">
                                
                              </div>

                                 <div class="form-group">
                                 <label>Is Offer Applicable?</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="is_offer_available" value="1" <? if($is_offer_available =='1' || $is_offer_available == '') { echo 'checked'; } ?> >Yes</label>
                                 <label class="radio-inline"><input type="radio" name="is_offer_available" value="0" <? if($is_offer_available =='0' ) { echo 'checked'; } ?>>No</label>
                              </div>
                              <div class="form-group">
                                 <label>Selling Price</label>
                                 <input type="number" class="form-control" id="offer_price" placeholder=""  min="1"  name="offer_price" value="<? echo $offer_price;?>">
                              </div> 
                       <? /*     <div class="form-group">
                                 <label>Is B2B</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="product_type" id="product_type"  value="1" <? if($product_type =='1' ) { echo 'checked'; } ?> onclick="show_b2b(this.value);" >Yes</label>
                                 <label class="radio-inline"><input type="radio" id="product_type"  name="product_type" value="0" <? if($product_type =='0' || $product_type == '') { echo 'checked'; } ?> onclick="show_b2b(this.value);">No</label>
                              </div>
                              <div id="b2b_form" class="b2b_form">
                                <div class="form-group">
                                 <label class="color-fff">Min Quantity</label>
                                <input type="number" name="b_min_quantity" id="b_min_quantity" value="<? echo stripslashes($b_min_quantity);?>" class="form-control">
                                
                              </div>

                                <div class="form-group">
                                 <label class="color-fff">Selling Price</label>
                                 <input type="number" name="b_selling_price" id="b_selling_price" value="<? echo stripslashes($b_selling_price);?>" class="form-control" >
                                
                              </div>
                            </div> 
                              <div class="form-group">
                                 <label>Dimension</label>
                                 <input type="text" class="form-control" id="product_size" placeholder="" name="product_size" value="<? echo $product_size;?>">
                              </div> 

                               <div class="form-group">
                                 <label>Weight</label>
                                 <input type="text" class="form-control" id="weight" placeholder="" name="weight" value="<? echo $weight;?>">
                              </div>

                                 <div class="form-group">
                                 <label>Color</label>
                                 <input type="text" class="form-control" id="available_colors" placeholder="" name="available_colors" value="<? echo $available_colors;?>">
                              </div> */ ?>

                                <div class="form-group">
                                 <label>Short Description(Top View)</label>
                                 <textarea class="form-control" rows="2" name="short_description" ><?=stripslashes($short_description)?></textarea>
                              </div>

                                <div class="form-group">
                                 <label>Long Description(Bottom View)</label>
                                 <textarea class="form-control" rows="3" name="product_description" ><?=stripslashes($product_description)?></textarea>
                              </div>

                                 <div class="form-group">
                                 <label>Product Care</label>
                                 <textarea class="form-control" rows="3" name="product_care" ><?=stripslashes($product_care)?></textarea>
                               
                              </div>
                                 <div class="form-check">
                                 <label>Status</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="status" value="1" <? if($status =='' || $status =='1' ) { echo 'checked'; } ?> >Active</label>
                                 <label class="radio-inline"><input type="radio" name="status" value="0" <? if($status =='0' ) { echo 'checked'; } ?>>Inctive</label>
                              </div>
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


            <!-- Main content -->
          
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
    var strURL="fetch-category.php?rcategory_id="+rcategory_id+"&callsubcatfunction=1&category_id=<?=$CategoryId?>";
      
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
    var strURL="fetch-subcategory.php?rcategory_id="+rcategory_id+"&category_id="+category_id+"&subcategory_id=<?=$subcategory_id?>";
      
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
  function show_b2b(val) {  
  document.getElementById("b2b_form").style.display = 'none';  

  if(val == '1'){
document.getElementById("b2b_form").style.display = 'revert'; 
  }
else{
  document.getElementById("b2b_form").style.display = 'none';  
}

}
  </script>

   <?php
   
}

include 'template.php';

?>
