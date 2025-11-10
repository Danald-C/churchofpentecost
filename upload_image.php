<?php
session_start();
?>
<?php
@$housenumber = $_POST['housenumber'];
@$street = $_POST['street'];
@$area = $_POST['area'];
@$contactadd = $_POST['contactadd'];
@$telnum = $_POST['telnum'];
@$termsaggreement = $_POST['termsaggreement'];

@$title1 = $_POST['title'];
@$specifytitle = $_POST['specifytitle'];
@$titleoutside = $_POST['titleoutside'];
@$yesornoposit = $_POST['yesornoposit'];
@$position = $_POST['position'];

include("connection.php");

/*?>if( @mysql_query("INSERT INTO extrastoreroom(housenumber, street, area, contactaddress, telephonenumber, termsagreement) value('$housenumber', '$street', '$area', '$contactadd', '$telnum', '$termsaggreement') ") ){
			}else{
				echo "Something has got to be wrong..";
				}<?php 
mysql_query( "UPDATE extrastoreroom SET id='1' ")*/
				
				
	 mysql_query( "UPDATE extrastoreroom SET housenumber='$housenumber', street='$street', area='$area', contactaddress='$contactadd', telephonenumber='$telnum', termsagreement='$termsaggreement' WHERE id='1' " );

if($title1=="other"){
	if($specifytitle == "specify..." || $specifytitle == ""){
mysql_query( "UPDATE extrastoreroom SET title1='' WHERE id='1' " );
	}else{
	mysql_query( "UPDATE extrastoreroom SET title1='$specifytitle' WHERE id='1' " );
	}
	
}elseif($title1=="none"){
mysql_query( "UPDATE extrastoreroom SET title1='' WHERE id='1' " );
}else{
mysql_query( "UPDATE extrastoreroom SET title1='$title1' WHERE id='1' " );
}

if($titleoutside=="Outside of church" || $titleoutside==""){
mysql_query( "UPDATE extrastoreroom SET title2='' WHERE id='1' " );
}else{
mysql_query( "UPDATE extrastoreroom SET title2='$titleoutside' WHERE id='1' " );
}

if($yesornoposit=="no"){
mysql_query( "UPDATE extrastoreroom SET position='' WHERE id='1' " );
}else{
mysql_query( "UPDATE extrastoreroom SET position='$position' WHERE id='1' " );
}
	 	 
	 
				
				


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>( COP BAWC ) admin home</title>
<link rel="icon" type="image/png" href="images/pentecost_logo.png">
<link href="CSS/css.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css2.php" rel="stylesheet" type="text/css"   xml:space="preserve"  />
<link href="CSS/css.css" rel="stylesheet" type="text/css"   xml:space="preserve"  />

	<script type="text/javascript" src="js/jquery-pack.js"></script>
	<script type="text/javascript" src="js/jquery.imgareaselect.min.js"></script>
</head>
<body>
<? require_once("title&footer.php"); ?>
<div id="pagecontainer">
<div id="header">
<?
title();
?>
</div>
<div id="content">
<? 
menufuncfocus();
addmember();
?>
<?php if(isset($_POST['register'])){ 

 if( mysql_query( "UPDATE extrastoreroom SET id='1' ") ){
mysql_query( "UPDATE extrastoreroom SET housenumber='$housenumber', street='$street', area='$area', contactaddress='$contactadd', telephonenumber='$telnum', termsagreement='$termsaggreement' WHERE id='1' " );
	 }else{
		 echo "not successful".mysql_error();
		 }

?>
<p>&nbsp;</p>
<div id="contentbox">
        <div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>ACHIMOTA MEMBERS PERSONAL RECORD FORM.</h2></div>
     <table border="0" width="500px" align="center">
       <tr>
       <td width="15px">&nbsp;</td>
       <td align="center">
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:22px; background: #39F;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       </td>
       </tr>
       <tr>
       <td align="center" colspan="2">&nbsp;</td>
       </tr><tr><td colspan="2">
     <div style="background:#FFF; padding:.5em; margin:1em; border:#39F .1em solid; width:400px; height:350px;">
	<form name="photo" enctype="multipart/form-data" action="upload_image_handle.php" method="post">
    <table align="center">
       <tr>
       <td align="center" colspan="4"><h4>Picture Upload</h4><hr></td>
       </tr>
       <tr><td align="center">
<p>&nbsp;</p>
<p>&nbsp;</p>
	Photo <input type="file" name="image" size="30" /><br />
<p>&nbsp;</p>
<p>&nbsp;</p>
<a href="adminenglishfuncaddmember.php?pictureadded">No, I'll do this later!!</a>&nbsp;Or&nbsp;
    <input type="submit" name="upload" class="button" value="Upload" />
    </td></tr></table>
	</form>
    </div>
    </td></tr></table>
    </div>
<?php }else{ ?>
<p>&nbsp;</p>
<div id="contentbox">
        <div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>ACHIMOTA MEMBERS PERSONAL RECORD FORM.</h2></div>
     <table border="0" width="500px" align="center">
       <tr>
       <td width="15px">&nbsp;</td>
       <td align="center">
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:22px; background: #39F;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       </td>
       </tr>
       <tr>
       <td align="center" colspan="2">&nbsp;</td>
       </tr><tr><td colspan="2">
     <div style="background:#FFF; padding:.5em; margin:1em; border:#39F .1em solid; width:400px; height:350px;">
	<form name="photo" enctype="multipart/form-data" action="upload_image_handle.php" method="post">
    <table align="center">
       <tr>
       <td align="center" colspan="4"><h4>Picture Upload</h4><hr></td>
       </tr>
       <tr><td align="center">
<p>&nbsp;</p>
<p>&nbsp;</p>
	Photo <input type="file" name="image" size="30" /><br />
<p>&nbsp;</p>
<p>&nbsp;</p>
<a href="adminenglishfuncaddmember.php?pictureadded">No, I'll do this later!!</a>&nbsp;Or&nbsp;
    <input type="submit" name="upload" class="button" value="Change" />
    </td></tr></table>
	</form>
    </div>
    </td></tr></table>
    </div>
<?php } ?>
</div>
<div id="footer">
<? footer(); ?>
</div>
</div>

        


</body>
</html>