<?php
session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="CSS/css.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css.css" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css2.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<style type="text/css">
<!--
body {
	background-color: #E3E3E3;
}
-->
</style>
<script type="text/JavaScript">
<!--
function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}
//-->
</script>
</head>

<body onload="MM_preloadImages('images/images/images/Logo.gif')">
<?php
include('connection.php');
?>
<p>&nbsp;</p>
<p>&nbsp;</p>
<table width="754" height="434" align="center">
  <tr>
    <td height="422" valign="top" bgcolor="#FFFFFF" class="tdbg"><table width="728" height="419" border="0" align="center">
      <tr>
        <td height="26" valign="top">&nbsp;&nbsp;&nbsp;<a href="index.php"><img src="images/images/Logo.gif" width="194" height="26" border="0" id="Image1" onmouseover="MM_swapImage('Image1','','images/images/images/Logo.gif',1)" onmouseout="MM_swapImgRestore()" /></a></td>
      </tr>
      <tr>
        <td height="356" valign="top"><p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <table width="200" border="0" align="center">
          <tr>
            <td><? 	$name = $_POST['name'];
	$pass = $_POST['pass'];
if(isset($_REQUEST['Submit'])){ ?>
<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="150" height="30">
  <param name="movie" value="flash/Loading.swf" />
  <param name="quality" value="high" />
  <embed src="flash/Loading.swf" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="150" height="30"></embed>
</object>
<?	
$max_time = ini_get('max_execution_time');
		$query = mysql_query(" SELECT * FROM adminlogin WHERE username = '$name' AND password = '$pass'");
			if(mysql_num_rows($query)>0){
				header("Refresh: $max_time; URL=http://localhost/churchofpentecost/home.php");
					$_SESSION['loginname'] = $name;
					$_SESSION['loginpass'] = $pass;
				}else{
header("Refresh: $max_time; URL=http://localhost/churchofpentecost/incorrectpass.php");
					}
	} ?>
                </td>
          </tr>
        </table>        <p>&nbsp;</p>
          </td>
      </tr>
      <tr>
        <td valign="top"><hr size="3px" color="#424242" /></td>
      </tr>
      <tr>
        <td height="2" valign="top">aldave estates 2012 Copy Rights &copy; All Rights Reserved.</td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
