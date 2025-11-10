<?php
session_start();
?>
<? if(!isset($_SESSION['correctname'])){ header("location: loginrequired.php"); } ?>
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
<? include('title&footer.php');
include('connection.php');

$name = $_SESSION['correctname'];
$pass = $_SESSION['correctpass'];
$memberid = $_SESSION['admininfo'];
	//////////////////////////////////////////////////////////////////////////
		$query = mysql_query(" SELECT * FROM addmember WHERE memberid = '$memberid' ");
		$admininfo = mysql_fetch_array($query);
		$title1 = $admininfo['title1'];
		$title2 = $admininfo['title2'];
		$fname = $admininfo['firstname'];
		$mname = $admininfo['middlename'];
		$lname = $admininfo['lastname'];
		/////////////////////////////////////////
?>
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
            <td>
            You are</td>
            <td> <h4 style="color:#0C3; font-style: italic;">Successfully</h4></td>
            <td>
             logged in.<img src="images/images/correct_07.png" width="17" height="18" alt="successful" />
             </td></tr>
             <tr>
             <td colspan="3"><font size="2"><i><b>Note:</b>You will be responsible for every change made to every member's record. It is highly adviced that you make sure you're logged out when finished for security reasons.</i></font><br /><p>Please choose a <b>service</b> group to enter.
			<?
			$_SESSION['logoutname'] = $name;
			$_SESSION['logoutpass'] = $pass;
			?></td>
          </tr>
          <tr>
          <td colspan="3">
          <form method="post" action="servicepagehandle.php">
            <select name="servicepage" class="selectinput" id="service page">
              <option>Choose a service</option>
              <option value="englishservice">ENGLISH SERVICE</option>
            </select>
            <input name="choose service" type="submit" class="button" id="button" value="  ENTER  " />
          </form>
          </td>
          </tr>
        </table>
    <p>&nbsp;</p>
</div>
</div>

<div id="footer">
<? footer(); ?>
</div>
</div>

</body>
</html>
