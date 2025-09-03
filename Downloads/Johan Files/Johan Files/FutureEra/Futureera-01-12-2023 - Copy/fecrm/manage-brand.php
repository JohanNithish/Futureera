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
         $image_path1 = "tenderln/uploads/brand-images/".$path1;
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
         $pathToImages = 'tenderln/uploads/brand-images/';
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

   $insert_brand=mysqli_query($conn,"INSERT INTO brand set brand_name = '$brand_name', status = '$status', description = '$description', created_datetime = NOW() $subQry ");

   {
      $msg = 'Brand Added Successfully';
      header('Location:manage-brand.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }

}


if($Submit=='Update')
{

$select_brand_image=mysqli_query($conn,"select * from  brand where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_brand_image);

if($path1 !='')
   { 
      if($img_rows['image_upath'] !='')
      {
         unlink('tenderln/uploads/brand-images/'.$img_rows['image_upath']);
         unlink('tenderln/uploads/brand-images/600-'.$img_rows['image_upath']);
      }
    }

   $update_brand=mysqli_query($conn,"update brand set brand_name = '$brand_name', status = '$status', description = '$description', modified_datetime = NOW() $subQry where id='$ID' ");


      if($update_brand)
   {
      $msg = 'Brand Updated Successfully';
      header('Location:manage-brand.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}

if($act=='delete' && $id>0) 
{

$select_brand_image=mysqli_query($conn,"select * from  brand where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_brand_image);


      if($img_rows['image_upath'] !='')
      {
         unlink('tenderln/uploads/brand-images/'.$img_rows['image_upath']);
         unlink('tenderln/uploads/brand-images/600-'.$img_rows['image_upath']);
      }
    
    $brand_DeleteValues = mysqli_query($conn,"delete from brand where id = '$ID' ");
   if($brand_DeleteValues)
   {
      $msg = 'Brand Details Deleted Successfully';
      header('Location:manage-brand.php?msg='.$msg);
   }
   else
   {
      $msg = 'Could not able to delete try once again!!!';
      header('Location:manage-brand.php?msg='.$msg);
   }

}
 

if($ID !='') {
$select_brand_id=mysqli_query($conn,"select * from  brand where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_brand_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

?>
            <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>Add Brand </h1>
                  <small>Manage Brand</small>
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
                                 <label>Brand Name</label>
                                 <input type="text" class="form-control" placeholder="Brand Name" name="brand_name" value="<? echo stripslashes($brand_name);?>" required>
                              </div>
                             
                            <? /*  <div class="form-group">
                                 <label>Image</label>
                                 <input type="file" name="image" id="image">
                                 <span style="font-size:14px; color:#FF0000">(Kindly choose image dimension 1400px * 450px)</span><br>
                                  <? if($image_upath !='') { if(file_exists('tenderln/uploads/brand-images/400-'.$image_upath)) { $thumb_img_src1 = 'tenderln/uploads/brand-images/400-'.$image_upath; } else { $thumb_img_src1 = 'tenderln/uploads/brand-images/'.$image_upath; } ?>
                    <img src="<?=$thumb_img_src1?>" style=" max-height:100px;">
                    <? } ?>
                              </div> */ ?>
                                 <div class="form-group">
                                 <label>Description</label>
                                 <textarea class="form-control" rows="3" name="description" ><?=stripslashes($description)?></textarea>
                              </div>
                                <div class="form-check">
                                 <label>Status</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="status" value="1" <? if($status =='' || $status =='1' ) { echo 'checked'; } ?> >Active</label>
                                 <label class="radio-inline"><input type="radio" name="status" value="0" <? if($status =='0' ) { echo 'checked'; } ?>>Inctive</label>
                              </div>
                           
                           </div>
                          
                        </div>

                            <div class="reset-button" >
                              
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
                  <h1>List Brand</h1>
                  <small>Manage Brand</small>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       

                        <?  $select_brand=mysqli_query($conn,"select * from  brand order by id desc "); 

                        if(mysqli_num_rows($select_brand)>>0){ 

                         ?>
             


                           <div class="table-responsive">
                              <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th">S.No</th>
                                       <th class="list-table-th">Brand</th>
                                      <? /*  <th class="list-table-th">Image</th> */ ?>
                                       <th class="list-table-th">Status</th>                                 
                                       <th class="list-table-th">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                 <?   
                                 $SNo = 0;
                                 while($row_brand=mysqli_fetch_array($select_brand))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                 $brand_id=$row_brand['id'];
                                  $brand_name=$row_brand['brand_name'];
                                 $image_upath=$row_brand['image_upath'];
                                 $status=$row_brand['status'];

                                 if($status == 1){
                                    $status='<span class="label-custom label label-default">Active</span>';
                                 }else{
                                     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                 }
                                

                                 ?>
                                    <tr>
                                       <td><?=$SNo; ?></td>
                                       <td><?=$brand_name; ?></td>
                                     <? /*   <td><? if($image_upath !='') { if(file_exists('tenderln/uploads/brand-images/400-'.$image_upath)) { $thumb_img_src2 = 'tenderln/uploads/brand-images/400-'.$image_upath; } else { $thumb_img_src2 = 'tenderln/uploads/brand-images/'.$image_upath; } ?>
            <img src="<?=$thumb_img_src2?>" style=" max-height:100px;"> <? } ?></td> */ ?>
                                       <td><?=$status; ?></td>
                                       <td>


                                          <a href="manage-brand.php?id=<?=$brand_id; ?>" class="btn btn-add btn-sm" ><i class="fa fa-pencil"></i></a>
                                          <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-brand.php?act=delete&id=<?=$brand_id ?> ' }"><i class="fa fa-trash-o"></i> </a>

                                          <!--  <div class="modal fade" id="customer2" tabindex="-1" role="dialog" aria-hidden="true">
                  <div class="modal-dialog">
                     <div class="modal-content">
                        <div class="modal-header modal-header-primary">
                           <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                           <h3><i class="fa fa-user m-r-5"></i> Delete Customer</h3>
                        </div>
                        <div class="modal-body">
                           <div class="row">
                              <div class="col-md-12">
                                 <form class="form-horizontal">
                                    <fieldset>
                                       <div class="col-md-12 form-group user-form-group">
                                          <label class="control-label">Delete Customer <?=$menu_name; ?></label>
                                          <div class="pull-right">
                                             <button type="button" class="btn btn-danger btn-sm"  data-dismiss="modal">NO</button>
                                             <a href="home.php" class="btn btn-add btn-sm">YES</a>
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
                     
                  </div>
                 
               </div> -->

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
        

   <?php
   
}

include 'template.php';

?>
