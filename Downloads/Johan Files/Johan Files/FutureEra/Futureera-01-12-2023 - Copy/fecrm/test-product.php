<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$category_name = addslashes(clean($category_name));
$meta_title = addslashes($meta_title);
$meta_keywords = addslashes($meta_keywords);
$meta_description = addslashes($meta_description);

$filename1 = $_FILES['image']['name'];
   $filesize1 = $_FILES['image']['size'];
   $ext1 = strtolower(substr(strrchr($filename1, "."), 1));
   $image_size1 = ($filesize1 / 1024);
   if($filename1 != '')
   {
      if($ext1 == 'jpg' or $ext1 == 'jpeg' or $ext1 == 'gif' or $ext1 == 'png')
      {
         $path1 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename1);
         $image_path1 = "tenderln/uploads/category-images/".$path1;
         copy($_FILES['image']['tmp_name'],$image_path1);
         chmod($image_path1,0777);
          $subQry .= ", image_upath = '".$path1."'";
         
         //create thumbnail image
         $max_width = '600';
         $max_height = '600';
         
         if($ext1=='jpg') $ext1 = 'jpeg';
         $t = 'imagecreatefrom'.$ext1;
         $t = str_replace('.','',$t);
         $img = $t($image_path1);
         
         $orig_width = imagesx( $img );
         $orig_height = imagesy( $img );
         $width = $orig_width;
         $height = $orig_height;
         
         # taller
         if ($height > $max_height) {
         $width = ($max_height / $height) * $width;
         $height = $max_height;
         }
         
         # wider
         if ($width > $max_width) {
         $height = ($max_width / $width) * $height;
         $width = $max_width;
         }
         
         $image_p = imagecreatetruecolor($width, $height);
         if($ext1 == "png")
         {
            imagealphablending($image_p, false);
               $colorTransparent = imagecolorallocatealpha($image_p, 0, 0, 0, 127);
               imagefill($image_p, 0, 0, $colorTransparent);
               imagesavealpha($image_p, true);
         }
         if($ext1 == "gif")
         {
            $trnprt_indx = imagecolortransparent($img);
            if ($trnprt_indx >= 0)
            {
               //its transparent
                  $trnprt_color = imagecolorsforindex($img, $trnprt_indx);
                  $trnprt_indx = imagecolorallocate($image_p, $trnprt_color['red'], $trnprt_color['green'], $trnprt_color['blue']);
                  imagefill($image_p, 0, 0, $trnprt_indx);
                  imagecolortransparent($image_p, $trnprt_indx);
               }
         }
         imagecopyresampled($image_p, $img, 0, 0, 0, 0, $width, $height, $orig_width, $orig_height);
         $pathToImages = 'tenderln/uploads/category-images/';
         $fname = $max_width.'-'.$path1;
         if($ext1=="jpeg" || $ext1=="jpg")
         {
            imagejpeg( $image_p, "{$pathToImages}{$fname}" );
         }
         elseif($ext1=="png")
         {
            imagepng( $image_p, "{$pathToImages}{$fname}" );
         }
         elseif($ext1=="gif")
         {
            imagegif( $image_p, "{$pathToImages}{$fname}" );
         }
         
      }
   }

if($Submit=='Add')
{

// $slug_url = UniqueSlugGenerator('category', $category_name, 0);

   $insert_sub_category=mysqli_query($conn,"INSERT INTO subcategory set rcategory_id = '$rcategory_id', category_id = '$category_id', category_name='$category_name', sorting_order = '$sorting_order', status = '$status', slug_url='$slug_url', meta_title = '$meta_title', meta_keywords = '$meta_keywords',  meta_description = '$meta_description', created_datetime = NOW() $subQry ");


      if($insert_sub_category)
   {
      $msg = 'Sub Category Added Successfully';
      header('Location:manage-sub-category.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }

}


if($Submit=='Update')
{

$select_cate_image=mysqli_query($conn,"select * from  subcategory where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_cate_image);

if($path1 !='')
   { 
      if($img_rows['image_upath'] !='')
      {
         unlink('tenderln/uploads/category-images/'.$img_rows['image_upath']);
         unlink('tenderln/uploads/category-images/600-'.$img_rows['image_upath']);
      }
    }

   $update_sub_category=mysqli_query($conn,"update subcategory set rcategory_id = '$rcategory_id', category_id = '$category_id', category_name='$category_name', sorting_order = '$sorting_order', status = '$status', slug_url='$slug_url', meta_title = '$meta_title', meta_keywords = '$meta_keywords',  meta_description = '$meta_description', modified_datetime=NOW() $subQry where id='$ID' ");


      if($update_sub_category)
   {
      $msg = 'Category Updated Successfully';
      header('Location:manage-sub-category.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}

if($act=='delete' && $id>0) 
{

$select_cate_image=mysqli_query($conn,"select * from  subcategory where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_cate_image);


      if($img_rows['image_upath'] !='')
      {
         unlink('tenderln/uploads/category-images/'.$img_rows['image_upath']);
         unlink('tenderln/uploads/category-images/600-'.$img_rows['image_upath']);
      }
    
    $cate_DeleteValues = mysqli_query($conn,"delete from subcategory where id = '$ID' ");
   if($cate_DeleteValues)
   {
      $msg = 'Category Details Deleted Successfully';
      header('Location:manage-sub-category.php?msg='.$msg);
   }
   else
   {
      $msg = 'Could not able to delete try once again!!!';
      header('Location:manage-sub-category.php?msg='.$msg);
   }

}
 

if($ID !='') {
$select_category_id=mysqli_query($conn,"select * from  subcategory where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_category_id);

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
                  <small>Manage Product</small>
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
                                 <label>Product title</label>
                                 <input type="text" name="product_name" id="product_name" value="<?=stripslashes($product_name);?>" class="form-control" required>
                                
                              </div>
                             

                             
                           </div>
                        <div class="col-sm-6">
<div class="form-group">
                                 <label>Product title</label>
                                 <input type="text" name="product_name" id="product_name" value="<?=stripslashes($product_name);?>" class="form-control" required>
                                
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
