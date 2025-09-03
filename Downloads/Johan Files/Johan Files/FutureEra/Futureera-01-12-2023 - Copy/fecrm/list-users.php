<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];


if($act=='delete' && $ID>0)
{
  //deleting rows from table

    $del_rows = mysqli_query($conn,"delete from registration where id = '$ID' ");
   if($del_rows)
   {
      $msg = 'User Details Deleted Successfully';
      header('Location:list-users.php?msg='.$msg);
   }
   else
   {
      $msg = 'Could not able to delete try once again!!!';
      header('Location:list-users.php?msg='.$msg);
   }

}


include "pagination/pagination.php";


  $entries_per_page=10;

  $page = (isset($_GET['page'])?$_GET['page']:1);


  $result=mysqli_query($conn,"select * from  registration order by id desc"); 
  $num_rows = mysqli_num_rows($result);
  $total_pages = ceil($num_rows/$entries_per_page);

  $pagination = pagination_six($total_pages,$page);

  $offset = (($page * $entries_per_page) - $entries_per_page);                    


?>

             <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>List Registered Users</h1>
                 <a href=""> <small>Registered Users</small></a>
               </div>
            </section>
            <!-- Main content -->
            <section class="content">
               <div class="row">
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       

                        <?  $sel_values=mysqli_query($conn,"select * from registration order by id desc limit $offset,$entries_per_page"); 

                        if(mysqli_num_rows($sel_values)>>0){ 

                         ?>


    <?php    if($msg !=''){ ?>
                            <div class=" alert alert-success alert-dismissible" role="alert">
                            
                                <strong> <?php echo $msg; ?></strong>

                        
                            </div><?php    } ?>


                           <div class="table-responsive">
                              <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                 <thead>
                                    <tr class="info">
                                       <th class="list-table-th">Cus.No</th>
                                       <th class="list-table-th">Name</th>
                                       <th class="list-table-th">Email</th>
                                       <th class="list-table-th">Mobile No / Username</th>
                                       <th class="list-table-th">Address</th>
                                       <th class="list-table-th">Pincode</th>
                                       <th class="list-table-th">Status</th>                                 
                                       <th class="list-table-th">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                  <?   

                                  $SNo = 0;
                                  if($offset ==0)
                                  {
                                  $SNo = 0;
                                  }
                                  else
                                  {
                                  $SNo = $offset;
                                  }

                                 while($rows_values=mysqli_fetch_array($sel_values))
                                   
                                 { 
                                  $SNo = $SNo + 1; 
                                  $user_id=$rows_values['id'];
                                  $name=$rows_values['name'];
                                  $lname=$rows_values['lname'];
                                  $email=$rows_values['email'];
                                  $mobile=$rows_values['mobile'];
                                  $address=$rows_values['address'];
                                  $zipcode=$rows_values['zipcode'];
                                  $is_active=$rows_values['is_active'];

                                  
                                  if($is_active == 1){
                                    $is_active='<span class="label-custom label label-default">Active</span>';
                                 }else{
                                     $is_active='<span class="label-danger label label-default">Inactive</span>'; 
                                 }
                                

                                 ?>
                                    <tr>
                                       <td><?=$SNo; ?></td>
                                       <td><?=$name; ?> <?=$lname; ?></td>
                                       <td><?=$email; ?></td>
                                        <td><?=$mobile; ?></td>
                                        <td><?=$address; ?></td>
                                       <td><?=$zipcode; ?></td>
                                       <td><?=$is_active; ?></td>
                                       <td>

                                  
                                  <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-users.php?act=delete&id=<?=$user_id?> ' }"><i class="fa fa-trash-o"></i> </a>

                                       </td>
                                    </tr>
                                    
                                 <? } ?>
                                  
                                 </tbody>
                              </table>
           
                           </div>

                        <? } ?>

                                  <? if($num_rows > 10) { ?>
  <tr>
    <td height="50" valign="middle"><?=$pagination;?></td>
  </tr>
  <? } ?>
    </tr>
  
  <?   if($num_rows ==0) { ?>
  <tr>
    <td height="50" class="pagination_text">No Products Found</td>
  </tr>
  <?
  }
  ?>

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

   <?php
   
}

include 'template.php';

?>
