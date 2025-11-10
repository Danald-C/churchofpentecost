<?php
ob_start();
?>
<?php
session_start();
?>
<? if(!isset($_SESSION['logoutname'])){ header("location: loginrequired.php"); } ?>

<? 
			$max_time = ini_get('max_execution_time');
if(isset($_SESSION['logoutname'])){
	header("Refresh: 3; URL=http://localhost/churchofpentecost/index.php");
	unset( $_SESSION['logoutname'], $_SESSION['loginname'], $_SESSION['loginpass'], $_SESSION['correctname'], $_SESSION['correctpass'], $_SESSION['adminfullname'], $_SESSION['admininfo'] );
					/*?>session_destroy();<?php */
	} ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>( COP BAWC ) admin logout</title>
<link rel="icon" type="image/png" href="images/pentecost_logo.png">
<link href="CSS/css.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css2.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css.css" rel="stylesheet" type="text/css"   xml:space="preserve"  />


</head>

<body>
<? require_once("title&footer.php"); ?>
<div id="pagecontainer">
<div id="header">
<? title();
?>
</div>
<div id="content">
<div id="loginbox">
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<table width="450px"><tr><td>&nbsp;</td>
<td><? preloader(); ?></td>
<td>&nbsp;</td>
</tr></table>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
</div>

</div>

<div id="footer">
<? footer(); ?>
</div>
</div>

 

</body>
</html>
<?php
ob_flush();
?>