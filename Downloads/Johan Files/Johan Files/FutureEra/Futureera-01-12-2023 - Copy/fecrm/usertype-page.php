<?

$_SESSION['USER_ID'] = $_COOKIE['UUSER_ID'];
$_SESSION['UserName'] = $_COOKIE['UUserName'];
$_SESSION['user_type'] = $_COOKIE['Uuser_type'];
$_SESSION['emp_name'] = $_COOKIE['Uemp_name'];
if($_SESSION['USER_ID']=='' ) header('Location:index.php');


if($_SESSION['user_type'] == 0  ){   header('Location:home.php'); }
if($_SESSION['user_type'] == 1  ){   header('Location:list-quotation.php'); }
if($_SESSION['user_type'] == 2  ){   header('Location:list-sales.php'); }
if($_SESSION['user_type'] == 3  ){   header('Location:list-quotation.php'); }
if($_SESSION['user_type'] == 4  ){   header('Location:home.php'); }

if($_SESSION['user_type'] == 5  ){   header('Location:home.php'); }
if($_SESSION['user_type'] == 6  ){   header('Location:home.php'); }

?>