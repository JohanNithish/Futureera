<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$bank_name = addslashes($bank_name);
$acc_no = addslashes($acc_no);
$branch = addslashes($branch);
$ifsc_code = addslashes($ifsc_code);
// $Password_encode = encrypt_decrypt('encrypt', $Password);

if($Submit=='Add')
{

 $insert_vehicle=mysqli_query($conn,"insert into bank set bank_name = '$bank_name',acc_no = '$acc_no',branch = '$branch',ifsc_code = '$ifsc_code',status = '$status',created_by = ".$_SESSION['USER_ID'].",created_datetime = NOW() $img_subqry");
       if($insert_vehicle)
    {
      $msg = 'Bank Details  Added Successfully';
       header('Location:add-bank.php?msg='.$msg);
   }
    else
    {
       $alert_msg = 'Could not able to add try once again!!!';
       echo "insert into bank set bank_name = '$bank_name',acc_no = '$acc_no',branch = '$branch',ifsc_code = '$ifsc_code',status = '$status',created_by = ".$_SESSION['USER_ID'].",created_datetime = NOW() $img_subqry";
    }

 }



if($Submit=='Update')
{


    $update_vehicle=mysqli_query($conn,"update bank set bank_name = '$bank_name',acc_no = '$acc_no',branch = '$branch',ifsc_code = '$ifsc_code',status = '$status',modify_by = ".$_SESSION['USER_ID']." ,modify_datetime = NOW() $img_subqry where id='$ID' ");

      if($update_vehicle)
    {
       $msg = 'Bank Details updated Successfully';
       header('Location:add-bank.php?msg='.$msg);
    }
    else
   {
       $alert_msg = 'Could not able to update try once again!!!';
    }

}

if($act=='delete' && $id>0) 
{

    
    $vehicle_DeleteValues = mysqli_query($conn,"delete from bank where id = '$ID' ");
   if($vehicle_DeleteValues)
   {
      $msg = 'Bank Details Deleted Successfully';
      header('Location:add-bank.php?msg='.$msg);
   }
   else
   {
      $msg = 'Could not able to delete try once again!!!';
      header('Location:add-bank.php?msg='.$msg);
   }

}
 
if($ID !='') {
$select_vehicle_id=mysqli_query($conn,"select * from  bank where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_vehicle_id);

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
                  <h1>Add Bank Details </h1>
                  <small>Manage Bank Details</small>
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
                                 <label>Bank Name</label>
                                 <input type="text" class="form-control" placeholder="Bank Name" name="bank_name" value="<? echo stripslashes($bank_name);?>"required>
                              </div>
                              <div class="form-group">
                                 <label>Account No</label>
                                 <input type="text" class="form-control" placeholder="Account Number" name="acc_no" value="<? echo $acc_no;?>" required>
                              </div>
                            
                              <div class="form-group">
                                 <label>Branch</label>
                                 <input type="text" class="form-control" placeholder="Branch" name="branch" value="<? echo $branch;?>"required>
                              </div>
                              

                              
                              
                           </div>
                           <div class="col-sm-6">
                           
                             
                                <div class="form-group">
                                 <label>IFSC Code</label>
                                 <input type="text" class="form-control" placeholder=" IFSC Code" name="ifsc_code" value="<? echo $ifsc_code;?>"required>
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
                  <h1>List Bank Details</h1>
                  <small>Manage Bank Details</small>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       

                        <?  $select_bank=mysqli_query($conn,"select * from  bank  order by id desc "); 

                        if(mysqli_num_rows($select_bank)>>0){ 

                         ?>

                           <div class="table-responsive">
                                <table class="table table-fluid dataTable" id="myTable">
                                 <thead>
                                    <tr class="info">
                                        <th class="list-table-th" style="display: none;">sno</th>
                                       <th class="list-table-th">S.No</th>
                                       <th class="list-table-th">Bank  Name</th>
                                       <th class="list-table-th">Account Number</th>
                                       <th class="list-table-th">Branch</th>
                                       <th class="list-table-th">IFSC Code</th>
                                       <th class="list-table-th">Status</th>                                 
                                       <th class="list-table-th">Action</th>
                                    </tr>
                                 </the ad>
                                 <tbody>
                                 <? 
                                  $sno = 0;

 
                                 $SNo = 0;
                                 while($row_vehicle=mysqli_fetch_array($select_bank))
                                   
                                 { 
                                     $sno = $sno+1; 
                                 $SNo = $SNo + 1; 
                                  $bank_id=$row_vehicle['id'];
                                 $bank_name=$row_vehicle['bank_name'];
                                 $acc_no=$row_vehicle['acc_no'];
                                  $branch=$row_vehicle['branch'];
                                 $ifsc_code=$row_vehicle['ifsc_code'];
                                 $status=$row_vehicle['status'];

                                 if($status == 1){
                                    $status='<span class="label-custom label label-default">Active</span>';
                                 }else{
                                     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                 }
                                

                                 ?>
                                    <tr>
                                        <td style="display: none;"><?=$sno; ?></td>
                                       <td><?=$SNo; ?></td>
                                       <td><?=$bank_name; ?></td>
                                       <td><?=$acc_no; ?></td>
                                       <td><?=$branch; ?></td>
                                       <td><?=$ifsc_code; ?></td>
                                      <td><a href="add-bank.php?id=<?=$bank_id; ?>&status_id=<?=$row_vehicle['status'] ?>"><?=$status; ?></a>
                                       </td>
                                       <td>

                                          <a href="add-bank.php?id=<?=$bank_id; ?>" class="btn btn-add btn-sm" ><i class="fa fa-pencil"></i></a>
                                          <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='add-bank.php?act=delete&id=<?=$bank_id; ?>' }"><i class="fa fa-trash-o"></i> </a>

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
