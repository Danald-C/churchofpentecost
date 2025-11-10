<?php
ob_start();
?>
<?php
session_start();
?>
<? if(!isset($_SESSION['loginname'])){ header("location: loginrequired.php"); } ?>

<?php
include('connection.php');
?>

<? 	
if(isset($_SESSION['loginname'])){
	$name = $_SESSION['loginname'];
	$pass = $_SESSION['loginpass'];
		$query = mysql_query(" SELECT * FROM adminlogin WHERE username = '$name' AND password = '$pass'");
			if(!mysql_num_rows($query)>0){
				header("location: incorrectpass.php");
				$_SESSION['incorrectpass'] = $name;
				}else{
		/*$query1 = mysql_query(" SELECT * FROM adminlogin LEFT JOIN administrators ON adminlogin.adminid = administrators.adminid WHERE adminlogin.username = '$name' AND adminlogin.password = '$pass' AND administrators.adminid = '$secondaryid' ");*/
		
					header("location: adminloginsuccessfull.php");
					$_SESSION['correctname'] = $name;
					$_SESSION['correctpass'] = $pass;
					unset($_SESSION['incorrectpass']);
					}
	} ?>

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