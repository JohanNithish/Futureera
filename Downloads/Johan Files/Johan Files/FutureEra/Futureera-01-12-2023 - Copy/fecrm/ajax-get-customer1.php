<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
$customerId = $_POST['cus_id'];

$select_customer=mysqli_query($conn,"select * from  customer where id='$customerId' ");
$Row_Customer=mysqli_fetch_array($select_customer);

echo $Row_Customer['contact_person'];

?>