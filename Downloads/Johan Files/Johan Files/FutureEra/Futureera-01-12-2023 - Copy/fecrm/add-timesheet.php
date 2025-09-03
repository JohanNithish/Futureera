<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

include "image-upload-script.php";
// $Encrypted_pass_code = encrypt_decrypt('encrypt', $Password );
//   $emp_name = addslashes($emp_name);
//   $designation = addslashes($designation);
// $usercode= addslashes($usercode);
//   $email = addslashes($email);
//   $address = addslashes($address);
//   $phone_number = addslashes($phone_number);
//   $Password = addslashes($Password);
//   $type=addslashes($type);

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d h:i:s');

      $Max_User_Id = mysqli_fetch_object(mysqli_query($conn,"SHOW TABLE STATUS WHERE `Name` = 'user'"));
  // $custtype= 'kweb'; 

  if($Max_User_Id->Auto_increment > 0)
  {
    $max_user_id = $Max_User_Id->Auto_increment;
  }
  else
  {
    $max_user_id ='10000';
  }
  $usercode = 'FE-EMP'.$max_user_id;
if($type == 0){
                                    $user_type=1;
                                 }
                                 
                                 elseif($type == 1){
                                     $user_type=2; 
                                 }
                                 else{

                                   $user_type=3; 
                                 }

// usercode='$usercode',emp_name = '$emp_name', designation = '$designation',gender ='$gender', email = '$email', address = '$address', phone_number = '$phone_number',UserName = '$phone_number', pass_code = '$pass_code', type = '$type',status = '$status', created_datetime = NOW() $img_subqry
if($Submit=='Add')
{



   $insert_timesheet=mysqli_query($conn,"insert into time_sheet set timesheet_date='$timesheet_date',client_name = '$client_name',location ='$location',contact_name = '$contact_name',designation ='$designation', phone_number = '$phone_number', email = '$email', product_service = '$product_service',value='$value',remarks='$remarks',created_by=".$_SESSION['USER_ID'].",created_datetime = '$currentTime'");

if($insert_timesheet){

$msg = 'Time Sheet Added Successfully ';
      header('Location:list-timesheet.php?msg='.$msg);


 }
 else
 {



     $msg = 'Time Sheet Not Added ';
      header('Location:add-employee.php?msg='.$msg);
 
 }
 

}
if($Submit=='Update')
{




   $update_product=mysqli_query($conn,"update time_sheet set timesheet_date='$timesheet_date',client_name = '$client_name',location ='$location',contact_name = '$contact_name',designation ='$designation', phone_number = '$phone_number', email = '$email', product_service = '$product_service',value='$value',remarks = '$remarks', modify_by=".$_SESSION['USER_ID'].", modify_datetime = '$currentTime' where id='$ID' ");


      if($update_product)
   {
      $msg = 'Time Sheet Updated Successfully';
      header('Location:list-timesheet.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}


if($ID !='') {
$select_product_id=mysqli_query($conn,"select * from  time_sheet where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_product_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

?>

<!-- <body onLoad="getcategory(<?=$rcategory_id?>)"> -->
  <body onLoad="show_b2b(val=0); <? if($ID > 0) { ?>getcategory(<?=$rcategory_id?>); getsubcategory(<?=$rcategory_id?>, <?=$category_id?>); show_b2b(val=<?=$product_type ?>); <? } ?> ">
            <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>Add Time Sheet </h1>
                    <small>List Time Sheet</small></a>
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
                        <div class="panel-body" >

                           <form action="#" method="post" enctype="multipart/form-data" name="form1">
                            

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
                             <? /*   <h5 class="list-title">Menu Info</h5> */ ?>
                              


<div class="form-group">
                                 <label>Date</label>
                                  <input type="date" class="form-control" id="timesheet_date" placeholder="" name="timesheet_date" value="<? echo $timesheet_date;?>"required>
                                
                              </div>

                              <div class="form-group">
                                 <label> Client name</label>
                                 <input type="text" class="form-control" id="client_name" placeholder="" name="client_name" value="<? echo $client_name;?>"required>
                              </div>



                              <div class="form-group">
                                 <label>Location</label>
                                 <input type="text" class="form-control" id="location" placeholder="" name="location" value="<? echo $location;?>">
                              </div>

                              <div class="form-group">
                                 <label>Contact Person Name</label>
                                 <input type="text" class="form-control" id="contact_name" placeholder="" name="contact_name" value="<? echo $contact_name;?>">
                              </div>
                               <div class="form-group">
                                 <label>Designation</label>
                                 <input type="text" class="form-control" id="designation" placeholder="" name="designation" value="<? echo $designation;?>">
                              </div>

                               </div>

 <div class="col-sm-6">
                               


                                <div class="form-group">
                                 <label>Phone Number</label>
                                 <input type="text" class="form-control" id="phone_number" placeholder="" name="phone_number" value="<? echo $phone_number;?>">
                              </div>
                               <div class="form-group">
                                 <label>Email</label>
                                 <input type="text" class="form-control" id="email" placeholder="" name="email" value="<? echo $email;?>">
                              </div>

                                <div class="form-group">
                                 <label>Product / Service</label>
                                 <input type="text" class="form-control" id="product_service" placeholder="" name="product_service" value="<? echo $product_service;?>">
                              </div>

                              <div class="form-group">
                                 <label>Values</label>
                                 <input type="text" class="form-control" id="value" placeholder="Values" name="value" value="<? echo $value;?>">
                              </div>

                             

 <div class="form-group">
                                 <label>Remarks</label>
                                 <textarea class="form-control" rows="2" name="remarks" ><?=stripslashes($remarks)?></textarea>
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


            <!-- Main content -->
          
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
    var strURL="fetch-category.php?rcategory_id="+rcategory_id+"&callsubcatfunction=1&category_id=<?=$CategoryId?>";
      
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

    function getsubcategory(rcategory_id, category_id) {    
     //alert(rcategory_id);
    var strURL="fetch-subcategory.php?rcategory_id="+rcategory_id+"&category_id="+category_id+"&subcategory_id=<?=$subcategory_id?>";
      
    var req = getXMLHTTP();
    
    if (req) {
      
      req.onreadystatechange = function() {
        if (req.readyState == 4) {
          // only if "OK"
          if (req.status == 200) {            
            document.getElementById('Subcategory_ID').innerHTML=req.responseText;   
            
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
  function show_b2b(val) {  
  document.getElementById("b2b_form").style.display = 'none';  

  if(val == '1'){
document.getElementById("b2b_form").style.display = 'revert'; 
  }
else{
  document.getElementById("b2b_form").style.display = 'none';  
}

}
  </script>

   <?php
   
}

include 'template.php';

?>
