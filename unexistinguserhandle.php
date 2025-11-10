<?php
ob_start();
?>
<?php
session_start();
?>
<? if(!isset($_REQUEST['Submit'])){ header("location: index.php"); } ?>

<?php
include('connection.php');
?>

<?
            $name = $_POST['name'];
			$pass = $_POST['pass'];
if(!isset($_REQUEST['Submit'])){
	header("location: home.php");
	}else{
		$query1 = mysql_query(" SELECT username FROM adminlogin WHERE username = '$name'");
		$query2 = mysql_query(" SELECT * FROM adminlogin WHERE username = '$name' AND password = '$pass' ");
		$secid = mysql_fetch_array($query2);
		$adminid = $secid['adminid'];
		$query3 = mysql_query(" SELECT * FROM adminlogin LEFT JOIN administrators ON adminlogin.adminid = administrators.adminid WHERE adminlogin.username = '$name' AND adminlogin.password = '$pass' AND administrators.adminid = '$adminid' ");
		$adminidtomemid = mysql_fetch_array($query3);
		$memberid = $adminidtomemid['memberid'];
		if($name == "" || $pass == ""){
				header("location: index.php");
				}elseif(!mysql_num_rows($query1)>0){
				header("location: unexistinguser.php");
				$_SESSION['unexuser'] = $name;
				}elseif(!mysql_num_rows($query2)>0){
					header("location: incorrectpass.php");
					$_SESSION['incorrectpass'] = $name;
					}else{
					header("location: incorrectpasshandle.php");
					$_SESSION['loginname'] = $name;
					$_SESSION['loginpass'] = $pass;
					$_SESSION['admininfo'] = $memberid;
					unset($_SESSION['unexuser']);
					unset($_SESSION['incorrectpass']);
					}
		}
      ?>  

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>( COP BAWC ) admin login</title>
<link rel="icon" type="image/png" href="images/pentecost_logo.png">
<link href="CSS/css.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css2.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css.css" rel="stylesheet" type="text/css"   xml:space="preserve"  />


</head>

<body>
<? include("functions.php"); ?>
<? include("validation.php");
 require_once("CSS/css2.php");
 require_once("CSS/css.php");
 require_once("title&footer.php");
 ?>
<div id="pagecontainer">
<div id="header"></div>
<div id="content"></div>
<div id="footer">
<? footer(); ?>
</div>
</div>
</body>
</html>
<?php
ob_flush();
?>