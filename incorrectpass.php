<?php
session_start();
?>
<? if(!isset($_SESSION['incorrectpass'])){ header("location: loginrequired.php"); }else{ session_destroy(); } ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>( COP BAWC ) admin login</title>
<link rel="icon" type="image/png" href="images/pentecost_logo.png">
<script src="http://code.jquery.com/jquery-1.7.min.js"></script>
<script src="JavaScript/script.js"></script>
<link href="CSS/css.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css2.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css.css" rel="stylesheet" type="text/css"   xml:space="preserve"  />


</head>

<body>
<? $uname = $_SESSION['incorrectpass']; ?>
<? require_once("title&footer.php");
 ?>
<div id="pagecontainer">
<div id="header">
<? title(); ?>
</div>
<div id="content">
            <div id="loginbox">
    		<p>&nbsp;</p>
    		<p><h3 align="center">Enter Admin login details below.</h3></p>
			<form id="form1" name="form1" method="post" action="unexistinguserhandle.php">
            <table border="0" align="center">
    		<tr>
    		<td>
    		<p>
            <label for="name">Name:</label>
            </p>
            </td>
            <td>
            <input name="name" type="text" class="textinput" id="name" value="<? echo $uname; ?>" />
            </td>
          </tr>
            <tr>
            <td><p>
             <label for="pass">Password:</label>
                  </p>
              </td>
              <td>
              <p>
             <input name="pass" type="password" class="textinput" id="pass" /><br />
             &nbsp;<font color="#FF0000">Password is incorrect.</font>
             </p>
                  </td>
          </tr>
                  <tr>
                  <td align="center" colspan="2">
                  <p>
                  <input name="Submit" type="submit" class="button" id="submit" value="     Log In:     " />
                  </p>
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
