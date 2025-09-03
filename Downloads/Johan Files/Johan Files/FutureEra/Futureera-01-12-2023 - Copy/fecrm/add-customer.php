<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$customer_name = addslashes($customer_name);
$mobile_number = addslashes($mobile_number);
$email = addslashes($email);
$contact_person = addslashes($contact_person);
$address = addslashes($address);
$street_2 = addslashes($street_2);
$city = addslashes($city);
$state = addslashes($state);
$pincode = addslashes($pincode);
if($Submit=='Add')
{

   $insert_customer=mysqli_query($conn,"insert into customer set customer_name = '$customer_name',mobile_number = '$mobile_number',email = '$email',contact_person = '$contact_person',address = '$address',city = '$city',state = '$state',gst_number='$gst_number',pincode = '$pincode',status = '$status',created_datetime = NOW() $img_subqry");

      if($insert_customer)
   {
      $msg = 'Customer Added Successfully';
      header('Location:add-customer.php?msg='.$msg);
   }
   else
 {



     $msg = 'Customer details  Not Added ';
      header('Location:add-employee.php?msg='.$msg);
 
 }
   

}

if($Submit=='Update')
{

   $update_customer=mysqli_query($conn,"update customer set customer_name = '$customer_name',mobile_number = '$mobile_number',email = '$email',contact_person = '$contact_person',address = '$address',city = '$city',state = '$state',gst_number='$gst_number',pincode = '$pincode',status = '$status',modify_datetime = NOW() $img_subqry where id='$ID'");

      if($update_customer)
   {
      $msg = 'Customer updated Successfully';
      header('Location:add-customer.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}

if($act=='delete' && $id>0) 
{

    
    $customer_DeleteValues = mysqli_query($conn,"delete from customer where id = '$ID' ");
   if($customer_DeleteValues)
   {
      $alert_msg = 'Customer Details Deleted Successfully';
      header('Location:add-customer.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:add-customer.php?alert_msg='.$alert_msg);
   }

}
 
if($ID !='') {
$select_customer_id=mysqli_query($conn,"select * from  customer where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_customer_id);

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
                  <h1>Add Customer </h1>
                  <small>Manage Customer</small>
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
                                 <label>Company/Customer Name</label>
                                 <input type="text" class="form-control" placeholder="Customer Name" name="customer_name" value="<? echo stripslashes($customer_name);?>" required>
                              </div>

                              <div class="form-group">
                                 <label>Contact Person</label>
                                 <input type="text" class="form-control" id="contact_person" placeholder="Contact Person" name="contact_person" value="<? echo $contact_person;?>">
                              </div>
                              <div class="form-group">
                                 <label>Mobile Number </label>
                                 <input type="text" class="form-control" placeholder=" Mobile Number" name="mobile_number" value="<? echo $mobile_number;?>">
                              </div>
                            
                              <div class="form-group">
                                 <label>Email</label>
                                 <input type="text" class="form-control" placeholder="Email" name="email" value="<? echo $email;?>">
                              </div>
                              

                              


                              <div class="form-group">
                                 <label>Address</label>
                                 <textarea class="form-control" rows="3" name="address" ><?=stripslashes($address)?></textarea>
                              </div>

                              

                           </div>
                           <div class="col-sm-6">
                           
                               <div class="form-group">
                                 <label>City</label>
                                 <input type="text" class="form-control" placeholder="City" name="city" value="<? echo $city;?>">
                              </div>

                               <div class="form-group">
                                 <label>State</label>
                                 <input type="text" class="form-control" placeholder="State" name="state" value="<? echo $state;?>">
                              </div>

                              

                               <div class="form-group">
                                 <label>Gst Number</label>
                                 <input type="text" class="form-control" placeholder="Gst Number" name="gst_number" value="<? echo $gst_number;?>">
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
                  <h1>List Customer</h1>
                  <small>Manage Customer</small>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       

                        <?  $select_customer=mysqli_query($conn,"select * from  customer  order by id desc "); 

                        if(mysqli_num_rows($select_customer)>>0){ 

                         ?>

                           <div class="table-responsive">
                              <table class="table table-fluid dataTable" id="myTable">
                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th" style="display: none;">sno</th>

                                       
                                       <th class="list-table-th">Customer<br>Name</th>
                                       <th class="list-table-th">Mobile Number</th>
                                        <th class="list-table-th">Email</th>
                                         <th class="list-table-th">Contact Person</th>
                                          <th class="list-table-th">Address</th>
                                           
                                       <th class="list-table-th">City<br>State</th>
                                        <th class="list-table-th">Gst<br>Number</th>
                                      
                                       
                                       <th class="list-table-th">Status</th>                                 
                                       <th  class="list-table-th">Action</th>
                                    </tr>
                                 </the ad>
                                 <tbody>
                                 <? 
                                 $sno = 0;

 
                                 $SNo = 0;
                                 while($row_customer=mysqli_fetch_array($select_customer))
                                   
                                 {
                                  $sno = $sno+1; 
                                  
                                  $cust_id=$row_customer['id'];
                                 $customer_name=$row_customer['customer_name'];
                                 $mobile_number=$row_customer['mobile_number'];
                                  $email=$row_customer['email'];
                                  $contact_person=$row_customer['contact_person'];
                                  $address=$row_customer['address'];
                                  $street_2=$row_customer['street_2'];
                                  $city=$row_customer['city'];
                                  $state=$row_customer['state'];
                                 $pincode=$row_customer['pincode'];
                                 $status=$row_customer['status'];
$gst_number=$row_customer['gst_number'];
                                 if($status == 1){
                                    $status='<span class="label-custom label label-default">Active</span>';
                                 }else{
                                     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                 }
                                

                                 ?>
                                    <tr>
                                       <td style="display: none;"><?=$sno; ?></td> 
                                      
                                       <td><?=$customer_name; ?></td>
                                       <td><?=$mobile_number; ?></td>
                                       <td><?=$email; ?></td>
                                       <td><?=$contact_person; ?></td>
                                       <td><?=$address; ?></td>
                                       
                                       <td><?=$city; ?><br><?=$state; ?></td>
                                       <td><?=$gst_number; ?></td>
                                    

                                      

                                       <td><a href="add-customer.php?id=<?=$cust_id; ?>&status_id=<?=$row_customer['status'] ?>"><?=$status; ?></a>
                                       </td>
                                       <td>

                                          <a href="add-customer.php?id=<?=$cust_id; ?>" class="btn btn-add btn-sm" ><i class="fa fa-pencil"></i></a>
                                          <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='add-customer.php?act=delete&id=<?=$cust_id; ?>' }"><i class="fa fa-trash-o"></i> </a>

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
