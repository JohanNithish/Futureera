<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];



if($Submit=='Submit')
{

if($emp_wise == '0') {
  $subqry1 = "";
} else {
if($emp_id !=''){
  $subqry1 = "and created_by = ".$emp_id."";
}else{
   $subqry1 = "";
}
}


// if($Submit=='Submit'){
// $subquery2 = "select * from admission 
// where create_datetime between fromDate and endDate 
// order by create_datetime desc";
// }
if($fromDate !='' && $endDate !='')
  {
  
    $subquery2 =" and (date(timesheet_date) BETWEEN '".$fromDate."' and '".$endDate."')";
  }

}


if($act=='delete' && $id>0) 
{

    $timesheet_DeleteValues = mysqli_query($conn,"delete from time_sheet where id = '$ID' ");
   if($timesheet_DeleteValues)
   {
      $msg = 'Time Sheet Deleted Successfully';
      header('Location:list-timesheet.php?msg='.$msg);
   }
   else
   {
      $msg = 'Could not able to delete try once again!!!';
      header('Location:list-timesheet.php?msg='.$msg);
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
                  <h1>List Time Sheet</h1>
                 <small>Add Time Sheet</small></a>
               </div>
            </section>
            <!-- Main content -->

            <? if($_SESSION['user_type'] == '0') { ?> <form action="#" method="post" enctype="multipart/form-data" name="form1">
           
            <div class="col-sm-3" style="padding :25px 0px 13px 30px;">

                                 <input type="radio" name="emp_wise" value="0" <? if($emp_wise =='' || $emp_wise =='0' ) { echo 'checked'; } ?> onclick="showemployee(0);"> All Employees</label>
                                 <label class="radio-inline"><input type="radio" name="emp_wise" value="1" <? if($emp_wise =='1' ) { echo 'checked'; } ?>  onclick="showemployee(1);">Employee wise</label>
                            
            </div>
            <div class="col-sm-3" style="padding :25px 0px 13px 30px;" id="emp_time">
            <select name="emp_id" id="emp_id" class="form-control" >
                  <option value="">Select Employees</option>
                  <? 
                   $sql=mysqli_query($conn,"select * from  user where user_type != '0' ORDER BY id asc"); 
                  while($row=mysqli_fetch_array($sql))
                 {
                  ?>
                  <option value="<?=$row['Id']?>" <? if($row['Id'] == $emp_id) { ?>selected<? } ?> ><? echo stripslashes($row['emp_name']);?></option>
                  <?
                  }
                  ?>
                  </select>


            </div>



            <div class="col-md-3" style="padding :19px 0px 13px 30px;">
                    <div class="form-group">

                     <label> Start Date</label>
                      <input type='date' class='dateFilter' value='<?php if(isset($_POST['fromDate'])) echo $_POST['fromDate']; ?>' name='fromDate'><br>
 
<label>&nbsp&nbspEnd Date</label>
      <input type='date' class='dateFilter' value='<?php if(isset($_POST['endDate'])) echo $_POST['endDate']; ?>' name='endDate'>
<!--   -->                      
                    </div>
                  </div>
             <div class="col-sm-3"  style="padding :19px 0px 13px 30px;">
             <input type="submit" class="submitbox btn btn-success" name="Submit" value="Submit">
            </div>
         </form><?}?>


            <section class="content">
   

               <div class="row">
                <div class="col-sm-12" style="margin-bottom:20px; ">
                            
                            <a href="add-timesheet.php" class="submitbox btn btn-success" style="float: right;margin-right:30px;">Add TimeSheet +</a>
                            </div>
                 
                  <div class="col-sm-12">
                     <div class="panel panel-bd lobidrag">
                      
                        <div class="panel-body">
                       

                        <?  $select_timesheet=mysqli_query($conn,"select * from  time_sheet where 1=1 $subqry1 $subquery2 order by id desc "); 

                        if(mysqli_num_rows($select_timesheet)>>0){ 

                         ?>


    <?php    if($msg !=''){ ?>
                            <div class=" alert alert-success alert-dismissible" role="alert">
                            
                                <strong> <?php echo $msg; ?></strong>

                        
                            </div><?php    } ?>


                           <div class="table-responsive">
                              <table class="table table-fluid" id="myTable">
                                 <thead>

                                    <tr class="info">
                                           <th class="list-table-th" style="display: none;">sno</th>
                                       <th class="list-table-th"> <a class="btn table-btn  width-70" style="color: white;font-size: bold; ">Date</th>
                                       <th class="list-table-th">Emp<br>Name</th>
                                       <th class="list-table-th">Client<br>Name</th>
                                       <th class="list-table-th">Location</th>
                                       <th class="list-table-th">Contact<br>Person </th>
                                        <th class="list-table-th">Designation</th>
                                         <th class="list-table-th">Phone<br>Number</th>
                                           <th class="list-table-th">Email</th>
                                       
                                      
                                       
                                        <th class="list-table-th">Product/ Service</th>
                                          <th class="list-table-th">Values</th>
                                         <th class="list-table-th">Remarks</th>
                                                                      
                                     <!--   <th class="list-table-th" style="width:20%;">Action</th> -->
                                    </tr>
                                 </thead>
                                 <tbody>
                                  <?   
   $sno = 0;
                                  $SNo = 0;
                                  if($offset ==0)
                                  {
                                  $SNo = 0;
                                  }
                                  else
                                  {
                                  $SNo = $offset;
                                  }

                                 while($row_timesheet=mysqli_fetch_array($select_timesheet))
                                   
                                 { 
                                     
 $sno = $sno+1;
 
                                  $SNo = $SNo + 1; 
                                  $timesheet_id=$row_timesheet['id'];
                                  $timesheet_date=$row_timesheet['timesheet_date'];
                                  $client_name=$row_timesheet['client_name'];
                                  $value=$row_timesheet['value'];
                                  $location=$row_timesheet['location'];
                                  $contact_name=$row_timesheet['contact_name'];
                                   $designation=$row_timesheet['designation'];
                                    $phone_number=$row_timesheet['phone_number'];
                                  $email=$row_timesheet['email'];
                                  $product_service=$row_timesheet['product_service'];
                                  $created_by=$row_timesheet['created_by'];
                                   $remarks=$row_timesheet['remarks'];

                                   $select_emp=mysqli_query($conn,"select * from  user where Id='$created_by' ");
                                  $row_emp=mysqli_fetch_array($select_emp);

                                  $emp_name =stripslashes($row_emp['emp_name']);
                               
                                 ?>
                                    <tr>
                                       <td style="display: none;"><?=$sno; ?></td>
                                       <td><?=date('d-m-y', strtotime($timesheet_date))?></td>
                                       <!-- <td><?=$timesheet_date; ?></td> -->
                                        <td><?=$emp_name; ?></td>
                                       <td><?=$client_name; ?></td>
                                       <td><?=$location; ?></td>
                                       <td><?=$contact_name; ?></td>
                                         <td><?=$designation; ?></td>
                                        <td><?=$phone_number; ?></td>
                                          <td><?=$email; ?></td>
                                      
                                        <td><?=$product_service; ?></td>
                                      <td><?=$value; ?></td>
                                     <td><?=$remarks; ?></td>
                                      

                                      
                                     <!--   <td>
                                     <a href="view-timesheet.php?id=<?=$timesheet_id; ?>" class="btn btn-add btn-sm" ><i class="hvr-buzz-out fa fa-eye"></i> </a>

                                  <a href="add-timesheet.php?id=<?=$timesheet_id; ?>" class="btn btn-add btn-sm" ><i class="fa fa-pencil"></i></a>

                                  <a href="#" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-timesheet.php?act=delete&id=<?=$timesheet_id ?> ' }"><i class="fa fa-trash-o"></i> </a>

                                       </td> -->
                                    </tr>
                                    
                                 <? } ?>
                                  
                                 </tbody>
                              </table>
           
                           </div>

                        <? } ?>

  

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

   
 document.getElementById("emp_time").style.display = 'none'; 
    function showemployee(val) {  
  document.getElementById("emp_time").style.display = 'none';  

  if(val == '1'){
document.getElementById("emp_time").style.display = 'revert'; 
  }
else{
  document.getElementById("emp_time").style.display = 'none';  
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
