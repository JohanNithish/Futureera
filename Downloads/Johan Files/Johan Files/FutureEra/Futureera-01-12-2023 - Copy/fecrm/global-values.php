<?php
date_default_timezone_set("Asia/Kolkata");
global $curr_date;
$curr_date = date('Y-m-d');
$Pagename=basename($_SERVER['PHP_SELF']);

if($_SESSION['USER_ID'] > 0)
{
	// signed in user global values starts
	global $GAdminid;
	global $GAdminname;
	global $GAdmintype;
	global $GTeam_Name;
	
	$Global_User_Details = mysql_fetch_object(mysql_query("select * from users where id = '".$_SESSION['USER_ID']."'"));
	$Gid = $Global_User_Details->Id;
	$Gtype = $Global_User_Details->user_type;
	$Gname = $Global_User_Details->username;
	$Gteam_id = $Global_User_Details->team_id;
	
	if($Gtype == 0) { $user_type_value = 'Master Admin'; }
	if($Gtype == 2) { $user_type_value = 'Admin'; }
	if($Gtype == 3) { $user_type_value = 'Marketing Executive'; }
	if($Gtype == 4) { $user_type_value = 'Finance Team'; }
	
	$GAdminid=$_SESSION['USER_ID'];
	$GAdminname=$_SESSION['USER_NAME'];
	$GAdmintype=$_SESSION['TYPE'];
	$GTeam_Name=$user_type_value;
	
	/*global $GAddaction;
	global $GEditaction;
	global $GDeleteaction;
	if($user_type == 0 || $user_type == 2)
	{
		$GAddaction = 1;
		$GEditaction = 1;
		$GDeleteaction = 1;
	}
	
	if($user_type == 0)*/
	
	
		
}

global $SubadminQRY1;
global $SubadminQRY2;
global $SubadminQRY3;
if($_SESSION['USER_ID'] > 0 && ($_SESSION['USER_TYPE'] =='3' || $_SESSION['USER_TYPE'] =='4') )
{
	$SubadminQRY1 = "and (created_by='".$_SESSION['USER_ID']."' or assigned_to like '".$_SESSION['USER_ID']."' or assigned_to like '%, ".$_SESSION['USER_ID'].",%' or assigned_to like '".$_SESSION['USER_ID'].",%' or assigned_to like '%, ".$_SESSION['USER_ID']."')";
	
	$SubadminQRY2 = "and created_by='".$_SESSION['USER_ID']."'";
}
?>