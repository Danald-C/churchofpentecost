<?php
ob_start();
?>
<?php
session_start();
?>
<? if(!isset($_SESSION['logoutname'])){ header("location: adminenglishservice.php"); } ?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>( COP BAWC ) admin home</title>
<link rel="icon" type="image/png" href="images/pentecost_logo.png">
<link href="CSS/css.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css2.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css.css" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<!--<link href="CSS/css.css" rel="stylesheet" type="text/css"   xml:space="preserve"  />-->


<script type="text/javascript">
function getCalc(){
	var val1 = calcform.calcfig1.value;
	var fmula = calcform.formula.value;
	var val2 = calcform.calcfig2.value;
	var ans = eval(val1+fmula+val2)

document.getElementById("calcans").style.display='block'; //show other options
document.getElementById("answer").value=ans;

}
</script>
	


<script type="text/javascript">
function loadAns(){

	var ans = calcform.answer.value;
	var val1 = calcform.calcfig1.value=ans;
	var fmula = calcform.formula.value;
	var val2 = calcform.calcfig2.value="";

document.getElementById("calcans").style.display='none'; //Hide other options

}
</script>


<!--THESE ARE FOR DATE SELECTORS-->
<script type="text/javascript" src="JavaScript/script.js"></script>
<script type="text/javascript" src="JavaScript/jquery.js"></script>
<script type="text/javascript" src="JavaScript/validation.js"></script>
<script src="JavaScript/gen_validatorv4.js" type="text/javascript"></script>
<script src="JavaScript/jquery-1.9.1.min.js"></script>


</head>

<body>
<? include("connection.php"); ?>
<? require_once("title&footer.php"); ?>
<? require_once("functions_access.php"); ?>
<div id="pagecontainer">
<div id="header">
<?
title();
?>
</div>
<div id="content">
<?
        if(isset($_GET['accessbgtxt'])){ backgroundtext(); }
		elseif(isset($_GET['accessories'])){ backgroundwall(); }
		elseif(isset($_GET['accessbgwall'])){ backgroundwall(); }
		elseif(isset($_REQUEST['bgtxt'])){ processbgtxt(); }
		elseif(isset($_REQUEST['calc'])){ calculator(); }
		
		elseif(isset($_GET['information'])){ echo "Information"; } ?>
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
