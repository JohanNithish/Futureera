<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

include "image-upload-script.php";
$Encrypted_pass_code = encrypt_decrypt('encrypt', $Password );
  $emp_name = addslashes($emp_name);
  $designation = addslashes($designation);
$usercode= addslashes($usercode);
  $email = addslashes($email);
  $address = addslashes($address);
  $phone_number = addslashes($phone_number);
  $Password = addslashes($Password);
  $type=addslashes($type);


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
                                 elseif($type == 2){
                                     $user_type=3; 
                                 }
                                 elseif($type == 3){
                                     $user_type=4; 
                                 }
                                 elseif($type == 4){
                                     $user_type=5; 
                                 }
                                 elseif($type == 5){
                                     $user_type=6; 
                                 }
                                 else{
                                     $user_type=7; 
                                 }
                                 







// usercode='$usercode',emp_name = '$emp_name', designation = '$designation',gender ='$gender', email = '$email', address = '$address', phone_number = '$phone_number',UserName = '$phone_number', pass_code = '$pass_code', type = '$type',status = '$status', created_datetime = NOW() $img_subqry
if($Submit=='Add')
{

$mysql="select * from user where (phone_number='$phone_number');";
$res=mysqli_query($conn,$mysql);
 $total_row = mysqli_num_rows($res);
if(mysqli_num_rows($res) == 0)
{

   $insert_product=mysqli_query($conn,"insert into user set user_type='$user_type',emp_name = '$emp_name',usercode ='$usercode',designation = '$designation',gender ='$gender', email = '$email', address = '$address', phone_number = '$phone_number',UserName = '$phone_number', Password = '$Encrypted_pass_code', type = '$type',status = '$status',created_by=".$_SESSION['USER_ID'].",created_datetime = NOW() $img_subqry");

if($insert_product){

$msg = 'Employee details Added Successfully ';
      header('Location:list-employee.php?msg='.$msg);


 }
 else
 {



     $alert_msg = 'Employee details  Not Added ';
      header('Location:add-employee.php?alert_msg='.$alert_msg);
 
 }
 }
 else{
   $alert_msg = 'Mobile number already exist ';
      header('Location:add-employee.php?alert_msg='.$alert_msg);
}
}
if($Submit=='Update')
{

$select_product_image=mysqli_query($conn,"select * from  user where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_product_image);

if($path1 !='')
   { 
      if($img_rows['image1'] !='')
      {

        unlink('uploads/'.$img_rows['image1']);
        unlink('uploads/'.$img_rows['thumb_image1']);

            }
    }

    if($path2 !='')
   { 
      if($img_rows['image2'] !='')
      {

        unlink('uploads/'.$img_rows['image2']);
        unlink('uploads/'.$img_rows['thumb_image2']);

            }
    }

    if($path3 !='')
   { 
      if($img_rows['image3'] !='')
      {

        unlink('uploads/'.$img_rows['image3']);
        unlink('uploads/'.$img_rows['thumb_image3']);

            }
    }

    if($path4 !='')
   { 
      if($img_rows['image4'] !='')
      {

        unlink('uploads/'.$img_rows['image4']);
        unlink('uploads/'.$img_rows['thumb_image4']);

            }
    }

   $update_product=mysqli_query($conn,"update user set emp_name = '$emp_name', designation = '$designation',gender ='$gender', email = '$email', address = '$address',phone_number = '$phone_number', UserName = '$phone_number', Password = '$Encrypted_pass_code', type = '$type',status = '$status',modify_by=".$_SESSION['USER_ID'].", modify_datetime = NOW() $img_subqry where id='$ID' ");


      if($update_product)
   {
      $msg = 'Employee Detail Updated Successfully';
      header('Location:list-employee.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
   }

}


if($ID !='') {
$select_product_id=mysqli_query($conn,"select * from  user where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_product_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$Password = encrypt_decrypt('decrypt',$Password);
}

?>

<!-- <body onLoad="getcategory(<?=$rcategory_id?>)"> -->
  <body onLoad="show_b2b(val=0); <? if($ID > 0) { ?>getcategory(<?=$rcategory_id?>); getsubcategory(<?=$rcategory_id?>, <?=$category_id?>); show_b2b(val=<?=$product_type ?>); <? } ?> ">
            <section class="content-header">
               <div class="header-icon">
                   <i class="hvr-buzz-out fa fa-list"></i>
               </div>
               <div class="header-title">
                  <h1>Add Employee </h1>
                    <small>List Employee</small></a>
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
                                 <label>Emp Code</label>
                                 <input type="text" class="form-control" id="usercode" placeholder="Emp Code" name="usercode" value="<? echo $usercode;?>"readonly >
                              </div>



                              <div class="form-group">
                                 <label> Emp Name</label>
                                 <input type="text" class="form-control" id="emp_name" placeholder="Emp Name" name="emp_name" value="<? echo $emp_name;?>"required>
                              </div>



                              <div class="form-group">
                                 <label>Designation</label>
                                 <input type="text" class="form-control" id="designation" placeholder="Designation" name="designation" value="<? echo $designation;?>"required>
                              </div>

                               <div class="form-check" style="padding: 6px 0px;">
                                 <label>Gender</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="gender" value="1" <? if($gender =='' || $gender =='1' ) { echo 'checked'; } ?> >MALE</label>
                                 <label class="radio-inline"><input type="radio" name="gender" value="0" <? if($gender =='0' ) { echo 'checked'; } ?>>FEMALE</label>
                              </div>

                                <div class="form-group">
                                 <label>Email</label>
                                 <input type="email" class="form-control" id="email"  name="email" value="<? echo $email;?>"required>
                              </div>


 <div class="form-group">
                                 <label>Address</label>
                                 <textarea class="form-control" rows="2" name="address" ><?=stripslashes($address)?></textarea>
                              </div>





                          </div>

 <div class="col-sm-6">
                               


                                <div class="form-group">
                                 <label>Phone Number</label>
                                 <input type="text" minlength="10" maxlength="10" class="form-control" id="phone_number" placeholder="Phone Number" name="phone_number" value="<? echo $phone_number;?>"required>
                              </div>

                                <div class="form-group">
                                 <label>Password</label>
                                 <input type="Password" class="form-control" id="pass_code" placeholder="Password" name="Password" value="<? echo $Password;?>"required>
                              </div>

                              <div class="form-check">
                                 <label>Employee Type</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="type" value="0" <? if($type =='' || $type =='0' ) { echo 'checked'; } ?> >Sales</label>
                                 <label class="radio-inline"><input type="radio" name="type" value="1" <? if($type =='' || $type =='1'  ) { echo 'checked'; } ?>>Service</label>
                                 <label class="radio-inline">
                                 <input type="radio" name="type" value="2" <? if($type =='' || $type =='2' ) { echo 'checked'; } ?> >Sales <b>& </b>Service</label><br>

                                 <label class="radio-inline">
                                 <input type="radio" name="type" value="3" <? if($type =='' || $type =='3' ) { echo 'checked'; } ?> >Sales Admin</label>
                                 
                                 <label class="radio-inline"><input type="radio" name="type" value="4" <? if($type =='' || $type =='4'  ) { echo 'checked'; } ?>>Service Admin</label>
                                 <label class="radio-inline">
                                 <input type="radio" name="type" value="5" <? if($type =='' || $type =='5' ) { echo 'checked'; } ?> >Sales <b>& </b>Service Admin</label>








                              </div><br>









<div class="form-check" style="padding: 6px 0px;">
                                 <label>Status</label><br>
                                 <label class="radio-inline">
                                 <input type="radio" name="status" value="1" <? if($status =='' || $status =='1' ) { echo 'checked'; } ?> >Active</label>
                                 <label class="radio-inline"><input type="radio" name="status" value="0" <? if($status =='0' ) { echo 'checked'; } ?>>Inactive</label>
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
