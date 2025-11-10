<?php
ob_start();
?>
<?php
session_start();
?>
<? if(!isset($_SESSION['logoutname'])){ header("location: servicepagehandle.php"); } ?>

<?
require_once("connection.php");
$adminmemberid = $_SESSION['admininfo'];
	//////////////////////////////////////////////////////////////////////////
		$query = mysql_query(" SELECT * FROM addmember WHERE memberid = '$adminmemberid' ");
		$admininfo = mysql_fetch_array($query);
		$title1 = $admininfo['title1'];
		$title2 = $admininfo['title2'];
		$fname = $admininfo['firstname'];
		$mname = $admininfo['middlename'];
		$lname = $admininfo['lastname'];
		/////////////////////////////////////////
		$adminsession = "formenu";
header("Refresh: 3; URL=http://localhost/churchofpentecost/adminenglishservicepage.php?adminsess=".$adminsession); 
$logoutname = $_SESSION['logoutname'];
$logoutpass = $_SESSION['logoutpass'];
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
<? require_once("title&footer.php"); ?>
<div id="pagecontainer">
<div id="header">
<? title(); ?>
</div>
<div id="contentlogin">
<div id="loginbox">
<div style="background:#FFF; padding:.1em;">
<table align="center"><tr><td>Welcome!</td><td> <h4><? echo "$title1 $title2 $fname $mname $lname."; ?></h4></td></tr></table>
</div>
<p>&nbsp;</p>
          <table width="345" height="202" border="0" align="center">
          <tr>
            <td width="67">
            You are</td>
            <td width="131"> <h4 style="color:#0C3; font-style: italic;">Successfully</h4></td>
            <td width="133">
             logged in.<img src="images/images/correct_07.png" width="17" height="18" alt="successful" />
             </td></tr>
             <tr>
             <td colspan="3"><font size="2"><i><b>Note:</b>You will be responsible for every change made to every member's record. It is highly adviced that you make sure you're logged out when finished for security reasons.</i></font><br /><p>Please choose a <b>service</b> group to enter.</td>
          </tr>
          <tr>
          <td colspan="3">
          <form method="post" action="adminenglishservice.php">
            <select name="select" disabled="disabled" class="selectinput" id="select">
              <option>Please choose a service</option>
              <option selected="selected">ENGLISH SERVICE</option>
              <option>AKAN SERVICE</option>
            </select>
            <input name="choose service" type="submit" disabled="disabled" class="button" id="button" value="  ENTER  " />
          </form></td></tr>
          <tr><td colspan="2" align="center">
          <? preloader(); ?>
          </td>
          </tr>
        </table>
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