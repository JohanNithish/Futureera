<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$area = addslashes(clean($area));

if($Submit=='Add')
{

// $slug_url = UniqueSlugGenerator('category', $category_name, 0);

   $insert_pincode=mysqli_query($conn,"INSERT INTO shipping_cost set area = '$area', pincode = '$pincode', status = '$status', shipping_amount = '$shipping_amount', created_datetime = NOW() ");


      if($insert_pincode)
   {
      $msg = 'Pin Code Added Successfully';
      header('Location:manage-pincode.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }

}


if($Submit=='Update')
{


   $update_pincode=mysqli_query($conn,"update shipping_cost set area = '$area', pincode = '$pincode', status = '$status', shipping_amount = '$shipping_amount', modified_datetime = NOW() $subQry where id='$ID' ");


      if($update_pincode)
   {
      $msg = 'Pin Code Updated Successfully';
      header('Location:manage-pincode.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}

if($act=='delete' && $id>0) 
{

    
    $pincode_DeleteValues = mysqli_query($conn,"delete from shipping_cost where id = '$ID' ");
   if($pincode_DeleteValues)
   {
      $msg = 'Pin Code Deleted Successfully';
      header('Location:manage-pincode.php?msg='.$msg);
   }
   else
   {
      $msg = 'Could not able to delete try once again!!!';
      header('Location:manage-pincode.php?msg='.$msg);
   }

}
 

if($ID !='') {
$select_pincode=mysqli_query($conn,"select * from  shipping_cost where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_pincode);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

?>
            <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>Add Pin Code </h1>
                  <small>Manage Pin Code</small>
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
                                 <label>Area</label>
                                 <input type="text" class="form-control" placeholder="Area" name="area" value="<? echo stripslashes($area);?>" required>
                              </div>
                              <div class="form-group">
                                 <label>Pin Code</label>
                                 <input type="number" class="form-control" placeholder="Pin Code" name="pincode" value="<? echo $pincode;?>" required>
                              </div>
                              <div class="form-group">
                                 <label>Shipping Cost</label>
                                 <input type="number" class="form-control" placeholder="Shipping Cost" name="shipping_amount" value="<? echo $shipping_amount;?>" required>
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
                  <h1>List Pin Code</h1>
                  <small>Manage Pin Code</small>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       

                        <?  $select_pincode=mysqli_query($conn,"select * from  shipping_cost order by id desc "); 

                        if(mysqli_num_rows($select_pincode)>>0){ 

                         ?>
             


                           <div class="table-responsive">
                              <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th">S.No</th>
                                       <th class="list-table-th">Area</th>
                                       <th class="list-table-th">PinCode</th>
                                       <th class="list-table-th">Shipping Amount</th>
                                       <th class="list-table-th">Status</th>                                 
                                       <th class="list-table-th">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                 <?   
                                 $SNo = 0;
                                 while($row_pincode=mysqli_fetch_array($select_pincode))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                 $pincode_id=$row_pincode['id'];
                                  $area=$row_pincode['area'];
                                 $pincode=$row_pincode['pincode'];
                                 $shipping_amount=$row_pincode['shipping_amount'];
                                 $status=$row_pincode['status'];

                                 if($status == 1){
                                    $status='<span class="label-custom label label-default">Active</span>';
                                 }else{
                                     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                 }
                                

                                 ?>
                                    <tr>
                                       <td><?=$SNo; ?></td>
                                       <td><?=$area; ?></td>
                                        <td><?=$pincode; ?></td>
                                        <td><?=$shipping_amount; ?></td>
                                       <td><?=$status; ?></td>
                                       <td>


                                          <a href="manage-pincode.php?id=<?=$pincode_id; ?>" class="btn btn-add btn-sm" ><i class="fa fa-pencil"></i></a>
                                          <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-pincode.php?act=delete&id=<?=$pincode_id ?> ' }"><i class="fa fa-trash-o"></i> </a>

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
