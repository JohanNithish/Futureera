<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

$category_name = addslashes($category_name);

  
if($Submit=='Add')
{

$mysql="select * from category where category_name='$category_name'";
 $res=mysqli_query($conn,$mysql);
  $total_row = mysqli_num_rows($res);
 if(mysqli_num_rows($res) == 0)
 {

   $insert_menu=mysqli_query($conn,"INSERT INTO category set category_name = '$category_name',created_by=".$_SESSION['USER_ID'].",created_datetime = NOW() $subQry ");


      if($insert_menu)
   {
      $msg = 'Menu Added Successfully';
      header('Location:manage-menu.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }
}
else{
   $alert_msg = 'Menu Type already exist ';
       header('Location:manage-menu.php?alert_msg='.$alert_msg);
}
}


if($Submit=='Update')
{

$mysql="select * from category where category_name='$category_name'";
 $res=mysqli_query($conn,$mysql);
  $total_row = mysqli_num_rows($res);
 if(mysqli_num_rows($res) == 0)
 {

   $update_menu=mysqli_query($conn,"update category set category_name = '$category_name',modified_by=".$_SESSION['USER_ID'].",modified_datetime = NOW() $subQry where id='$ID' ");


      if($update_menu)
   {
      $msg = 'Menu Updated Successfully';
      header('Location:manage-menu.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }
   }
else{
   $alert_msg = 'Menu Type already exist ';
       header('Location:manage-menu.php?alert_msg='.$alert_msg);
}

}

if($act=='delete' && $id>0) 
{


    $menu_DeleteValues = mysqli_query($conn,"delete from category where id = '$ID' ");
   if($menu_DeleteValues)
   {
      $alert_msg = 'Menu Details Deleted Successfully';
      header('Location:manage-menu.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:manage-menu.php?alert_msg='.$alert_msg);
   }

}
 

if($ID !='') {
$select_menu_id=mysqli_query($conn,"select * from  category where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_menu_id);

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
                  <h1>Add Item </h1>
                  <small>Manage Item</small>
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
                                 <label>Item Name</label>
                                 <input type="text" class="form-control" placeholder="Item Name" name="category_name" value="<? echo stripslashes($category_name);?>" required>
                              </div>
                             
                            
                           
                           
                              
                           
                             
                           </div>
                           <div class="col-sm-6">
                           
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
                  <h1>List Item</h1>
                  <small>Manage Item</small>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                     

                        <?  $select_menu=mysqli_query($conn,"select * from  category order by id desc "); 

                        if(mysqli_num_rows($select_menu)>>0){ 

                         ?>
             


                           <div class="table-responsive">
                             <table class="table table-fluid dataTable" id="myTable">
                                 <thead>
                                    <tr class="info">
                                      <th class="list-table-th" style="display: none;">sno</th>
                                       <th class="list-table-th">Item</th>
                                       <th class="list-table-th">Status</th>                                 
                                       <th class="list-table-th">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                 <?   
                                  $sno = 0;
                                 while($row_menu=mysqli_fetch_array($select_menu))
                                   
                                 { 
                                 $sno = $sno+1;
                                 $menu_id=$row_menu['id'];
                                  $menu_name=$row_menu['category_name'];
                              
                                 $status=$row_menu['status'];

                                 if($status == 1){
                                    $status='<span class="label-custom label label-default">Active</span>';
                                 }else{
                                     $status='<span class="label-danger label label-default">Inactive</span>'; 
                                 }
                                

                                 ?>
                                    <tr>
                                        <td style="display: none;"><?=$sno; ?></td>
                                       <td><?=$menu_name; ?></td>
                                     
                                       <td><?=$status; ?></td>
                                       <td>

                                          <a href="manage-menu.php?id=<?=$menu_id; ?>" class="btn btn-add btn-sm" ><i class="fa fa-pencil"></i></a>
                                           <?$select_menu_category=mysqli_query($conn,"select * from  subcategory where rcategory_id='$menu_id' ");
 $total_menu = mysqli_num_rows($select_menu_category);
if($total_menu == 0)
 {?>



                                          <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-menu.php?act=delete&id=<?=$menu_id ?> ' }"><i class="fa fa-trash-o"></i> </a><?}?>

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
