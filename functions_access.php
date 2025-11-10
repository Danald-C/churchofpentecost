<?php

function backgroundwall(){ 

menuaccessmain();
bgwall();
?>
<p>&nbsp;</p>

<div class="contentbox">
        <div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>BACKGROUND IMAGE.</h2></div>
     <table width="500px" align="center"><tr><td>
     <div style="background:#FFF; padding:.5em; margin:1em; border:#39F .1em solid; width:400px; height:350px;">
	<form enctype="multipart/form-data" method="post" action="adminenglishservicepage.php">
    <table align="center">
       <tr>
       <td align="center" colspan="4"><h4>Picture Upload</h4><hr></td>
       </tr>
       <tr><td align="center">
<p>&nbsp;</p>
<p>&nbsp;</p>
	Photo <input type="file" name="bg_image" size="30" /><br />
<p>&nbsp;</p>
<p>&nbsp;</p>
<a href="adminenglishservicepage.php?later=skip">No, I'll do this later!!</a>&nbsp;Or&nbsp;
    <input type="submit" name="upload" class="button" value="Upload" />
    </td></tr></table>
	</form>
    </div>
    </td></tr></table>
    </div>

<? }







function backgroundtext(){ 

menuaccessmain();
bgtext();
?>
<p>&nbsp;</p>

<div id="contentbox">
        <div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>HOME TEXT.</h2></div>
     <table width="500px" align="center"><tr><td>
     <div style="background:#FFF; padding:.5em; margin:1em; border:#39F .1em solid; width:800px; height:auto;">
	<form id="form1" name="form1" method="post" action="adminenglishaccessessories.php">
    <table align="center">
       <tr>
       <td align="center" colspan="4"><h4>Form Fill</h4><hr></td>
       </tr>
       <tr><td align="center">
	   
<table><tr>
<td align="rignt">Subject:</td>
<td><input type="text" name="bgtxt_subject" id="bgtxt_subject" class="textinput4" tabindex="10" /></td>
</tr><tr>
<td valign="top" align="rignt">Message:</td>
<td><textarea name="bgtxt_message" id="bgtxt_message" class="textareainput2" cols="45" rows="5" tabindex="20"></textarea></td>
</tr></table>

<a href="adminenglishaccessessories.php?bgtxt=skip">No, I'll do this later!!</a>&nbsp;Or&nbsp;
    <input type="submit" name="bgtxt" class="button" value="Send" />&nbsp;Or&nbsp;<a href="adminenglishaccessessories.php?bgtxt=disable" title="Disallows background text to show..">Disable.</a>
    </td></tr></table>
	</form>
    </div>
    </td></tr></table>
    </div>

<? }








function processbgtxt(){ 

$defaultsubj = "2014 Theme:";
$defaultmess = "Fanning the pentecostal fire to impact generations.";
	
if($_REQUEST['bgtxt'] == "skip"){
$sql1 = mysql_query( "UPDATE extrastoreroom SET defaultsubj='$defaultsubj', defaultmess='$defaultmess', subject='', message='' WHERE id='1' " );
$adminsession = "formenu";
header("location: adminenglishservicepage.php?adminsess=".$adminsession);
}elseif($_REQUEST['bgtxt'] == "disable"){
	$sql2 = mysql_query( "UPDATE extrastoreroom SET defaultsubj='', defaultmess ='',  subject='', message='' WHERE id='1' " );
$adminsession = "formenu";
header("location: adminenglishservicepage.php?adminsess=".$adminsession);
	}else{
$subj = $_POST['bgtxt_subject'];
$mess = $_POST['bgtxt_message'];
$sql3 = mysql_query( "UPDATE extrastoreroom SET defaultsubj='$defaultsubj', defaultmess='$defaultmess', subject='$subj', message='$mess' WHERE id='1' " );
	if($sql3){
menuaccessmain();
bgtext();?>
		
		<p>&nbsp;</p>

<div id="contentbox">
        <div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>HOME TEXT.</h2></div>
     <table width="500px" align="center"><tr><td>
     <div style="background:#FFF; padding:.5em; margin:1em; border:#39F .1em solid; width:800px; height:auto;">
	<form id="form1" name="form1" method="post" action="adminenglishaccessessories.php">
    <table align="center">
       <tr>
       <td align="center" colspan="4"><h4>Form Fill</h4><hr></td>
       </tr>
       <tr><td align="center">
	   
<table border="0"><tr>
<td align="center" colspan="2"><?
preloader();
$adminsession = "formenu";
header("Refresh: 3; URL=http://localhost/churchofpentecost/adminenglishservicepage.php?adminsess=".$adminsession);
?></td>
</tr><tr>
<td align="rignt">Subject:</td>
<td><input type="text" name="bgtxt_subject" id="bgtxt_subject" class="textinput4" value="<? echo $subj; ?>" disabled="disabled" tabindex="10" /></td>
</tr><tr>
<td valign="top" align="rignt">Message:</td>
<td><textarea name="bgtxt_message" id="bgtxt_message" class="textareainput2" disabled="disabled" tabindex="20"><? echo $mess; ?></textarea></td>
</tr>
<tr>
<td align="center" colspan="2"><a href="#">No, I'll do this later!!</a>&nbsp;Or&nbsp;
    <input type="submit" name="bgtxt" class="button" value="Send" disabled="disabled" /></td>
</tr></table>
		
    </td></tr></table>
	</form>
    </div>
    </td></tr></table>
    </div>
		
<?	}else{
		echo "Sorry, failed to update new message..".mysql_error();
	}
}

}








function calculator(){ 

menuaccessmain();
calc(); ?>
<p>&nbsp;</p>

<div class="contentbox">
        <div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>CALCULATOR.</h2></div>
     <table width="500px" align="center"><tr><td>
     <div style="background:#FFF; padding:.5em; margin:1em; border:#39F .1em solid; width:500px; height:auto;">
	<form id="calcform" name="calcform" method="post" action="adminenglishaccessessories.php">
    <table align="center">
       <tr>
       <td align="center" colspan="4"><h4>Form Fill</h4><hr></td>
       </tr>
       <tr><td align="center">
	   
<table>
<tr>
<td><input type="text" name="calcfig1" id="calcfig1" class="textinput2" tabindex="10"></td>
<td>
<select name="formula" class="selectinputcalc" tabindex="20">
<option value="+">Plus <i>(+)</i></option>
<option value="-">Minus <i>(-)</i></option>
<option value="*">Multiply <i>(x)</i></option>
<option value="/">Divide <i>(/)</i></option>
</select>
</td>
<td><input type="text" name="calcfig2" id="calcfig2" class="textinput2" tabindex="30"></td>
</tr>
<tr>
<tr><td>&nbsp;</td></tr>
<td align="center" colspan="3">
<div id="calcans" style='display:none;'>
  <label for="answer"><b>Answer:</b> </label>
  <input type="text" id="answer" name="answer" class="textinput2"/>
  <a href="#" onclick="loadAns()">Load.</a>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  <a href="#" title="Coming soon..">Save.</a>
  </div>
</td>
</tr>
<tr><td>&nbsp;</td></tr>
</table>

<input type="reset" name="calcreset" value="Reset" style="border:none; background:#fff; color:#39F; font-weight:bold; cursor:pointer;" />
<input type="button" name="calculate" class="button" value="Check" onclick="getCalc()" />
    </td></tr>
	<tr>
	<td>
	<a href="adminenglishservicepage.php?adminsess=formenu">Finish</a>
	</td>
	</tr>
	</table>
	</form>
    </div>
    </td></tr></table>
    </div>
	
<?}
?>