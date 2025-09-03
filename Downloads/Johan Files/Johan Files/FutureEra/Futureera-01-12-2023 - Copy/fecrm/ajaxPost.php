<?php include 'dilg/cnt/join.php';
$allData = $_POST['allData'];
$i = 1;
foreach ($allData as $key => $value) {
?>
<script>
$("#sets<?=$value; ?>").val('<?=$i; ?>');
</script>
<?
  $i++;
}

?>