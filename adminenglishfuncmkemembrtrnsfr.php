<?php
session_start();
?>
<? if(!isset($_SESSION['logoutname'])){ header("location: adminenglishservice.php"); } ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>( COP BAWC ) admin home</title>
<link rel="icon" type="image/png" href="images/pentecost_logo.png">
<link href="CSS/css.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css2.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css.css" rel="stylesheet" type="text/css"   xml:space="preserve"  />

</head>

<body>
<? include("functions.php"); ?>
<? require_once("title&footer.php"); ?>
<div id="pagecontainer">
<div id="header">
<? title();
?>
</div>
<div id="content">
<? if(isset($_GET['engfuncmkemembrtrnsfr'])){ adminengfuncmkemembrtrnsfr(); }elseif(isset($_GET['accessories'])){ echo "Accessories"; }elseif(isset($_GET['information'])){ echo "Information"; } ?>
</div>
<div id="footer">
<? footer(); ?>
</div>
</div>


</body>
</html>
