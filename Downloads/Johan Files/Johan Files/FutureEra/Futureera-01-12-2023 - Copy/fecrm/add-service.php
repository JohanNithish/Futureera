<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$company_name = addslashes($company_name);
$contact_person = addslashes($contact_person);
$mobile_number = addslashes($mobile_number);
$address = addslashes($address);

if($Submit=='Add')

{


// $slug_url = UniqueSlugGenerator('category', $category_name, 0);

   $insert_service=mysqli_query($conn,"INSERT INTO service set company_name = '$company_name', contact_person='$contact_person', mobile_number = '$mobile_number', address = '$address',status = '$status',created_datetime = NOW() ");

      if($insert_service)
   {
      $msg = 'Service Detail Added Successfully';
      header('Location:add-service.php?msg='.$msg);
   }
   else
   {
      $msg = 'service details  Not Added ';
      header('Location:add-service.php?msg='.$msg);
   }

}

if($Submit=='Update')
{

   $update_service=mysqli_query($conn,"update service set company_name = '$company_name', contact_person='$contact_person', mobile_number = '$mobile_number', address = '$address',status = '$status',modify_datetime = NOW() where id='$ID' ");

      if($update_service)
   {
      $msg = 'Service Details updated Successfully';
      header('Location:add-service.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}

if($act=='delete' && $id>0) 
{

    
    $service_DeleteValues = mysqli_query($conn,"delete from service where id = '$ID' ");
   if($service_DeleteValues)
   {
      $msg = 'Service Details  Deleted Successfully';
      header('Location:add-service.php?msg='.$msg);
   }
   else
   {
      $msg = 'Could not able to delete try once again!!!';
      header('Location:add-service.php?msg='.$msg);
   }

}
 
if($ID !='') {
$select_service_id=mysqli_query($conn,"select * from  service where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_service_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

?>
<style>
.dataTable > thead > tr > th{
  padding:10px 5px !important;
}
table.dataTable tbody th, table.dataTable tbody td{
  padding: 8px 3px !important;
  }

  </style>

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
                                 <label>Company Name</label>
                                 <input type="text" class="form-control" placeholder="Company Name" name="company_name" value="<? echo stripslashes($company_name);?>"required>
                              </div>
                              <div class="form-group">
                                 <label>Contact Person</label>
                                 <input type="text" class="form-control" placeholder=" Contact Person" name="contact_person" value="<? echo $contact_person;?>" >
                              </div>
                            
                              <div class="form-group">
                                 <label>Mobile Number</label>
                                 <input type="text" class="form-control" placeholder="Mobile Number" name="mobile_number" value="<? echo $mobile_number;?>">
                              </div>
                              

                              
                                
                              
                           </div>
                           <div class="col-sm-6">
                           
                              <div class="form-group">
                                 <label>Address</label>
                                 <textarea class="form-control" rows="2" name="address" ><?=stripslashes($address)?></textarea>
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

 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js" type="text/javascript"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.min.js" type="text/javascript"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js" type="text/javascript"></script>

  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
  <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" ></script>
             <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>List Service</h1>
                  <small>Manage Service</small>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       

                        <?  $select_service=mysqli_query($conn,"select * from  service  order by id desc "); 

                        if(mysqli_num_rows($select_service)>>0){ 

                         ?>

                           <div class="table-responsive">
                               <table class="table table-fluid dataTable" id="myTable">

                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th">S.No</th>
                                       <th class="list-table-th">Company Name</th>
                                       <th class="list-table-th">Contact Person</th>
                                       <th class="list-table-th">Mobile Number</th>
                                       <th class="list-table-th">Address</th>
                                       <th class="list-table-th">Status</th>                                 
                                       <th class="list-table-th">Action</th>
                                    </tr>
                                 </the ad>
                                 <tbody>
                                 <?   
                                 $SNo = 0;
                                 while($row_vehicle=mysqli_fetch_array($select_service))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                  $service_id=$row_vehicle['id'];
                                 $company_name=$row_vehicle['company_name'];
                                 $contact_person=$row_vehicle['contact_person'];
                                  $mobile_number=$row_vehicle['mobile_number'];
                                 $address=$row_vehicle['address'];
                                 $status=$row_vehicle['status'];

                                 if($status == 1){
                                    $status='<span class="label-custom label label-default">Active</span>';
                                 }else{
                                     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                 }
                                

                                 ?>
                                    <tr>
                                       <td><?=$SNo; ?></td>
                                       <td><?=$company_name; ?></td>
                                       <td><?=$contact_person; ?></td>
                                       <td><?=$mobile_number; ?></td>
                                       <td><?=$address; ?></td>
                                       <td><a href="add-service.php?id=<?=$service_id; ?>&status_id=<?=$row_vehicle['status'] ?>"><?=$status; ?></a>
                                       </td>
                                       <td>

                                          <a href="add-service.php?id=<?=$service_id; ?>" class="btn btn-add btn-sm" ><i class="fa fa-pencil"></i></a>
                                          <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='add-service.php?act=delete&id=<?=$service_id; ?>' }"><i class="fa fa-trash-o"></i> </a>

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
