<?php
ob_start();
?>
<?php
session_start();
?>
<? if(!isset($_SESSION['correctname'])){ header("location: loginrequired.php"); } ?>

<? 
			$max_time = ini_get('max_execution_time');
if(isset($_SESSION['correctname'])){
	$name = $_SESSION['correctname'];
	$pass = $_SESSION['correctpass'];
				header("Refresh: 3; URL=http://localhost/churchofpentecost/home.php");
				$_SESSION['incorrectpass'] = $name;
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
<? require_once("title&footer.php");
 ?>
<div id="pagecontainer">
<div id="header">
<? title(); ?>
</div>
<div id="contentlogin">
<div id="loginbox">
<p>&nbsp;</p>
    <p><h3 align="center">Enter Admin login details below.</h3></p>
    <form id="form1" name="form1" method="post" action="unexistinguserhandle.php">
    <table border="0" align="center">
    <tr>
    <td><p>
            <label for="name">Name:</label>
            </p>
            </td>
            <td>
            <input name="name" type="text" class="textinput" id="name" value="<? echo $name; ?>" disabled="disabled" />
            </td>
          </tr>
            <tr>
            <td><p>
                  <label for="pass">Password:</label>
                  </p>
              </td>
                  <td>
                  <p>
                  <input name="pass" type="password" class="textinput" id="pass" value="<? echo $pass; ?>" disabled="disabled" />
                  </p>
                  </td>
          </tr>
                  <tr>
                  <td align="center" colspan="2">
                  <p>
                  <input name="Submit" type="submit" class="button" id="submit" value="     Log In:     " disabled="disabled" />
                  </p>
                  </td>
                  </tr>
                  <tr>
                  <td>&nbsp;</td>
                  <td>
                  <? preloader(); ?>
            </td>
                  </tr>
                  </table>
            </form>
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