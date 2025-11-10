<?php
session_start();
?>
<? if(!isset($_SESSION['logoutname'])){ header("location: adminakanservice.php"); } ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="CSS/css.css" rel="stylesheet" type="text/css" />
<link href="CSS/css.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css2.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />

</head>

<body>
<a href="adminlogoutsuccessfull.php" name="adminuserlogout">Logout</a>
OK
 <p>&nbsp;</p>
          <hr size="3px" color="#424242" />
          aldave estates 2012 Copy Rights &copy; All Rights Reserved.
</body>
</html>
