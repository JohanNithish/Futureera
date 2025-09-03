<?
ob_start();
ob_clean();
session_start();
if($_SESSION['USER_ID']=='') header('Location:index.php');

include 'dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);

$rcategory_id=$_GET['rcategory_id'];
$CategoryId=$_GET['category_id'];
$callsubcatfunction=$_GET['callsubcatfunction'];

if($rcategory_id !=''){
$select_category_name=mysqli_query($conn,"select * from  category where category_name='$rcategory_id' ");
$row_rcatname=mysqli_fetch_array($select_category_name);

$rcategory_id =stripslashes($row_rcatname['id']);
}
?>

<select name="category_id[]" id="category_id" class="form-control" <? if($callsubcatfunction == 1) { ?>onChange="getsubcategory(<?=$rcategory_id; ?>, this.value);" <? } ?> style="width:95%;" required>
  <option value="" <? if($category_id == '') { ?>selected<? } ?>>Select Brand</option>

    

  <? $fetch_pcat_id=mysqli_query($conn,"select * from subcategory where rcategory_id='$rcategory_id' and category_id = '0' order by sorting_order asc"); 
   
   	  if(mysqli_num_rows($fetch_pcat_id)>>0){ 
						
						
						while($pcat_id_details=mysqli_fetch_array($fetch_pcat_id))
						{
						?>
  <option value="<?=$pcat_id_details['category_name']?>" <? if($pcat_id_details['category_name'] == $CategoryId) { ?>selected<? } ?> >
  <?=stripslashes($pcat_id_details['category_name']);?>
  </option>
  <? } 
	}
						else
						{
							?>
  <option value=""> No Category Found</option>
  <?
	}
?>
</select>
