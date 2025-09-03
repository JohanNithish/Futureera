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

   $insert_vehicle=mysqli_query($conn,"INSERT INTO delivery_login set UserName = '$UserName', status = '$status', driver_name='$driver_name', vehicle_no = '$vehicle_no', vehicle_type = '$vehicle_type', sorting_order = '$sorting_order',  pincode = '$pincode',  Password = '$Password_encode', AddedDate = NOW() ");

      if($insert_vehicle)
   {
      $msg = 'Delivery Boy Added Successfully';
      header('Location:add-vehicle.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }

}

if($Submit=='Update')
{

   $update_vehicle=mysqli_query($conn,"update delivery_login set status = '$status', driver_name='$driver_name', vehicle_no = '$vehicle_no', vehicle_type = '$vehicle_type', sorting_order = '$sorting_order', pincode = '$pincode', UpdatedDate = NOW() where id='$ID' ");

      if($update_vehicle)
   {
      $msg = 'Delivery Boy updated Successfully';
      header('Location:add-vehicle.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}

if($act=='delete' && $id>0) 
{

    
    $vehicle_DeleteValues = mysqli_query($conn,"delete from delivery_login where id = '$ID' ");
   if($vehicle_DeleteValues)
   {
      $msg = 'Delivery Boy Details Deleted Successfully';
      header('Location:add-vehicle.php?msg='.$msg);
   }
   else
   {
      $msg = 'Could not able to delete try once again!!!';
      header('Location:add-vehicle.php?msg='.$msg);
   }

}
 
if($ID !='') {
$select_vehicle_id=mysqli_query($conn,"select * from  delivery_login where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_vehicle_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

?>
            <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>Add Delivery Boy </h1>
                  <small>Manage Delivery Boy</small>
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
                                 <label>Delivery Boy Name</label>
                                 <input type="text" class="form-control" placeholder="Driver Name" name="driver_name" value="<? echo stripslashes($driver_name);?>" >
                              </div>
                              <div class="form-group">
                                 <label>Vehicle No</label>
                                 <input type="text" class="form-control" placeholder="Vehicle Number" name="vehicle_no" value="<? echo $vehicle_no;?>" required>
                              </div>
                            
                              <div class="form-group">
                                 <label>Vehicle Type</label>
                                 <input type="text" class="form-control" placeholder="Vehicle Type" name="vehicle_type" value="<? echo $vehicle_type;?>">
                              </div>
                              

                              <div class="form-group">
                                 <label>Priority</label>
                                 <input type="number" class="form-control" id="sorting_order" placeholder="1" name="sorting_order" value="<? echo $sorting_order;?>">
                              </div>
                              
                           </div>
                           <div class="col-sm-6">
                           
                             <div class="form-group">
                                 <label>Phone Number(User Name)</label>
                                 <input type="text" class="form-control" placeholder="Phone Number" name="UserName" value="<? echo $UserName;?>" <? if($ID !='') { echo 'readonly'; } ?> required>
                              </div>
                                <div class="form-group">
                                 <label>Password</label>
                                 <input type="password" class="form-control" placeholder="Password" name="Password" value="<? echo $Password;?>" <? if($ID !='') { echo 'readonly'; } ?> required>
                              </div>
                              
                                <div class="form-group">
                                 <label>Pin Code</label>
                                 <select data-placeholder="Choose tags ..." name="pincode" id="pincode" class="chosen-select form-control validate[required]" required style="color:#000;font-weight: 600;">
    <option value="">Choose Pin Code</option>
     <? 
                   $pincode_sql=mysqli_query($conn,"select * from  shipping_cost where status = '1' ORDER BY id asc"); 
                  while($row_pincode=mysqli_fetch_array($pincode_sql))
                 {
                  ?>
    <option value="<?=$row_pincode['pincode']?>" <? if($row_pincode['pincode'] == $pincode) { ?>selected<? } ?>><? echo stripslashes($row_pincode['pincode']);?></option>
    <?
                  }
                  ?>
  </select>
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
                  <h1>List Vehicle</h1>
                  <small>Manage Vehicle</small>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       

                        <?  $select_vehicle=mysqli_query($conn,"select * from  delivery_login  order by id desc "); 

                        if(mysqli_num_rows($select_vehicle)>>0){ 

                         ?>

                           <div class="table-responsive">
                              <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th">S.No</th>
                                       <th class="list-table-th">Delivery Boy Name</th>
                                       <th class="list-table-th">Vehicle No</th>
                                       <th class="list-table-th">Pincode</th>
                                       <th class="list-table-th">Phone Number(User Name)</th>
                                       <th class="list-table-th">Status</th>                                 
                                       <th class="list-table-th">Action</th>
                                    </tr>
                                 </the ad>
                                 <tbody>
                                 <?   
                                 $SNo = 0;
                                 while($row_vehicle=mysqli_fetch_array($select_vehicle))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                  $veh_id=$row_vehicle['Id'];
                                 $UserName=$row_vehicle['UserName'];
                                 $driver_name=$row_vehicle['driver_name'];
                                  $pincode=$row_vehicle['pincode'];
                                 $vehicle_no=$row_vehicle['vehicle_no'];
                                 $vehicle_type=$row_vehicle['vehicle_type'];
                                 $status=$row_vehicle['status'];

                                 if($status == 1){
                                    $status='<span class="label-custom label label-default">Active</span>';
                                 }else{
                                     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                 }
                                

                                 ?>
                                    <tr>
                                       <td><?=$SNo; ?></td>
                                       <td><?=$driver_name; ?></td>
                                       <td><?=$vehicle_no; ?></td>
                                       <td><?=$pincode; ?></td>
                                       <td><?=$UserName; ?></td>
                                       <td><?=$status; ?></td>
                                       <td>

                                          <a href="add-vehicle.php?id=<?=$veh_id; ?>" class="btn btn-add btn-sm" ><i class="fa fa-pencil"></i></a>
                                          <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='add-vehicle.php?act=delete&id=<?=$veh_id; ?>' }"><i class="fa fa-trash-o"></i> </a>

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
