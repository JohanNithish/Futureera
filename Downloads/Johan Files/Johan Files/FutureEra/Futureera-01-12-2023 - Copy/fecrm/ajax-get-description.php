<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
$descId = $_POST['model_name'];

// echo$descId;
$select_desc=mysqli_query($conn,"select * from  subcategory where category_name='$descId' ");
// echo "select * from  subcategory where category_name='$descId'";
$Row_desc=mysqli_fetch_array($select_desc);

// echo $Row_desc;
echo $Row_desc['notes'];

?>