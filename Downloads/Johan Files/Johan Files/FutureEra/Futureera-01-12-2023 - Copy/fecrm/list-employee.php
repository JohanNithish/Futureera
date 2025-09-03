<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$StatusId=$_GET['status_id'];

if($StatusId !='')
{

if($StatusId == 0)
{
$StatusId = 1;

}
else{
  $StatusId = 0;
}

   $update_status=mysqli_query($conn,"update user set status = '$StatusId' where id='$ID' ");

      if($update_status)
   {
      $msg = 'Status has been changed Successfully';
      header('Location:list-employee.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}
if($act=='delete' && $id>0) 
{

$select_product_image=mysqli_query($conn,"select * from  user where id='$ID' "); 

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
    

    

    $product_DeleteValues = mysqli_query($conn,"delete from user where id = '$ID' ");
   if($product_DeleteValues)
   {
      $alert_msg = 'Employee Details Deleted Successfully';
      header('Location:list-employee.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:list-employee.php?alert_msg='.$alert_msg);
   }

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
                  <h1>List employee</h1>
                 <small>Add employee</small></a>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       

                        <?  $select_product=mysqli_query($conn,"select * from  user where user_type !=0 order by id desc"); 

                        if(mysqli_num_rows($select_product)>>0){ 

                         ?>


    <?php    if($msg !=''){ ?>
                            <div class=" alert alert-success alert-dismissible" role="alert">
                            
                                <strong> <?php echo $msg; ?></strong>

                        
                            </div><?php    } ?>


                           <div class="table-responsive">
                               <table class="table table-fluid dataTable" id="myTable">
                                 <thead>
                                    <tr class="info">
                                      <th class="list-table-th" style="display: none;">sno</th>
                                       <th class="list-table-th">Emp Code</th>
                                       <th class="list-table-th">Emp Name</th>
                                       <th class="list-table-th">Designation</th>
                                       <th class="list-table-th">Gender</th>
                                           <th class="list-table-th">Email</th>
                                       
                                       <th class="list-table-th">Address</th>
                                        <th class="list-table-th">Phone Number</th>
                                        <th class="list-table-th">Password</th>
                                        <th class="list-table-th">Type</th>

                                       <th class="list-table-th">Status</th>                                 
                                       <? if($_SESSION['user_type'] == '0') { ?> <th  class="list-table-th" width="25%">Action</th><? } ?>
                                    </tr>
                                 </thead>
                                 <tbody>
                                  <?   

                                    $sno = 0;
                                 while($row_product=mysqli_fetch_array($select_product))
                                   
                                 { 
                                 $sno = $sno+1;
                                  $employ_id=$row_product['Id'];
                                  $usercode=$row_product['usercode'];
                                  $emp_name=$row_product['emp_name'];
                                  $designation=$row_product['designation'];
                                  $gender=$row_product['gender'];
                                   $email=$row_product['email'];
                                    $address=$row_product['address'];
                                  $phone_number=$row_product['phone_number'];
                                  $Password=$row_product['Password'];
                                  $type=$row_product['type'];
                                  
                                  $status=$row_product['status'];

                                  $decrypted_pwd = encrypt_decrypt('decrypt',$row_product['Password']);
                                  
 if($type == 0){
                                    $type='Sales';
                                 }elseif($type == 1){
                                     $type='Service'; 
                                 }  
                                 elseif($type == 2){
$type='Sales & Service';
}
elseif($type == 3){
$type='Sales Admin';
}
elseif($type == 4){
$type='Service Admin';
}
elseif($type == 5){
$type='Sales & Service Admin';
}








                                 if($gender == 1){
                                  $gender='male';
                                 }
                                 else{
                                  $gender='female';
                                 }

                                 

                                 if($status == 1){
                                    $status='<span class="label-custom label label-default">Active</span>';
                                 }else{
                                     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                 }

                                

                               

                                 ?>
                                    <tr>
             <td style="display: none;"><?=$sno; ?></td>
                                       <td><?=$usercode; ?></td>
                                       <td><?=$emp_name; ?></td>
                                       <td><?=$designation; ?></td>
                                       <td><?=$gender; ?></td>
                                       <td><?=$email; ?></td>
                                        <td><?=$address; ?></td>
                                        <td><?=$phone_number; ?></td>
                                       <td><?=$decrypted_pwd; ?></td>
                                       <td><?=$type; ?></td>

                                       <td><a href="list-employee.php?id=<?=$employ_id; ?>&status_id=<?=$row_product['status'] ?>"><?=$status; ?></a>
                                       </td>
                                       
                                        <? if($_SESSION['user_type'] == '0') { ?> <td>
                                            
                                     <a href="view-employee.php?id=<?=$employ_id; ?>" class="btn btn-add btn-sm" ><i class="hvr-buzz-out fa fa-eye"></i> </a>
                                       <a href="add-employee.php?id=<?=$employ_id; ?>" class="btn btn-add btn-sm" ><i class="fa fa-pencil"></i></a>
                                      <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-employee.php?act=delete&id=<?=$employ_id ?> ' }"><i class="fa fa-trash-o"></i> </a> <? } ?>

                                       </td>
                                    </tr>
                                    
                                 <? } ?>
                                  
                                 </tbody>
                              </table>
           
                           </div>

                        <? } ?>

    </tr>
  
  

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
