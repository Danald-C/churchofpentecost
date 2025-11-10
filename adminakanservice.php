<?php
session_start();
?>
<? if(!isset($_SESSION['logoutname'])){ header("location: servicepagehandle.php"); } ?>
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
<p>&nbsp;</p>
<p>&nbsp;</p>
<table width="754" height="434" align="center">
  <tr>
    <td height="422" valign="top" bgcolor="#FFFFFF" class="tdbg"><table width="728" height="419" border="0" align="center">
      <tr>
        <td height="26" valign="top">&nbsp;&nbsp;&nbsp;<a href="index.php"><img src="images/images/Logo.gif" width="194" height="26" border="0" id="Image1" onmouseover="MM_swapImage('Image1','','images/images/images/Logo.gif',1)" onmouseout="MM_swapImgRestore()" /></a></td><td align="right"><a href="adminlogoutsuccessfull.php" name="adminuserlogout">Logout</a></td>
      </tr>
      <tr><td>&nbsp;</td></tr>
      <tr>
        <td height="356" valign="top"><p>&nbsp;</p>
          <p>&nbsp;</p>
          <table width="345" height="202" border="0" align="center">
          <tr>
            <td height="169" valign="top">Welcome! <b>Name</b>
            <br /><p>You are <font class="succ-mess-home-intro">Successfully</font> logged in.<br /><p><br /><p><font size="2"><i><b>Note:</b>You will be responsible for every change made to every member's record. It is highly adviced that you make sure you're logged out when finished for security reasons.</i></font><br /><p>Please choose a <b>service</b> group to enter.
            </td>
          </tr>
          <tr>
          <td width="278" height="26">
          <form method="post" action="adminenglishservice.php">
            <select name="select" id="select" disabled="disabled">
              <option>Please choose a service</option>
              <option>ENGLISH SERVICE</option>
              <option selected="selected">AKAN SERVICE</option>
            </select>
            <input type="submit" name="choose service" id="button" value="  ENTER  " disabled="disabled" />
          </form>
          <div id='facebook' >
             <div id='block_1' class='facebook_block'></div>
             <div id='block_2' class='facebook_block'></div>
             <div id='block_3' class='facebook_block'></div>
		</div>
<? header("Refresh: 3; URL=http://localhost/churchofpentecost/adminakanservicepage.php"); ?>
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
