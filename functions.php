<?php

function engpagefunction(){ 

menufuncnonfocus();
menu1funcs();
echo "<p>&nbsp;</p>";
?>


<div id="contentbox">
<div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h4>MAKE A SEARCH.</h4></div>
<p>&nbsp;</p>
       <div style="padding:1em; width:auto; margin:0 auto; width:600px; background:#FFF; border:#39F .1em solid;">
       <h4>MEMBER:</h4>
<form id="form1" name="form1" method="post" action="">
<input type="text" name="textfield" class="textinput" id="textfield" />
<input type="submit" name="button" class="button" id="button" value="SEARCH" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;or&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b><a href="#">LIST ALL</a></b>
                </form>
<p>&nbsp;</p>
                <h4>GROUP:</h4>
                <form id="form2" name="form2" method="post" action="">
                  <input type="text" name="textfield2" class="textinput" id="textfield2" />
                  <input type="submit" name="button2" class="button" id="button2" value="SEARCH" />
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;or&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b><a href="#">LIST ALL</a></b>
                </form><hr color="#999">
<p>&nbsp;</p>
                <h4>ACTIVITY:</h4>
                <form id="form3" name="form3" method="post" action="">
                  <input type="text" name="textfield3" class="textinput" id="textfield3" />
                  <input type="submit" name="button3" class="button" id="button3" value="SEARCH" />
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;or&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b><a href="#">LIST ALL</a></b>
                </form>
                </div>
<p>&nbsp;</p>
        </div>

<? } 















function getmemberid(){
	
	
menufuncfocus();
addmember(); 
?>
<p>&nbsp;</p>

<div style="width: 400px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
<form method="post" action="adminenglishfuncaddmember.php">
<table border="0">
<tr bgcolor="#FFFFFF">
<td>
<label style="display:block; background:#FFF; color:#000; padding: .5em; cursor:pointer;">
<input type="radio" name="getmemberid" id="getmemberid" value="0"
onClick="getID(this)" checked="checked">
Enter your Church <b>ID:</b></label>
</td>
<td>
<div id="entermemberid1" style="display:block; background:#FFF; color:#000; padding: .5em;">
<label for="entermemberid"><input name="entermemberid" type="text" class="textinput2" value="00" id="entermemberid" tabindex="10" maxlength="11"></label>
</div>
<div id="entermemberid2" style="display:none; background:#FFF; color:#000; padding: .5em;">
<label for="specchrch"></label><input disabled="disabled" name="specchrch" class="textinput2" id="specchrch" tabindex="10">
</div>
</td>
</tr>
<tr>
<td align="center" colspan="2">&nbsp;</td>
</tr>
<tr>
<td colspan="2" align="center">
<label style="display:block; background:#FFF; color:#000; padding: .5em; cursor:pointer;">
<input type="radio" name="getmemberid" id="getmemberid" value="1" onClick="getID(this)">
I don't have an <b>ID:</b>&nbsp;<i>(get me a new one!!)</i></label>
</td>
</tr>
<tr>
<td align="center" colspan="2">&nbsp;</td>
</tr>
<tr>
<td align="center" colspan="2">
<input type="submit" name="getmemberidbtn" class="button" id="getmemberidbtn" value="BEGIN" onClick="doCheck(this)">
</td>
</tr>
</table>
</form>
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td>
</tr>
</table>
</div>

<?	} 















function checkmemberid(){
menufuncfocus();
addmember();

if(isset($_POST['getmemberidbtn'])){
	if($_REQUEST['getmemberid'] == 0){
		$memberid = $_POST['entermemberid'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$memberid' ");
$fetch = mysql_fetch_array($sql);
$getid = $fetch['memberid'];
if($memberid == 00 || $_POST['entermemberid'] == ""){ ?>
<p>&nbsp;</p>
<div style="width: 400px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
<div style="background:#CCC;">
<table align="center"><tr><th>Please enter your ID.</th></tr></table>
</div>
<form method="post" action="adminenglishfuncaddmember.php">
<table border="0">
<tr bgcolor="#FFFFFF">
<td>
<label style="display:block; background:#FFF; color:#000; padding: .5em; cursor:pointer;">
<input type="radio" name="getmemberid" id="getmemberid" value="0"
onClick="getID(this)" checked="checked">
Enter your Church <b>ID:</b></label>
</td>
<td>
<div id="entermemberid1" style="display:block; background:#FFF; color:#000; padding: .5em;">
<label for="entermemberid"><input name="entermemberid" type="text" class="textinput2" id="entermemberid" tabindex="10" value="<? echo $memberid; ?>" maxlength="11"></label>
</div>
<div id="entermemberid2" style="display:none; background:#FFF; color:#000; padding: .5em;">
<label for="specchrch"></label><input disabled="disabled" name="specchrch" class="textinput2" id="specchrch" tabindex="10">
</div>
</td>
</tr>
<tr>
<td align="center" colspan="2">&nbsp;</td>
</tr>
<tr>
<td colspan="2" align="center">
<label style="display:block; background:#FFF; color:#000; padding: .5em; cursor:pointer;">
<input type="radio" name="getmemberid" id="getmemberid" value="1" onClick="getID(this)">
I don't have an <b>ID:</b>&nbsp;<i>(get me a new one!!)</i></label>
</td>
</tr>
<tr>
<td align="center" colspan="2">&nbsp;</td>
</tr>
<tr>
<td align="center" colspan="2">
<input type="submit" name="getmemberidbtn" class="button" id="getmemberidbtn" value="BEGIN" onClick="doCheck(this)">
</td>
</tr>
</table>
</form>
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td>
</tr>
</table>
</div>

<?	}elseif($getid == $memberid){ ?>
<p>&nbsp;</p>
<div style="width: 400px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
<div style="background:#CCC;">
<table align="center"><tr><th>Sorry!! This ID already exists..</th></tr></table>
</div>
<form method="post" action="adminenglishfuncaddmember.php">
<table border="0">
<tr bgcolor="#FFFFFF">
<td>
<label style="display:block; background:#FFF; color:#000; padding: .5em; cursor:pointer;">
<input type="radio" name="getmemberid" id="getmemberid" value="0"
onClick="getID(this)" checked="checked">
Enter your Church <b>ID:</b></label>
</td>
<td>
<div id="entermemberid1" style="display:block; background:#FFF; color:#000; padding: .5em;">
<label for="entermemberid"><input name="entermemberid" type="text" class="textinput2" id="entermemberid" tabindex="10" value="<? echo $memberid; ?>" maxlength="11"></label>
</div>
<div id="entermemberid2" style="display:none; background:#FFF; color:#000; padding: .5em;">
<label for="specchrch"></label><input disabled="disabled" name="specchrch" class="textinput2" id="specchrch" tabindex="10">
</div>
</td>
</tr>
<tr>
<td align="center" colspan="2">&nbsp;</td>
</tr>
<tr>
<td colspan="2" align="center">
<label style="display:block; background:#FFF; color:#000; padding: .5em; cursor:pointer;">
<input type="radio" name="getmemberid" id="getmemberid" value="1" onClick="getID(this)">
I don't have an <b>ID:</b>&nbsp;<i>(get me a new one!!)</i></label>
</td>
</tr>
<tr>
<td align="center" colspan="2">&nbsp;</td>
</tr>
<tr>
<td align="center" colspan="2">
<input type="submit" name="getmemberidbtn" class="button" id="getmemberidbtn" value="BEGIN" onClick="doCheck(this)">
</td>
</tr>
</table>
</form>
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td>
</tr>
</table>
</div>
<? }else{
mysql_query( "UPDATE extrastoreroom SET addmemberid='$memberid' WHERE id='1' " );
$startmemberreg = "startmemberreg";
header("location: adminenglishfuncaddmember.php?continue=".$startmemberreg);
	}
		
		}else{
			//$_REQUEST['getmemberid'] == 1//
			$generate = (rand(0,0).rand(0,0).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand( 0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9));
			$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$generate' ");
$fetch = mysql_fetch_array($sql);
$autoid = $fetch['memberid'];
					if($generate == $autoid){
						$genagain = (rand(0,0).rand(0,0).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9));
											if($genagain != $autoid){
												mysql_query( "UPDATE extrastoreroom SET addmemberid='$genagain' WHERE id='1' " );
												$startmemberreg = "startmemberreg";
												header("location: adminenglishfuncaddmember.php?continue=".$startmemberreg);
												}else{
													$genagain2 = (rand(0,0).rand(0,0).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand( 0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9));
			mysql_query( "UPDATE extrastoreroom SET addmemberid='$genagain2' WHERE id='1' " );
			$startmemberreg = "startmemberreg";
header("location: adminenglishfuncaddmember.php?continue=".$startmemberreg);
													}
						}else{
							mysql_query( "UPDATE extrastoreroom SET addmemberid='$generate' WHERE id='1' " );
							$startmemberreg = "startmemberreg";
header("location: adminenglishfuncaddmember.php?continue=".$startmemberreg);
							}
						
			}
	
	}





}


















function adminengfuncaddmember(){ 


menufuncfocus();
addmember();

?>
<p>&nbsp;</p>
                
       
		<div id="contentbox">
        <div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>ACHIMOTA MEMBERS PERSONAL RECORD FORM.</h2></div>
       <form id="adminenglishfuncaddmemberform1" method="post" action="adminenglishfuncaddmember.php">
       <table border="0" width="950px" align="center">
       <tr>
       <td>&nbsp;</td>
       <td align="center" colspan="2">
       <div style="width:100px; float:left; height:22px; background: #39F;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       </td>
       </tr>
       <tr>
       <td align="center" colspan="4">&nbsp;</td>
       </tr>
       <tr>
       <td>What's your name?</td><td style="border:solid #999 .1em;"><p><label>Firstname:<br>
         <input type="text" name="firstname" class="textinput2" id="firstname" tabindex="10">
       </label></p></td>
       <td style="border:solid #999 .1em;"><label>Lastname:<br>
         <input type="text" name="lastname" class="textinput2" id="lastname" tabindex="20">
       </label></td>
       <td style="border:solid #999 .1em;"><label>Middlename:<br>
         <input type="text" name="middlename" class="textinput2" id="middlename" tabindex="30">
       </label></td>
       </tr>
       <tr>
       <td>Sex:</td><td colspan="3" style="border:solid #999 .1em;"><p>
         <label>
           <input type="radio" name="sex" value="Male" id="sex_0" checked>
           Male:</label>
         <br>
         <label>
           <input type="radio" name="sex" value="Female" id="sex_1">
           Female:</label>
         <br>
       </p></td>
       </tr>
       <tr>
       <th align="left"><label>
         <input type="radio" name="rad" id="choosechurch1" value="0" onClick="doClick(this)"
checked>
         I want to join / I'm currently in:</label>
         </th>
         <td colspan="3" style="border:solid #999 .1em;"><div id="otherOpt" style="display:inline;">
		  <input type="text" name="rad2Cname" class="textinput2" value="Born Again Worship Center" size="30" disabled>
          <input type="hidden" name="rad2Cname" class="textinput2" value="Born Again Worship Center" size="30">
		&nbsp;&nbsp;&nbsp;&nbsp;
           In the: <input type="text" name="rad2Cdistrict" class="textinput2" value="Dome" disabled>District
           <input type="hidden" name="rad2Cdistrict" class="textinput2" value="Dome District">
			</div></td>
         </tr>
         <tr>
         <th align="left">
         <label>
         <input type="radio" name="rad" id="choosechurch2" value="1"
onClick="doClick(this)">
         Another:</label></th>
         <td colspan="3" style="border:solid #999 .1em;">
            <div id="textbox" style="display:none;">
			<label for="specchrch">Church: </label><input type="text" name="specchrch" class="textinput2" 
id="specchrch" tabindex="10">&nbsp;&nbsp;&nbsp;&nbsp;<label for="specdist">District/Area:
</label><input type="text" name="specdist" class="textinput2" id="specdist">
              </div>
         </td>
       </tr>
       <tr>
       <td>Date & Place of birth</td><td style="border:solid #999 .1em;"><p><label>Date:<br>
         <input type="text" name="dob" id="dob" class="tcal" value="">
       </label></p></td>
       <td style="border:solid #999 .1em;"><label>Place:<br>
         <input type="text" name="cityofbirth" class="textinput2" id="cityofbirth" tabindex="40">
       </label></td>
       <td style="border:solid #999 .1em;"><label>Home town:<br>
         <input type="text" name="hometown1" class="textinput2" id="hometown1" tabindex="50">
       </label></td>
       </tr>
       <tr>
       <td>Nationality:</td><td style="border:solid #999 .1em;"><p><label>
         <select name="nationality" class="selectinput" id="nationality" onchange='CheckColors(this.value);' tabindex="60">
           <option value="Ghana">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;GHANAIAN&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
           </option>
           <option value="others">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OTHER&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
           </option>
         </select>
       </label></p>
       </td>
       <td colspan="2" style="border:solid #999 .1em;"><p>
       <div id="color" style='display:none;'>
       <label for="country">Country: </label><input type="text" id="country" name="color" class="textinput2"/>
       </div></p>
       </td>
       </tr>
       <tr>
       <td rowspan="2"><p>Parents Name & Home Town</p></td><td style="border:solid #999 .1em;"><label>Father's Name:<br>
         <input type="text" name="nameoffather" class="textinput2" id="nameoffather" tabindex="70">
       </label></td><td colspan="2" style="border:solid #999 .1em;"><label>Home Town:<br>
         <input type="text" name="hometown2" class="textinput2" id="hometown2" tabindex="80">
       </label></td>
       </tr>
       <tr>
       <td style="border:solid #999 .1em;"><label>Mother's Name:<br>
         <input type="text" name="nameofmother" class="textinput2" id="nameofmother" tabindex="90">
       </label></td><td colspan="2" style="border:solid #999 .1em;"><label>Home Town:<br>
           <input type="text" name="hometown3" class="textinput2" id="hometown3" tabindex="100">
         </label></td>
       </tr>
       <tr>
       <td>
	<p>Language(s) Spoken:</p>
  </td>
  <td style="padding: 1em; border:solid #999 .1em;" colspan="3">
        <select name="languagesspoken" class="selectinput" onchange='CheckLanguage(this.value);' tabindex="110"> 
    <option value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;1(One)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </option>
    <option value="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2(Two)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </option>
    <option value="3">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3(Three)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </option>
    <option value="4">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;4(Four)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </option>
    <option value="5">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;5(Five)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </option>
    <option value="6">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;6(Six)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
  </select>
  <div id="1lang" style='display:block;'>
  <label for="1"><b>1:</b> </label>
  <input type="text" id="1" name="1lang1" class="textinput2" title="Change"/>
  <select name="1written1" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  </div>
  
  <div id="2lang" style='display:none;'>
  <label for="langs1"><b>1:</b> </label>
  <input type="text" id="langs1" name="1lang2" class="textinput2" title="Change"/>
  <select name="1written2" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="langs2"><b>2:</b> </label>
  <input type="text" id="langs2" name="2lang2" class="textinput2" title="Change"/>
  <select name="2written2" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  </div>
  
  <div id="3lang" style='display:none;'>
  <label for="3-1"><b>1:</b> </label>
  <input type="text" id="3-1" name="1lang3" class="textinput2" title="Change"/>
  <select name="1written3" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="3-2"><b>2:</b> </label>
  <input type="text" id="3-2" name="2lang3" class="textinput2" title="Change"/>
  <select name="2written3" id="written1">
  <option  value="written">Written</option>
  <option  value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="3-3"><b>3:</b> </label>
  <input type="text" id="3-3" name="3lang3" class="textinput2" title="Change"/>
  <select name="3written3" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  </div>
  
  <div id="4lang" style='display:none;'>
  <label for="4-1"><b>1:</b> </label>
  <input type="text" id="4-1" name="1lang4" class="textinput2" title="Change"/>
  <select name="1written4" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="4-2"><b>2:</b> </label>
  <input type="text" id="4-2" name="2lang4" class="textinput2" title="Change"/>
  <select name="2written4" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="4-3"><b>3:</b> </label>
  <input type="text" id="4-3" name="3lang4" class="textinput2" title="Change"/>
  <select name="3written4" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="4-4"><b>4:</b> </label>
  <input type="text" id="4-4" name="4lang4" class="textinput2" title="Change"/>
  <select name="4written4" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  </div>
  
  <div id="5lang" style='display:none;'>
  <label for="5-1"><b>1:</b> </label>
  <input type="text" id="5-1" name="1lang5" class="textinput2" title="Change"/>
  <select name="1written5" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="5-2"><b>2:</b> </label>
  <input type="text" id="5-2" name="2lang5" class="textinput2" title="Change"/>
  <select name="2written5" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="5-3"><b>3:</b> </label>
  <input type="text" id="5-3" name="3lang5" class="textinput2" title="Change"/>
  <select name="3written5" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="5-4"><b>4:</b> </label>
  <input type="text" id="5-4" name="4lang5" class="textinput2" title="Change"/>
  <select name="4written5" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="5-5"><b>5:</b> </label>
  <input type="text" id="5-5" name="5lang5" class="textinput2" title="Change"/>
  <select name="5written5" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  </div>
  
  <div id="6lang" style='display:none;'>
  <label for="6-1"><b>1:</b> </label>
  <input type="text" id="6-1" name="1lang6" class="textinput2" title="Change"/>
  <select name="1written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="6-2"><b>2:</b> </label>
  <input type="text" id="6-2" name="2lang6" class="textinput2" title="Change"/>
  <select name="2written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="6-3"><b>3:</b> </label>
  <input type="text" id="6-3" name="3lang6" class="textinput2" title="Change"/>
  <select name="3written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="6-4"><b>4:</b> </label>
  <input type="text" id="6-4" name="4lang6" class="textinput2" title="Change"/>
  <select name="4written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="6-5"><b>5:</b> </label>
  <input type="text" id="6-5" name="5lang6" class="textinput2" title="Change"/>
  <select name="5written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="6-6"><b>6:</b> </label>
  <input type="text" id="6-6" name="6lang6" class="textinput2" title="Change"/>
  <select name="6written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  </div>
       </td>
       </tr>
       <tr>
       <td>Educational background:</td>
       <td colspan="3" style="border:solid #999 .1em;"><p>
         <label>
           <textarea name="edubg2" class="textareainput" id="edubg2" cols="45" rows="5" tabindex="120"></textarea>
         </label></p>
         </td>
       </tr>
       <tr>
       <td>Profession/Occupation:</td><td colspan="3" style="border:solid #999 .1em;"><p><label><br>
         <textarea name="prof/occ" class="textareainput" id="prof/occ" cols="45" rows="5" tabindex="130"></textarea>
       </label></p></td>
       </tr>
       <tr>
       <td>&nbsp;</td>
       <td colspan="3"><p><div>
<input type="submit" name="proceedtoform2" class="button" id="proceedtoform2" value="   PROCEED >>   " onClick="doCheck(this)"></div>
</p></td>
       </tr>
       </table>
       </form>
       
       
       <script type="text/javascript">
 var frmvalidator  = new Validator("adminenglishfuncaddmemberform1");
                     //where myform is the name/id of your form
					 
frmvalidator.addValidation("firstname","req","Firstname is required");
frmvalidator.addValidation("lastname","req","Lastname is required");
frmvalidator.addValidation("middlename","req","Middlename is required");
frmvalidator.addValidation("dob","req","Date of Birth is required");
frmvalidator.addValidation("cityofbirth","req","Place of Birth is required");
frmvalidator.addValidation("hometown1","req","Your Home Town is required");
frmvalidator.addValidation("nameoffather","req","Father's Name is required");
frmvalidator.addValidation("nameofmother","req","Mother's Name is required");
frmvalidator.addValidation("hometown2","req","Father's Home Town is required");
frmvalidator.addValidation("hometown3","req","Mother's Home Town is required");
frmvalidator.addValidation("edubg","req","Educational Gackground is required");
frmvalidator.addValidation("prof/occ","req","Profession/Occupation field is required");

//]]></script>
       
       
       </div>
		
        
    
<?	}




















function adminengfuncaddmemberform2(){ ?>
	


<!--0$fname, 1$lname, 2$mname, 3$sex, 4$rad, 5$rad2Cname, 6$rad2Cdistrict, 7$specchrch, 8$specdist, 9$dob, 10$cityofbirth, 11$hometown1, 12$nationality, 13$color, 14$nameoffather, 15$hometown2, 16$nameofmother, 17$hometown3, 18$languagesspoken, 19$1lang, 20$written1, 21$2to1lang, 22$written2to1, 23$2to2lang, 24$written2to2, 25$3to1lang, 26$written3to1, 27$3to2lang, 28$written3to2, 29$3to3lang, 30$written3to3, 31$4to1lang, 32$written4to1, 33$4to2lang, 34$written4to2, 35$4to3lang, 36$written4to3, 37$4to3lang, 38$written4to3, 39$5to1lang, 40$written5to1, 41$5to2lang, 42$written5to2, 43$5to3lang, 44$written5to3, 45$5to4lang, 46$written5to4, 47$5to5lang, 48$written5to5, 49$6to1lang, 50$written6to1, 51$6to2lang, 52$written6to2, 53$6to3lang, 54$written6to3, 55$6to4lang, 56$written6to4, 57$6to5lang, 58$written6to5, 59$6to6lang, 60$written6to6
-->

        <?php /*?> 	$fname = $_POST['firstname'];
        $lname = $_POST['lastname'];
        $mname = $_POST['middlename'];
		$sex = $_POST['sex'];
		
        $rad = $_POST['rad'];
		$rad2Cname = $_POST['rad2Cname'];
		$rad2Cdistrict = $_POST['rad2Cdistrict'];
		$specchrch = $_POST['specchrch'];
		$specdist = $_POST['specdist'];
		
        $dob = $_POST['dob'];
		$cityofbirth = $_POST['cityofbirth'];
        $hometown1 = $_POST['hometown1'];
		
        $nationality = $_POST['nationality'];
		$color = $_POST['color'];
		
		$nameoffather = $_POST['nameoffather'];
        $hometown2 = $_POST['hometown2'];
        $nameofmother = $_POST['nameofmother'];
		$hometown3 = $_POST['hometown3'];
		
		
		
        $languagesspoken = $_POST['languagesspoken'];
		
		$1lang = $_POST['1lang'];              $written1 = $_POST['written1'];
		
		$2to1lang = $_POST['2-1lang'];           $written2to1 = $_POST['written2-1'];
		$2to2lang = $_POST['2-2lang'];           $written2to2 = $_POST['written2-2'];
		
		$3to1lang = $_POST['3-1lang'];           $written3to1 = $_POST['written3-1'];
		$3to2lang = $_POST['3-2lang'];           $written3to2 = $_POST['written3-2'];
		$3to3lang = $_POST['3-3lang'];           $written3to3 = $_POST['written3-3'];
		
		$4to1lang = $_POST['4-1lang'];           $written4to1 = $_POST['written4-1'];
		$4to2lang = $_POST['4-2lang'];           $written4to2 = $_POST['written4-2'];
		$4to3lang = $_POST['4-3lang'];           $written4to3 = $_POST['written4-3'];
		$4to3lang = $_POST['4-4lang'];           $written4to3 = $_POST['written4-4'];
		
		$5to1lang = $_POST['5-1lang'];           $written5to1 = $_POST['written5-1'];
		$5to2lang = $_POST['5-2lang'];           $written5to2 = $_POST['written5-2'];
		$5to3lang = $_POST['5-3lang'];           $written5to3 = $_POST['written5-3'];
		$5to4lang = $_POST['5-4lang'];           $written5to4 = $_POST['written5-4'];
		$5to5lang = $_POST['5-5lang'];           $written5to5 = $_POST['written5-5'];
		
		$6to1lang = $_POST['6-1lang'];           $written6to1 = $_POST['written6-1'];
		$6to2lang = $_POST['6-2lang'];           $written6to2 = $_POST['written6-2'];
		$6to3lang = $_POST['6-3lang'];           $written6to3 = $_POST['written6-3'];
		$6to4lang = $_POST['6-4lang'];           $written6to4 = $_POST['written6-4'];
		$6to5lang = $_POST['6-5lang'];           $written6to5 = $_POST['written6-5'];
		$6to6lang = $_POST['6-6lang'];           $written6to6 = $_POST['written6-6'];
		
		$my_array_1 = array($fname, $lname, $mname, $sex,
							$rad, $rad2Cname, $rad2Cdistrict, $specchrch, $specdist,
							$dob, $cityofbirth, $hometown1, $nationality, $color, $nameoffather, $hometown2, $nameofmother, $hometown3,
							$languagesspoken,
							$1lang, $written1,
							
							$2to1lang, $written2to1,
							$2to2lang, $written2to2,
							
							$3to1lang, $written3to1,
							$3to2lang, $written3to2,
							$3to3lang, $written3to3,
							
							$4to1lang, $written4to1,
							$4to2lang, $written4to2,
							$4to3lang, $written4to3,
							$4to3lang, $written4to3,
							
							$5to1lang, $written5to1,
							$5to2lang, $written5to2,
							$5to3lang, $written5to3,
							$5to4lang, $written5to4,
							$5to5lang, $written5to5,
							
							$6to1lang, $written6to1,
							$6to2lang, $written6to2,
							$6to3lang, $written6to3,
							$6to4lang, $written6to4,
							$6to5lang, $written6to5,
							$6to6lang, $written6to6
							);
		$_SESSION['sess4form1'] = $my_array_1;<?php <?php */?>
		<?php
		
		
        
		$fname = $_POST['firstname'];
        $lname = $_POST['lastname'];
		$_SESSION['SPLname'] = $lname;
        $mname = $_POST['middlename'];
		$sex = $_POST['sex'];
		
        $rad2Cname = $_POST['rad2Cname'];
		$rad2Cdistrict = $_POST['rad2Cdistrict'];
		$specchrch = $_POST['specchrch'];
		$specdist = $_POST['specdist'];
		$_SESSION['congregation'] = $_POST['rad'];
		switch($_POST['rad']){
			default;
			$_SESSION['chrchname'] = $_POST['rad2Cname'];
			$_SESSION['chrchdist'] = $_POST['rad2Cdistrict'];
			break;
			case"1";
			$_SESSION['specchrchname'] = $_POST['specchrch'];
			$_SESSION['specchrchdist'] = $_POST['specdist'];
			break;
			}
		
		
        $dob = $_POST['dob'];
		$cityofbirth = $_POST['cityofbirth'];
        $hometown1 = $_POST['hometown1'];
		
        $nationality = $_POST['nationality'];
		$color = $_POST['color'];
		$_SESSION['nationality1'] = $_POST['nationality'];
		switch($_POST['nationality']){
			default;
			$_SESSION['ghana'] = "Ghana";
			break;
			case"others";
			$_SESSION['specnat'] = $_POST['color'];
			break;
			}
		
		$nameoffather = $_POST['nameoffather'];
        $hometown2 = $_POST['hometown2'];
        $nameofmother = $_POST['nameofmother'];
		$hometown3 = $_POST['hometown3'];
		
		
		$_SESSION['langspok'] = $_POST['languagesspoken'];
		switch($_POST['languagesspoken']){
			case 2;
			@$_SESSION['2_2-1lang'] = $_POST['1lang2'];
			@$_SESSION['2_written2-1'] = $_POST['1written2'];
			@$_SESSION['2_2-2lang'] = @$_POST['2lang2'];
			@$_SESSION['2_written2-2'] = $_POST['2written2'];
			break;
			case 3;
			@$_SESSION['3_3-1lang'] = $_POST['1lang3'];
			@$_SESSION['3_written3-1'] = $_POST['1written3'];
			@$_SESSION['3_3-2lang'] = $_POST['2lang3'];
			@$_SESSION['3_written3-2'] = $_POST['2written3'];
			@$_SESSION['3_3-3lang'] = $_POST['3lang3'];
			@$_SESSION['3_written3-3'] = $_POST['3written3'];
			break;
			case 4;
			@$_SESSION['4_4-1lang'] = $_POST['1lang4'];
			@$_SESSION['4_written4-1'] = $_POST['1written4'];
			@$_SESSION['4_4-2lang'] = $_POST['2lang4'];
			@$_SESSION['4_written4-2'] = $_POST['2written4'];
			@$_SESSION['4_4-3lang'] = $_POST['3lang4'];
			@$_SESSION['4_written4-3'] = $_POST['3written4'];
			@$_SESSION['4_4-4lang'] = $_POST['4lang4'];
			@$_SESSION['4_written4-4'] = $_POST['4written4'];
			break;
			case 5;
			@$_SESSION['5_5-1lang'] = $_POST['1lang5'];
			@$_SESSION['5_written5-1'] = $_POST['1written5'];
			@$_SESSION['5_5-2lang'] = $_POST['2lang5'];
			@$_SESSION['5_written5-2'] = $_POST['2written5'];
			@$_SESSION['5_5-3lang'] = $_POST['3lang5'];
			@$_SESSION['5_written5-3'] = $_POST['3written5'];
			@$_SESSION['5_5-4lang'] = $_POST['4lang5'];
			@$_SESSION['5_written5-4'] = $_POST['4written5'];
			@$_SESSION['5_5-5lang'] = $_POST['5lang5'];
			@$_SESSION['5_written5-5'] = $_POST['5written5'];
			break;
			case 6;
			@$_SESSION['6_6-1lang'] = $_POST['1lang6'];
			@$_SESSION['6_written6-1'] = $_POST['1written6'];
			@$_SESSION['6_6-2lang'] = $_POST['2lang6'];
			@$_SESSION['6_written6-2'] = $_POST['2written6'];
			@$_SESSION['6_6-3lang'] = $_POST['3lang6'];
			@$_SESSION['6_written6-3'] = $_POST['3written6'];
			@$_SESSION['6_6-4lang'] = $_POST['4lang6'];
			@$_SESSION['6_written6-4'] = $_POST['4written6'];
			@$_SESSION['6_6-5lang'] = $_POST['5lang6'];
			@$_SESSION['6_written6-5'] = $_POST['5written6'];
			@$_SESSION['6_6-6lang'] = $_POST['6lang6'];
			@$_SESSION['6_written6-6'] = $_POST['6written6'];
			break;
			default;
			@$_SESSION['1_lang1'] = $_POST['1lang1'];
			@$_SESSION['1_written1'] = $_POST['1written1'];
			break;
			}
			
			$edubg2 = $_POST['edubg2'];
			$proforocc = $_POST['prof/occ'];
		
$my_array_1 =		array($fname, $lname, $mname, $sex, $dob, $cityofbirth, $hometown1, $nameoffather, $hometown2, $nameofmother, $hometown3, $edubg2, $proforocc);
		$_SESSION['sess4form1'] = $my_array_1;
		

menufuncfocus();
addmember();
		?>
<p>&nbsp;</p>
       
		<div id="contentbox">
        <div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>ACHIMOTA MEMBERS PERSONAL RECORD FORM.</h2></div>
       <form id="adminenglishfuncaddmemberform1" method="post"
action="adminenglishfuncaddmember.php">
       <table border="0" width="950px" align="center">
       <tr>
       <td>&nbsp;</td>
       <td align="center" colspan="2">
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:22px; background: #39F;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       </td>
       </tr>
       <tr>
       <td align="center" colspan="4">&nbsp;</td>
       </tr>
       <tr>
       <td rowspan="2">Are you baptized?</td>
       <td colspan="3" style="border:solid #999 .1em;">
         <label>
           <select name="baptizm" class="selectinput" id="baptizm"  onchange='CheckBaptizim(this.value);' tabindex="10">
           <option value="yes">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yes I'm
baptized.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
    <option value="notyet">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No I'm not
baptized.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
           </select>
         </label></td>
       </tr>
       <tr>
       <td colspan="3">
       <div id="yesbaptized" style='display:block;'>
       <table><tr><td style="border:solid #999 .1em;">
  <label>Date:<br><input type="text" name="dateofbaptize" id="dateofbaptize" class="tcal" value="" /></label></td><td style="border:solid #999 .1em;">
  <label>Place:<br><input type="text" name="placeofbaptize" class="textinput2" id="placeofbaptize"></label></td><td style="border:solid #999 .1em;">
  <label>Officiating Minister:<br><input type="text" name="officiatingministofbapt" class="textinput2"
id="officiatingministofbapt"></label></td>
</tr>
<tr>
<td colspan="3" style="border:solid #999 .1em;"><p>
<label>
    <input type="radio" name="comune/noncomune" id="comune/noncomune1" value="communicant" checked>
Communicant</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;or&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label>
    <input type="radio" name="comune/noncomune" id="comune/noncomune2" value="non-communicant">
Non-Communicant</label></p></td>
</tr></table>
  </div></td>
       </tr>
       <tr>
       <td rowspan="2">Special Abilities:</td>
       <td colspan="3" style="border:solid #999 .1em;"><p>
         <label>Natural Abilities:<br>
           <textarea name="naturalabilities" class="textareainput" id="naturalabilities" cols="45" rows="3" tabindex="20"></textarea>
         </label>
       </p></td>
       </tr>
       <tr>
       <td colspan="3" style="border:solid #999 .1em;"><label>Spiritual Gifting:<br>
         <textarea name="spiritualgifting" class="textareainput" id="spiritualgifting" cols="45" rows="3" tabindex="30"></textarea>
       </label>
       </td>
       </tr>
       <tr>
       <td rowspan="3">Marrital Status:</td>
       <td colspan="3" style="border:solid #999 .1em;">
       <p>&nbsp;</p>
       <p>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="single" id="maritalstatus_0" onClick="checkMStatus(this)"
checked>
           Single</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="married" id="maritalstatus_1" onClick="checkMStatus(this)">
           Married</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="divorced" id="maritalstatus_2" onClick="checkMStatus(this)">
           Divorced</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="widow" id="maritalstatus_3" onClick="checkMStatus(this)">
           Widow/(er)</label>
       </p></td>
       </tr>
       <tr>
       <td colspan="3">
       <div id="numberofchildren" style="display:block;">
<table border="0">
<tr><td>
<label>Do you have children?<br>
  <select name="anychildren" class="selectinput" id="anychildren"  onchange='CheckChildren(this.value);'>
    <option value="yeschildren">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yes I have.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
    <option value="nochildren">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No I don't have.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
  </select>
</label>
</td>
<td width="50px">&nbsp;</td>
<td>
<div id="yeschildren" style="display:block">
  <label>How many children do you have?<br>
    <input type="text" name="howmanychildren" class="textinput2" id="howmanychildren">
  </label>
</div>
</td>
</tr>
</table>
</div>
<p>
<div id="marraigedate" style="display:none; background:#FFF; padding-left:1em; border:solid 1px #666; width:750px;">
<p>
<b>Specify Date & Place.</b><br>
<label for="dateofmarraige">Date:</label>
<input type="text" name="dateofmarraige" id="dateofmarraige" class="tcal" value="" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label for="placeofmarraige">Place: </label>
<input type="text" name="placeofmarraige" class="textinput2" id="placeofmarraige"></p>
<p><b>Type of Marraige:</b><br>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Customary" id="TypeofMarraige:_0" checked>
    A. Customary</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Ordinance" id="TypeofMarraige:_1">
    B. Ordinance</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Blessing" id="TypeofMarraige:_2">
    C. Blessing</label>
  &nbsp;&nbsp;&nbsp;<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="None" id="TypeofMarraige:_3">
    D. None</label>
</p><br>
<table border="0">
<tr><td colspan="3">
<p><b>Details of spouse:</b></p>
<p>
<label for="nameofspouse">Name: </label>
<input type="text" name="nameofspouse" class="textinput2" id="nameofspouse">
<input disabled class="textinput2" value="<? echo $_POST['lastname']; ?>" size="15">
<input type="hidden" name="lastnameofpartner" value="<? $_POST['lastname']; ?>">
</p>
</td></tr>
<tr><td>
<p>
<label for="spousedob">Date of Birth:</label><br>
<input type="text" name="spousedob" id="spousedob" class="tcal" value="" /></p></td><td colspan="2">
<label for="spousecityofbirth">Place of Birth : </label><br>
<input type="text" name="spousecityofbirth" class="textinput2" id="spousecityofbirth">
</td></tr>
<p>
<tr><td>
<label for="spousehometown">Home Town : </label><br>
<input type="text" name="spousehometown" class="textinput2" id="spousehometown">
</td>
<td>
        Nationality : <br>
        <select name="nationality" class="selectinput" onchange='CheckspouseBG(this.value);'> 
    <option value="Ghana">GHANAIAN</option>
    <option value="others">OTHER</option>
  </select>
  </td>
  <td>
  <div id="spousebg" style="display:none">
  <label for="spousecountry">Country : </label><br>
  <input type="text" id="spousecountry" name="spousecountry" class="textinput2"/>
  </div>
  <script type="text/javascript">
function CheckspouseBG(val){
 var element=document.getElementById('spousebg');
 if(val=='nationality'||val=='others')
   element.style.display='block';
 else  
   element.style.display='none';
}
</script>
</td>
</tr>
</p>
</table>
</p>

<p><b>Number of Children:</b><br>
                  Present Marraige
                  <label>
                    <select name="numbofchildrenpresmarr" class="selectinput" id="numbofchildrenpresmarr">
                    <option value="0">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;None&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    </option>
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three</option>
                    <option value="4">Four</option>
                    <option value="5">Five</option>
                    <option value="6">Six</option>
                    <option value="7">Seven</option>
                    <option value="8">Eight</option>
                    <option value="9">Nine</option>
                    <option value="10">Ten</option>
                    <option value="other">Other</option>
                    </select>
                  </label>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  Others
                  <label>
                    <select name="numbofchildrenothers" class="selectinput" id="numbofchildrenothers">
                    <option value="0">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;None&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    </option>
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three</option>
                    <option value="4">Four</option>
                    <option value="5">Five</option>
                    <option value="6">Six</option>
                    <option value="7">Seven</option>
                    <option value="8">Eight</option>
                    <option value="9">Nine</option>
                    <option value="10">Ten</option>
                    <option value="other">Other</option>
                    </select>
                  </label></p>
<p>Educational background:
<label><br>
<textarea name="spouseedubg" class="textareainput" id="spouseedubg" cols="45" rows="5" tabindex="120"></textarea>
</label></p>
<p>
Profession / Occupation:<label><br>
<textarea name="spouseprof" class="textareainput" id="spouseprof" cols="45" rows="5" tabindex="130"></textarea>
</label></p>
<p>
	Language(s) Spoken:
        <select name="SPlanguagesspoken" class="selectinput" onchange='CheckLanguage(this.value);' tabindex="110"> 
    <option value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;1(One)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </option>
    <option value="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2(Two)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </option>
    <option value="3">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3(Three)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </option>
    <option value="4">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;4(Four)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </option>
    <option value="5">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;5(Five)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </option>
    <option value="6">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;6(Six)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
  </select></p>
  <div id="1lang" style='display:block;'>
  <label for="1"><b>1:</b> </label>
  <input type="text" id="1" name="SP1lang1" class="textinput2" title="Change"/>
  <select name="SP1written1" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  </div>
  
  <div id="2lang" style='display:none;'>
  <label for="langs1"><b>1:</b> </label>
  <input type="text" id="langs1" name="SP1lang2" class="textinput2" title="Change"/>
  <select name="SP1written2" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="langs2"><b>2:</b> </label>
  <input type="text" id="langs2" name="SP2lang2" class="textinput2" title="Change"/>
  <select name="SP2written2" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  </div>
  
  <div id="3lang" style='display:none;'>
  <label for="3-1"><b>1:</b> </label>
  <input type="text" id="3-1" name="SP1lang3" class="textinput2" title="Change"/>
  <select name="SP1written3" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="3-2"><b>2:</b> </label>
  <input type="text" id="3-2" name="SP2lang3" class="textinput2" title="Change"/>
  <select name="SP2written3" id="written1">
  <option  value="written">Written</option>
  <option  value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="3-3"><b>3:</b> </label>
  <input type="text" id="3-3" name="SP3lang3" class="textinput2" title="Change"/>
  <select name="SP3written3" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  </div>
  
  <div id="4lang" style='display:none;'>
  <label for="4-1"><b>1:</b> </label>
  <input type="text" id="4-1" name="SP1lang4" class="textinput2" title="Change"/>
  <select name="SP1written4" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="4-2"><b>2:</b> </label>
  <input type="text" id="4-2" name="SP2lang4" class="textinput2" title="Change"/>
  <select name="SP2written4" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="4-3"><b>3:</b> </label>
  <input type="text" id="4-3" name="SP3lang4" class="textinput2" title="Change"/>
  <select name="SP3written4" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="4-4"><b>4:</b> </label>
  <input type="text" id="4-4" name="SP4lang4" class="textinput2" title="Change"/>
  <select name="SP4written4" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  </div>
  
  <div id="5lang" style='display:none;'>
  <label for="5-1"><b>1:</b> </label>
  <input type="text" id="5-1" name="SP1lang5" class="textinput2" title="Change"/>
  <select name="SP1written5" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="5-2"><b>2:</b> </label>
  <input type="text" id="5-2" name="SP2lang5" class="textinput2" title="Change"/>
  <select name="SP2written5" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="5-3"><b>3:</b> </label>
  <input type="text" id="5-3" name="SP3lang5" class="textinput2" title="Change"/>
  <select name="SP3written5" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="5-4"><b>4:</b> </label>
  <input type="text" id="5-4" name="SP4lang5" class="textinput2" title="Change"/>
  <select name="SP4written5" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="5-5"><b>5:</b> </label>
  <input type="text" id="5-5" name="SP5lang5" class="textinput2" title="Change"/>
  <select name="SP5written5" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  </div>
  
  <div id="6lang" style='display:none;'>
  <label for="6-1"><b>1:</b> </label>
  <input type="text" id="6-1" name="SP1lang6" class="textinput2" title="Change"/>
  <select name="SP1written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="6-2"><b>2:</b> </label>
  <input type="text" id="6-2" name="SP2lang6" class="textinput2" title="Change"/>
  <select name="SP2written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="6-3"><b>3:</b> </label>
  <input type="text" id="6-3" name="SP3lang6" class="textinput2" title="Change"/>
  <select name="SP3written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="6-4"><b>4:</b> </label>
  <input type="text" id="6-4" name="SP4lang6" class="textinput2" title="Change"/>
  <select name="SP4written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <br>
  <label for="6-5"><b>5:</b> </label>
  <input type="text" id="6-5" name="SP5lang6" class="textinput2" title="Change"/>
  <select name="SP5written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  
  <label for="6-6"><b>6:</b> </label>
  <input type="text" id="6-6" name="SP6lang6" class="textinput2" title="Change"/>
  <select name="SP6written6" id="written1">
  <option value="written">Written</option>
  <option value="Non-written">Non-Written</option>
  </select>
  </div>
  </p>
  <p>
<label for="spousedenom">Denomination: </label><br>
<input type="text" name="spousedenom" class="textinput2" id="spousedenom">
</p>

</div>
</p>
       </td>
       </tr>
       <tr>
       <td colspan="4"><p><div>
<input type="submit" name="proceed2form3" class="button" id="proceed2form3" value="   PROCEED >>>   " onClick="doCheck(this)">
</div></p></td>
       </tr>
       </table>
       </form>

</div>       
    
<?	}




















function adminengfuncaddmemberform3(){ ?>
	

<?php
$_SESSION['baptizm'] = $_POST['baptizm'];
switch($_POST['baptizm']){
	default;
	$_SESSION['dateofbaptize'] = $_POST['dateofbaptize'];
	$_SESSION['placeofbaptize'] = $_POST['placeofbaptize'];
	$_SESSION['officiatingministofbapt'] = $_POST['officiatingministofbapt'];
	$_SESSION['comune/noncomune'] = $_POST['comune/noncomune'];
	break;
	case"notyet";
	$_SESSION['notyetbaptized'] = "Not yet";
	}
	
$naturalabilities = $_POST['naturalabilities'];
$spiritualgifting = $_POST['spiritualgifting'];

$_SESSION['maritalstatus'] = $_POST['maritalstatus'];
switch($_POST['maritalstatus']){
			default;
			$_SESSION['single'] = "Single";
			$_SESSION['MStatusanychild'] = $_POST['anychildren'];
			if($_POST['anychildren'] == "nochildren"){
				$_SESSION['singlenochild'] = "No children";
				}else{
					$_SESSION['MStatusnumofchild'] = $_POST['howmanychildren'];
					}
			break;
			case"married";
			$_SESSION['married'] = "Married";
			$_SESSION['marrieddom'] = $_POST['dateofmarraige'];
			$_SESSION['marriedpom'] = $_POST['placeofmarraige'];
			$_SESSION['marriedtypeof'] = $_POST['typeofmarriage'];
			$_SESSION['marriednameofpartner'] = $_POST['nameofspouse'];
			$_SESSION['marriedSPdob'] = $_POST['spousedob'];
			$_SESSION['marriedSPpob'] = $_POST['spousecityofbirth'];
			$_SESSION['marriedSPhomeT'] = $_POST['spousehometown'];
			
			$_SESSION['SPnationality'] = $_POST['nationality'];
			if($_POST['nationality'] == "others"){
				$_SESSION['SPcountry'] = $_POST['spousecountry'];
				}else{
					$_SESSION['SPnation'] = "Ghana";
					}
			$_SESSION['marriedSPedubg'] = $_POST['spouseedubg'];
			$_SESSION['marriedSPprof'] = $_POST['spouseprof'];
			$_SESSION['SPdenomination'] = $_POST['spousedenom'];
			$_SESSION['SPnumofchildCM'] = $_POST['numbofchildrenpresmarr'];
			$_SESSION['SPnumofchildPM'] = $_POST['numbofchildrenothers'];
			break;
			case"divorced";
			$_SESSION['divorced'] = "Divorced";
			$_SESSION['MStatusanychild'] = $_POST['anychildren'];
			if($_POST['anychildren'] == "nochildren"){
				$_SESSION['divorcednochild'] = "No children";
				}else{
					$_SESSION['MStatusnumofchild'] = $_POST['howmanychildren'];
					}
			break;
			case"widow";
			$_SESSION['widow'] = "Widow";
			$_SESSION['MStatusanychild'] = $_POST['anychildren'];
			if($_POST['anychildren'] == "nochildren"){
				$_SESSION['widownochild'] = "No children";
				}else{
					$_SESSION['MStatusnumofchild'] = $_POST['howmanychildren'];
					}
			break;
			}
			
			
			
			
			$_SESSION['SPlangspoken'] = $_POST['SPlanguagesspoken'];
			switch($_POST['SPlanguagesspoken']){
			case 2;
			$_SESSION['SP2_2-1lang'] = $_POST['SP1lang2'];
			@$_SESSION['SP2_written2-1'] = $_POST['SP1written2'];
			$_SESSION['SP2_2-2lang'] = $_POST['SP2lang2'];
			@$_SESSION['SP2_written2-2'] = $_POST['SP2written2'];
			break;
			case 3;
			$_SESSION['SP3_3-1lang'] = $_POST['SP1lang3'];
			@$_SESSION['SP3_written3-1'] = $_POST['SP1written3'];
			$_SESSION['SP3_3-2lang'] = $_POST['SP2lang3'];
			@$_SESSION['SP3_written3-2'] = $_POST['SP2written3'];
			$_SESSION['SP3_3-3lang'] = $_POST['SP3lang3'];
			@$_SESSION['SP3_written3-3'] = $_POST['SP3written3'];
			break;
			case 4;
			$_SESSION['SP4_4-1lang'] = $_POST['SP1lang4'];
			@$_SESSION['SP4_written4-1'] = $_POST['SP1written4'];
			$_SESSION['SP4_4-2lang'] = $_POST['SP2lang4'];
			@$_SESSION['SP4_written4-2'] = $_POST['SP2written4'];
			$_SESSION['SP4_4-3lang'] = $_POST['SP3lang4'];
			@$_SESSION['SP4_written4-3'] = $_POST['SP3written4'];
			$_SESSION['SP4_4-4lang'] = $_POST['SP4lang4'];
			@$_SESSION['SP4_written4-4'] = $_POST['SP4written4'];
			break;
			case 5;
			$_SESSION['SP5_5-1lang'] = $_POST['SP1lang5'];
			@$_SESSION['SP5_written5-1'] = $_POST['SP1written5'];
			$_SESSION['SP5_5-2lang'] = $_POST['SP2lang5'];
			@$_SESSION['SP5_written5-2'] = $_POST['SP2written5'];
			$_SESSION['SP5_5-3lang'] = $_POST['SP3lang5'];
			@$_SESSION['SP5_written5-3'] = $_POST['SP3written5'];
			$_SESSION['SP5_5-4lang'] = $_POST['SP4lang5'];
			@$_SESSION['SP5_written5-4'] = $_POST['SP4written5'];
			$_SESSION['SP5_5-5lang'] = $_POST['SP5lang5'];
			@$_SESSION['SP5_written5-5'] = $_POST['SP5written5'];
			break;
			case 6;
			$_SESSION['SP6_6-1lang'] = $_POST['SP1lang6'];
			@$_SESSION['SP6_written6-1'] = $_POST['SP1written6'];
			$_SESSION['SP6_6-2lang'] = $_POST['SP2lang6'];
			@$_SESSION['SP6_written6-2'] = $_POST['SP2written6'];
			$_SESSION['SP6_6-3lang'] = $_POST['SP3lang6'];
			@$_SESSION['SP6_written6-3'] = $_POST['SP3written6'];
			$_SESSION['SP6_6-4lang'] = $_POST['SP4lang6'];
			@$_SESSION['SP6_written6-4'] = $_POST['SP4written6'];
			$_SESSION['SP6_6-5lang'] = $_POST['SP5lang6'];
			@$_SESSION['SP6_written6-5'] = $_POST['SP5written6'];
			$_SESSION['SP6_6-6lang'] = $_POST['SP6lang6'];
			@$_SESSION['SP6_written6-6'] = $_POST['SP6written6'];
			break;
			default;
			$_SESSION['SP1_lang1'] = $_POST['SP1lang1'];
			@$_SESSION['SP1_written1'] = $_POST['SP1written1'];
			break;
			}
			
			

$dateofmarraige = $_POST['dateofmarraige'];
$placeofmarraige = $_POST['placeofmarraige'];
$TypeofMarraige = $_POST['typeofmarriage'];
$lastnameofpartner = $_POST['lastnameofpartner'];
$spousedob = $_POST['spousedob'];
$spousecityofbirth = $_POST['spousecityofbirth'];
$spousehometown = $_POST['spousehometown'];
$nationality = $_POST['nationality'];
$spouseedubg = $_POST['spouseedubg'];
$spouseprof = $_POST['spouseprof'];
$spousedenom = $_POST['spousedenom'];
$presentchildren = $_POST['numbofchildrenpresmarr'];
$otherchildren = $_POST['numbofchildrenothers'];
$nameofspouse = $_POST['nameofspouse'];

$my_array_2 = array($naturalabilities, $spiritualgifting);
$_SESSION['sess4form2'] = $my_array_2;


menufuncfocus();
addmember();
?>
<p>&nbsp;</p>


		<div id="contentbox">
        <div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>ACHIMOTA MEMBERS PERSONAL RECORD FORM.</h2></div>
       <form action="upload_image.php" method="post">
       <table border="0" width="950px" align="center">
       <tr>
       <td width="200px">&nbsp;</td>
       <td align="center">
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:22px; background: #39F;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       <div style="width:100px; float:left; height:20px; border:solid #39F .1em;	opacity:0.4; filter:alpha(opacity=40); /* For IE8 and earlier */"></div>
       </td>
       <td>&nbsp;</td>
       </tr>
       <tr>
       <td align="center" colspan="3">&nbsp;</td>
       </tr>
       <tr><td colspan="3">
                  <p>
                  <b>Residential Address:</b><br>
                  <label for="housenumber">House Number</label>
                    <input type="text" name="housenumber" class="textinput2" id="housenumber">
                  <label for="street">Street</label>
                    <input type="text" name="street" class="textinput2" id="street">
                    </select>
                  <label for="area">Area</label>
                    <input type="text" name="area" class="textinput2" id="area">
                    </select>
                  </p><br>
                  <p>
                  <label for="contactadd">Contact Address</label>
                    <input type="text" name="contactadd" class="textinput2" id="contactadd">
                  <label for="telnum">Telephone Number</label>
                    <input type="text" name="telnum" class="textinput2" id="telnum">
                    </select>
                  </p><br>
				  <div style="width:900px; margin: 0 auto; border-top:.1em solid #333;">
				  <p>&nbsp;</p>
				  <table align="center">
				  <tr>
				  <td>Title 1:<br />
				  <? 
				  $gend = $_SESSION['sess4form1'][3];
				  if($gend == "Male"){ ?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none">None</option>
				  <option value="Pastor">Pastor</option>
				  <option value="Rev.">Reverend</option>
				  <option value="Presiding Elder">Presiding Elder</option>
				  <option value="Elder">Elder</option>
				  <option value="Deacon">Deacon</option>
				  <option value="other">Other</option>
				  </select>
				  <div id="titleother" style="display:none;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="specify..." onfocus="if(this.value == 'specify...') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'specify...'; }" />
				  </div>
				 <? }else{ ?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none">None</option>
				  <option value="Rev.">Reverend</option>
				  <option value="Deaconness">Deaconness</option>
				  <option value="other">Other</option>
				  </select><br />
				  <div id="titleother" style="display:none;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="specify..." onfocus="if(this.value == 'specify...') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'specify...'; }" />
				  </div>
				 <? } ?>
				  </td>
				  <td width="30px">&nbsp;</td>
				  <td>Title 2:<br />
				  <input type="text" name="titleoutside" id="titleoutside" class="inputdescription" value="Outside of church" onfocus="if(this.value == 'Outside of church') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'Outside of church'; }" style="width: 180px; height: 2em; border: .1em #39F solid; padding-top: 0.2em; padding-right: 0.5em; padding-bottom: 0.2em; padding-left: 0.5em; font-size: .8em; background:#FFF;" />
				  </td>
				  <td width="30px">&nbsp;</td>
				  <td>
				  <table><tr>
				  <td>Church position?:<br />
				  <select name="yesornoposit" id="yesornoposit" class="selectinput" onchange="checkPosition(this.value)">
				  <option value="no">No</option>
				  <option value="yes">Yes</option>
				  </select>
				  </td></tr>
				  <tr>
				  <td>
				  <div id="yesposition" style="display:none;">
					<textarea name="position" class="textareainput" id="position" cols="45" rows="5"></textarea>
					</div>
					</td></tr></table>
				  </td>
				  </tr>
				  </table>
				  </div>
                  <p>
                  <div style="border:solid #39F .1em; background:#FFF; width:400px; height:80px; margin:0 auto; padding:1em; font-family:Verdana, Geneva, sans-serif; color:#333;"><label for="termsaggreement" style="cursor:pointer;"><p style="color:#000; font-weight:bold; margin:0px; padding:0px;">I agree
                  <input type="checkbox" name="termsaggreement" id="termsaggreement" style="cursor:pointer;" onclick="CheckIfChecked()" /></p><br /><i>to the terms of the church and certify that the above information is true.</i></label></div>
                  </p>
                  <p>
                  <center>
				  <div id="registermemberbtn" style="display:none;">
                    <input type="submit" name="register" class="button" value="   REGISTER   ">
					</div>
                  </center>
                  </p>
         </td>
         </tr>
         </table>
        </form>
        </div>
    
<?	}




/*
<form method="post" action="script.php">
<input type="checkbox" id="required-checkbox" name="agree" onclick="CheckIfChecked()"> Will is a good programmer!
<div id="submit-button-container" style="display:none;">
<input type="submit" value="Submit Button">
</div>
</form>

<noscript>
<p style="font-size:larger;"><b>JavaScript is required to use this form.</b></p>
</noscript>

<script type="text/javascript"><!--
function CheckIfChecked()
{
   var CheckboxID = "required-checkbox";
   var SubmitButtonContainerID = "submit-button-container";
   if( document.getElementById(CheckboxID).checked ) { document.getElementById(SubmitButtonContainerID).style.display = "block"; }
   else { document.getElementById(SubmitButtonContainerID).style.display = "none"; }
}
CheckIfChecked();
//-->
</script>

*/











function adminengfuncviewmemberform(){
	
	$sql = mysql_query(" SELECT * FROM extrastoreroom WHERE id = '1' ");
while($fetch = mysql_fetch_array($sql)){
		$hsn = $fetch['housenumber'];
		$street = $fetch['street'];
		$area = $fetch['area'];
		$cntctadd = $fetch['contactaddress'];
		$telnum = $fetch['telephonenumber'];
		$addmemberid = $fetch['addmemberid'];
		$title1 = $fetch['title1'];
		$title2 = $fetch['title2'];
		$position = $fetch['position'];
	}
	
	?>
<div id="contentbox">
<div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>ACHIMOTA MEMBERS PERSONAL RECORD FORM.</h2></div>
        Below are member information that were provided.
        <div style="height:100px; width:100px; background:#FFF; padding:1em; margin: 1em auto;"><div style="border: solid #39F .1em; width:100px; height:100px;">
		<?php
		echo @$mpp = $_SESSION['memberphoto'];
		?></div></div>
        <div style="background:#FFF; margin:1em auto; padding:1em; border: solid #39F .1em; width:500px; height:auto;">
        <table border="0" align="center">
        <tr>
        <th align="center" colspan="2">Here's your ID:&nbsp;<? echo $addmemberid; ?></th>
        </tr>
        <tr>
        <td>Firstname:</td>
        <td><?php echo $fn = $_SESSION['sess4form1'][0] ?></td>
        </tr>
        <tr>
        <td>Lastname:</td>
        <td><?php echo $ln = $_SESSION['sess4form1'][1] ?></td>
        </tr>
        <tr>
        <td>Middlename:</td>
        <td><?php echo $mn = $_SESSION['sess4form1'][2] ?></td>
        </tr>
        <tr>
        <td>Sex:</td>
        <td><?php echo $gen = $_SESSION['sess4form1'][3] ?></td>
        </tr>
        <tr>
        <td>Congregation:</td>
        <td>
		<?php 
		if($_SESSION['congregation']=="0"){
			$chrchname = $_SESSION['chrchname'];
			$chrchdist = $_SESSION['chrchdist'];
			echo "$chrchname <br> $chrchdist";
			$cong = "$chrchname $chrchdist";
			}else{
			$specchrchname =$_SESSION['specchrchname'];
			$specchrchdist = $_SESSION['specchrchdist'];
			echo "$specchrchname <br> $specchrchdist";
			$cong = "$specchrchname $specchrchdist";
				}
		?></td>
        </tr>
        <tr>
        <td>Date of Birth:</td>
        <td><?php echo $dob = $_SESSION['sess4form1'][4] ?></td>
        </tr>
        <tr>
        <td>Place of Birth:</td>
        <td><?php echo $pob = $_SESSION['sess4form1'][5] ?></td>
        </tr>
        <tr>
        <td>Home Town:</td>
        <td><?php echo $ht = $_SESSION['sess4form1'][6] ?></td>
        </tr>
        <tr>
        <td>Nationality:</td>
        <td><?php 
		if($_SESSION['nationality1']=="others"){
			echo $specnat = $_SESSION['specnat'];
			}else{
				echo $specnat = $_SESSION['ghana'];
				}
		?></td>
        </tr>
        <tr>
        <td>Father's Name:<br />        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;From:</td>
        <td><?php echo $fatherfn = $_SESSION['sess4form1'][7] ?><br /><?php echo $fatherln = $_SESSION['sess4form1'][8] ?></td>
        </tr>
        <tr>
        <td>Mother's Name:<br />        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;From:</td>
        <td><?php echo $motherfn = $_SESSION['sess4form1'][9] ?><br /><?php echo $motherln = $_SESSION['sess4form1'][10] ?></td>
        </tr>
        <tr>
        <td>Languages Spoken:</td>
        <td>
		<?
		if($_SESSION['langspok']=="2"){ ?>
        <table><tr><td>
	<?	$lang2_1 = $_SESSION['2_2-1lang'];
		$lang2writt_1 = $_SESSION['2_written2-1'];
		echo "$lang2_1"; ?>
        </td><td>
	<?	if($lang2writt_1==""){  }else{ echo "&nbsp;$lang2writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang2_2 = $_SESSION['2_2-2lang'];
		$lang2writt_2 = $_SESSION['2_written2-2'];
		echo "<br>$lang2_2"; ?>
        </td><td>
	<?	if($lang2writt_2==""){  }else{ echo "&nbsp;$lang2writt_2"; }
	
	$language = "$lang2_1 <i>$lang2writt_1</i>
	$lang2_2 <i>$lang2writt_2</i>";
	
	?>
        </td></tr></table>
	<?	}elseif($_SESSION['langspok']=="3"){ ?>
        <table border="0"><tr><td>
	<?	$lang3_1 = $_SESSION['3_3-1lang'];
		$lang3writt_1 = $_SESSION['3_written3-1'];
		echo "<br>$lang3_1"; ?>
        </td><td>
	<?	if($lang3writt_1==""){  }else{ echo "&nbsp;$lang3writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_2 = $_SESSION['3_3-2lang'];
		$lang3writt_2 = $_SESSION['3_written3-2'];
		echo "<br>$lang3_2"; ?>
        </td><td>
	<?	if($lang3writt_2==""){  }else{ echo "&nbsp;$lang3writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_3 = $_SESSION['3_3-3lang'];
		$lang3writt_3 = $_SESSION['3_written3-3'];
		echo "<br>$lang3_3"; ?>
        </td><td>
	<?	if($lang3writt_3==""){  }else{ echo "&nbsp;$lang3writt_3"; }
	
	$language = "$lang3_1 <i>$lang3writt_1</i>
	$lang3_2 <i>$lang3writt_2</i>
	$lang3_3 <i>$lang3writt_3</i>";
	
	?>
        </td></tr></table>
	<?	}elseif($_SESSION['langspok']=="4"){ ?>
        <table><tr><td>
	<?	$lang4_1 = $_SESSION['4_4-1lang'];
		$lang4writt_1 = $_SESSION['4_written4-1'];
		echo "<br>$lang4_1"; ?>
        </td><td>
	<?	if($lang4writt_1==""){  }else{ echo "&nbsp;$lang4writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_2 = $_SESSION['4_4-2lang'];
		$lang4writt_2 = $_SESSION['4_written4-2'];
		echo "<br>$lang4_2"; ?>
        </td><td>
	<?	if($lang4writt_2==""){  }else{ echo "&nbsp;$lang4writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_3 = $_SESSION['4_4-3lang'];
		$lang4writt_3 = $_SESSION['4_written4-3'];
		echo "<br>$lang4_3"; ?>
        </td><td>
	<?	if($lang4writt_3==""){  }else{ echo "&nbsp;$lang4writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_4 = $_SESSION['4_4-4lang'];
		$lang4writt_4 = $_SESSION['4_written4-4'];
		echo "<br>$lang4_4"; ?>
        </td><td>
	<?	if($lang4writt_4==""){  }else{ echo "&nbsp;$lang4writt_4"; }
	
	$language = "$lang4_1 <i>$lang4writt_1</i>
	$lang4_2 <i>$lang4writt_2</i>
	$lang4_3 <i>$lang4writt_3</i>
	$lang4_4 <i>$lang4writt_4</i>";
	
	?>
        </td></tr></table>
	<?	}elseif($_SESSION['langspok']=="5"){ ?>
		<table><tr><td>
	<?	$lang5_1 = $_SESSION['5_5-1lang'];
		$lang5writt_1 = $_SESSION['5_written5-1'];
		echo "<br>$lang5_1"; ?>
        </td><td>
	<?	if($lang5writt_1==""){  }else{ echo "&nbsp;$lang5writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_2 = $_SESSION['5_5-2lang'];
		$lang5writt_2 = $_SESSION['5_written5-2'];
		echo "<br>$lang5_2"; ?>
        </td><td>
	<?	if($lang5writt_2==""){  }else{ echo "&nbsp;$lang5writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_3 = $_SESSION['5_5-3lang'];
		$lang5writt_3 = $_SESSION['5_written5-3'];
		echo "<br>$lang5_3"; ?>
        </td><td>
	<?	if($lang5writt_3==""){  }else{ echo "&nbsp;$lang5writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_4 = $_SESSION['5_5-4lang'];
		$lang5writt_4 = $_SESSION['5_written5-4'];
		echo "<br>$lang5_4"; ?>
        </td><td>
	<?	if($lang5writt_4==""){  }else{ echo "&nbsp;$lang5writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang5_5 = $_SESSION['5_5-5lang'];
		$lang5writt_5 = $_SESSION['5_written5-5'];
		echo "<br>$lang5_5"; ?>
        </td><td>
	<?	if($lang5writt_5==""){  }else{ echo "&nbsp;$lang5writt_5"; }
	
	$language = "$lang5_1 <i>$lang5writt_1</i>
	$lang5_2 <i>$lang5writt_2</i>
	$lang5_3 <i>$lang5writt_3</i>
	$lang5_4 <i>$lang6writt_4</i>
	$lang5_5 <i>$lang5writt_5</i>";
	
	?>
        </td></tr></table>
	<?	  }elseif($_SESSION['langspok']=="6"){ ?>
		<table><tr><td>
	<?	$lang6_1 = $_SESSION['6_6-1lang'];
		$lang6writt_1 = $_SESSION['6_written6-1'];
		echo "<br>$lang6_1"; ?>
        </td><td>
	<?	if($lang6writt_1==""){  }else{ echo "&nbsp;$lang6writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_2 = $_SESSION['6_6-2lang'];
		$lang6writt_2 = $_SESSION['6_written6-2'];
		echo "<br>$lang6_2"; ?>
        </td><td>
	<?	if($lang6writt_2==""){  }else{ echo "&nbsp;$lang6writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_3 = $_SESSION['6_6-3lang'];
		$lang6writt_3 = $_SESSION['6_written6-3'];
		echo "<br>$lang6_3"; ?>
        </td><td>
	<?	if($lang6writt_3==""){  }else{ echo "&nbsp;$lang6writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_4 = $_SESSION['6_6-4lang'];
		$lang6writt_4 = $_SESSION['6_written6-4'];
		echo "<br>$lang6_4"; ?>
        </td><td>
	<?	if($lang6writt_4==""){  }else{ echo "&nbsp;$lang6writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang6_5 = $_SESSION['6_6-5lang'];
		$lang6writt_5 = $_SESSION['6_written6-5'];
		echo "<br>$lang6_5"; ?>
        </td><td>
	<?	if($lang6writt_5==""){  }else{ echo "&nbsp;$lang6writt_5"; } ?>
        </td></tr><tr><td>
	<?	$lang6_6 = $_SESSION['6_6-6lang'];
		$lang6writt_6 = $_SESSION['6_written6-6'];
		echo "<br>$lang6_6"; ?>
        </td><td>
	<?	if($lang6writt_6==""){  }else{ echo "&nbsp;$lang6writt_6"; }
	
	$language = "$lang6_1 <i>$lang6writt_1</i>
	$lang6_2 <i>$lang6writt_2</i>
	$lang6_3 <i>$lang6writt_3</i>
	$lang6_4 <i>$lang6writt_4</i>
	$lang6_5 <i>$lang6writt_5</i>
	$lang6_6 <i>$lang6writt_6</i>";
	
	?>
        </td></tr></table>
	<?	}else{$lang1 = $_SESSION['1_lang1'];
		$lang1writt = $_SESSION['1_written1'];
		echo "$lang1";
		if($lang1writt==""){  }else{ echo "&nbsp;$lang1writt"; }
	
	$language = "$lang1 <i>$lang1writt</i>";
	
	
        } ?>
        </td>
        </tr>
        <tr>
        <td>Educational background:</td>
        <td><?php echo $edubg = $_SESSION['sess4form1'][11] ?></td>
        </tr>
        <tr>
        <td>Profession/Occupation:</td>
        <td><?php echo $profocc = $_SESSION['sess4form1'][12] ?></td>
        </tr>
        <tr>
        <td>Baptized?:</td>
        <td>
		<?php 
		if($_SESSION['baptizm'] == "yes"){ 
				if($_SESSION['dateofbaptize'] == "" && $_SESSION['placeofbaptize'] == "" && $_SESSION['officiatingministofbapt'] == ""){
				echo $baptize = "Not yet";
				}else{
		?>
			<table>
                <tr>
                <th><? echo $baptize = "Yes"; ?></th>
                </tr>
                <tr>
                <td>
                <label for="baptizedinfo1" style="cursor:pointer;"><input type="radio" name="baptizedinfo" value="baptized" id="baptizedinfo1" onClick="baptizedInfo(this)" />View details.</label>
               <label for="baptizedinfo2" style="cursor:pointer;"><input type="radio" name="baptizedinfo" value="hidebaptized" id="baptizedinfo2" onClick="baptizedInfo(this)" checked="checked" />Hide details.</label></td>
                </tr></table>
                <div id="viewbaptinfo" style="display:none;">
                <table>
                <tr>
                <td>Date:</td><td><? echo $dobapt = $_SESSION['dateofbaptize']; ?></td>
                </tr>
                <tr>
                <td>Place:</td><td><? echo $pobapt = $_SESSION['placeofbaptize']; ?></td>
                </tr>
                <tr>
                <td>Officiating minister:</td><td><? echo $offminbapt = $_SESSION['officiatingministofbapt']; ?></td>
                </tr>
                <tr>
                <td colspan="2" align="center"><? echo $communeornot = $_SESSION['comune/noncomune']; ?></td>
                </tr>
                </table>
                </div>
		<? }	
		
		}else{
				echo $baptize = $_SESSION['notyetbaptized'];
				}
		?></td>
        </tr>
        <tr>
        <td>Natural Ability:</td>
        <td><?php echo $natab = $_SESSION['sess4form2']['0']; ?></td>
        </tr>
        <tr>
        <td>Spiritual Gifting:</td>
        <td><?php echo $spirgif = $_SESSION['sess4form2']['1']; ?></td>
        </tr>
        <tr>
        <td>Marital Status:</td>
        <td><?php
        if($_SESSION['maritalstatus'] == "single"){
			echo $mstatus = $_SESSION['single'];
			if($_SESSION['MStatusanychild'] == "nochildren"){
				$_SESSION['singlenochild'];
				}else{
					$withchild1 = $_SESSION['MStatusnumofchild'];
					if($_SESSION['MStatusnumofchild'] == ""){
					
					}elseif($_SESSION['MStatusnumofchild'] == "1"){
						echo $numchil = "&nbsp;with 1 child.";
						}else{
							echo $numchil = "&nbsp;with $withchild1 children.";
							}
					}
					
			@$maritalstatus = "$mstatus";
			@$numchil = "$numchil";
			
			}elseif($_SESSION['maritalstatus'] == "married"){
			$mstatus = $_SESSION['married'];
			@$maritalstatus = "$mstatus";
			?>
	  		<table border="0">
            <tr><th align="center">Married</th></tr>
            <tr>
            <td><label for="marriedinfo1" style="cursor:pointer;"><input type="radio" name="marriedinfo" value="married" id="marriedinfo1" onClick="marriedInfo(this)" />View details.</label>
               <label for="marriedinfo2" style="cursor:pointer;"><input type="radio" name="marriedinfo" value="hidemarried" id="marriedinfo2" onClick="marriedInfo(this)" checked="checked" />Hide details.</label></td>
            </tr>
            </table>
            
            <div id="viewmarriedinfo" style="display:none;">
            <table>
            <tr><td><? $married = "married"; ?><ul style="list-style: none;"><li>Date: <? echo $dom = $_SESSION['marrieddom']; ?></li><li>Place: <? echo $pom = $_SESSION['marriedpom']; ?></li><li>Type: <? echo $tom = $_SESSION['marriedtypeof']; ?></li></ul></td></tr>
            
            <tr><td><b>Details of Spouse:</b>
            <ol style="margin:0;"><li type="a"><p>Name: <br><? echo $spousefn = $_SESSION['marriednameofpartner']; echo "&nbsp;"; echo $spouseln = $_SESSION['SPLname']; $spousename = "$spousefn&nbsp;$spouseln"; ?></p></li>
            <li type="a"><p>Date of Birth: <br><? echo $spousedob = $_SESSION['marriedSPdob']; ?></p></li><li type="a"><p>Place of Birth: <br><? echo $spousepob = $_SESSION['marriedSPpob']; ?></p></li><li type="a"><p>Home Town: <br><? echo $spouseht = $_SESSION['marriedSPhomeT']; ?></p></li><li type="a"><p>
            
            Nationality: <br><? if($_SESSION['SPnationality'] == "others"){ echo $spousenat = $_SESSION['SPcountry']; }else{ echo $spousenat = $_SESSION['SPnation']; } ?>
            
            </p></li><li type="a"><p>Educational Background: <br><? echo $spouseedubg = $_SESSION['marriedSPedubg']; ?></p></li><li type="a"><p>Profession: <br><? echo $spouseprofocc = $_SESSION['marriedSPprof']; ?></p></li><li type="a"><p>
            
            
            
            Language(s) Spoken: <br />
			<? if($_SESSION['SPlangspoken']=="2"){ ?>
        <table><tr><td>
	<?	$lang2_1 = $_SESSION['SP2_2-1lang'];
		$lang2writt_1 = $_SESSION['SP2_written2-1'];
		echo "$lang2_1"; ?>
        </td><td>
	<?	if($lang2writt_1==""){  }else{ echo "&nbsp;$lang2writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang2_2 = $_SESSION['SP2_2-2lang'];
		$lang2writt_2 = $_SESSION['SP2_written2-2'];
		echo "<br>$lang2_2"; ?>
        </td><td>
	<?	if($lang2writt_2==""){  }else{ echo "&nbsp;$lang2writt_2"; }
	
	$spouselang = "$lang2_1 <i>$lang2writt_1</i>
	$lang2_2 <i>$lang2writt_2</i>";
	
	?>
        </td></tr></table>
	<?	}elseif($_SESSION['SPlangspoken']=="3"){ ?>
        <table><tr><td>
	<?	$lang3_1 = $_SESSION['SP3_3-1lang'];
		$lang3writt_1 = $_SESSION['SP3_written3-1'];
		echo "<br>$lang3_1"; ?>
        </td><td>
	<?	if($lang3writt_1==""){  }else{ echo "&nbsp;$lang3writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_2 = $_SESSION['SP3_3-2lang'];
		$lang3writt_2 = $_SESSION['SP3_written3-2'];
		echo "<br>$lang3_2"; ?>
        </td><td>
	<?	if($lang3writt_2==""){  }else{ echo "&nbsp;$lang3writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_3 = $_SESSION['SP3_3-3lang'];
		$lang3writt_3 = $_SESSION['SP3_written3-3'];
		echo "<br>$lang3_3"; ?>
        </td><td>
	<?	if($lang3writt_3==""){  }else{ echo "&nbsp;$lang3writt_3"; }
	
	$spouselang = "$lang3_1 <i>$lang3writt_1</i>
	$lang3_2 <i>$lang3writt_2</i>
	$lang3_3 <i>$lang3writt_3</i>";
	
	?>
        </td></tr></table>
	<?	}elseif($_SESSION['SPlangspoken']=="4"){ ?>
        <table><tr><td>
	<?	$lang4_1 = $_SESSION['SP4_4-1lang'];
		$lang4writt_1 = $_SESSION['SP4_written4-1'];
		echo "<br>$lang4_1"; ?>
        </td><td>
	<?	if($lang4writt_1==""){  }else{ echo "&nbsp;$lang4writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_2 = $_SESSION['SP4_4-2lang'];
		$lang4writt_2 = $_SESSION['SP4_written4-2'];
		echo "<br>$lang4_2"; ?>
        </td><td>
	<?	if($lang4writt_2==""){  }else{ echo "&nbsp;$lang4writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_3 = $_SESSION['SP4_4-3lang'];
		$lang4writt_3 = $_SESSION['SP4_written4-3'];
		echo "<br>$lang4_3"; ?>
        </td><td>
	<?	if($lang4writt_3==""){  }else{ echo "&nbsp;$lang4writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_4 = $_SESSION['SP4_4-4lang'];
		$lang4writt_4 = $_SESSION['SP4_written4-4'];
		echo "<br>$lang4_4"; ?>
        </td><td>
	<?	if($lang4writt_4==""){  }else{ echo "&nbsp;$lang4writt_4"; }
	
	$spouselang = "$lang4_1 <i>$lang4writt_1</i>
	$lang4_2 <i>$lang4writt_2</i>
	$lang4_3 <i>$lang4writt_3</i>
	$lang4_4 <i>$lang4writt_4</i>";
	
	?>
        </td></tr></table>
	<?	}elseif($_SESSION['SPlangspoken']=="5"){ ?>
		<table><tr><td>
	<?	$lang5_1 = $_SESSION['SP5_5-1lang'];
		$lang5writt_1 = $_SESSION['SP5_written5-1'];
		echo "<br>$lang5_1"; ?>
        </td><td>
	<?	if($lang5writt_1==""){  }else{ echo "&nbsp;$lang5writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_2 = $_SESSION['SP5_5-2lang'];
		$lang5writt_2 = $_SESSION['SP5_written5-2'];
		echo "<br>$lang5_2"; ?>
        </td><td>
	<?	if($lang5writt_2==""){  }else{ echo "&nbsp;$lang5writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_3 = $_SESSION['SP5_5-3lang'];
		$lang5writt_3 = $_SESSION['SP5_written5-3'];
		echo "<br>$lang5_3"; ?>
        </td><td>
	<?	if($lang5writt_3==""){  }else{ echo "&nbsp;$lang5writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_4 = $_SESSION['SP5_5-4lang'];
		$lang5writt_4 = $_SESSION['SP5_written5-4'];
		echo "<br>$lang5_4"; ?>
        </td><td>
	<?	if($lang5writt_4==""){  }else{ echo "&nbsp;$lang5writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang5_5 = $_SESSION['SP5_5-5lang'];
		$lang5writt_5 = $_SESSION['SP5_written5-5'];
		echo "<br>$lang5_5"; ?>
        </td><td>
	<?	if($lang5writt_5==""){  }else{ echo "&nbsp;$lang5writt_5"; }
	
	$spouselang = "$lang5_1 <i>$lang5writt_1</i>
	$lang5_2 <i>$lang5writt_2</i>
	$lang5_3 <i>$lang5writt_3</i>
	$lang5_4 <i>$lang6writt_4</i>
	$lang5_5 <i>$lang5writt_5</i>";
	
	?>
        </td></tr></table>
	<?	  }elseif($_SESSION['SPlangspoken']=="6"){ ?>
		<table><tr><td>
	<?	$lang6_1 = $_SESSION['SP6_6-1lang'];
		$lang6writt_1 = $_SESSION['SP6_written6-1'];
		echo "<br>$lang6_1"; ?>
        </td><td>
	<?	if($lang6writt_1==""){  }else{ echo "&nbsp;$lang6writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_2 = $_SESSION['SP6_6-2lang'];
		$lang6writt_2 = $_SESSION['SP6_written6-2'];
		echo "<br>$lang6_2"; ?>
        </td><td>
	<?	if($lang6writt_2==""){  }else{ echo "&nbsp;$lang6writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_3 = $_SESSION['SP6_6-3lang'];
		$lang6writt_3 = $_SESSION['SP6_written6-3'];
		echo "<br>$lang6_3"; ?>
        </td><td>
	<?	if($lang6writt_3==""){  }else{ echo "&nbsp;$lang6writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_4 = $_SESSION['SP6_6-4lang'];
		$lang6writt_4 = $_SESSION['SP6_written6-4'];
		echo "<br>$lang6_4"; ?>
        </td><td>
	<?	if($lang6writt_4==""){  }else{ echo "&nbsp;$lang6writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang6_5 = $_SESSION['SP6_6-5lang'];
		$lang6writt_5 = $_SESSION['SP6_written6-5'];
		echo "<br>$lang6_5"; ?>
        </td><td>
	<?	if($lang6writt_5==""){  }else{ echo "&nbsp;$lang6writt_5"; } ?>
        </td></tr><tr><td>
	<?	$lang6_6 = $_SESSION['SP6_6-6lang'];
		$lang6writt_6 = $_SESSION['SP6_written6-6'];
		echo "<br>$lang6_6"; ?>
        </td><td>
	<?	if($lang6writt_6==""){  }else{ echo "&nbsp;$lang6writt_6"; }
	
	$spouselang = "$lang6_1 <i>$lang6writt_1</i>
	$lang6_2 <i>$lang6writt_2</i>
	$lang6_3 <i>$lang6writt_3</i>
	$lang6_4 <i>$lang6writt_4</i>
	$lang6_5 <i>$lang6writt_5</i>
	$lang6_6 <i>$lang6writt_6</i>";
	
	?>
        </td></tr></table>
	<?	}else{$lang1 = $_SESSION['SP1_lang1'];
		$lang1writt = $_SESSION['SP1_written1'];
		echo "$lang1";
		if($lang1writt==""){  }else{ echo "&nbsp;$lang1writt"; }
	
	$spouselang = "$lang1 <i>$lang1writt</i>";
	
	
        } ?>
            
            
            
            </p></li><li type="a"><p>Denomination: <br><? echo $spousedenom = $_SESSION['SPdenomination']; ?></p></li>
            </ol></td></tr>
            
            <tr>
            <td><b>Number of Children:</b>
            <ul style="margin:0; list-style:none;">
            <li><i>From Present:</i> <? echo $preschil = $_SESSION['SPnumofchildCM']; ?></li>
            <li><i>From Previous:</i> <? echo $prevchil = $_SESSION['SPnumofchildPM']; ?></li>
            <li><i><b>Total:</b></i><b> <? echo $_SESSION['SPnumofchildCM'] + $_SESSION['SPnumofchildPM']; ?></b></li>
            </ul>
            </td>
            </tr>
            </table>
            </div>
		<?		}elseif($_SESSION['maritalstatus'] == "divorced"){
			echo $mstatus = $_SESSION['divorced'];
			if($_SESSION['MStatusanychild'] == "nochildren"){
				$_SESSION['divorcednochild'];
				}else{
					$withchild2 = $_SESSION['MStatusnumofchild'];
					if($_SESSION['MStatusnumofchild'] == ""){
					
					}elseif($_SESSION['MStatusnumofchild'] == "1"){
						echo $numchil = "&nbsp;with 1 child.";
						}else{
							echo $numchil = "&nbsp;with $withchild2 children.";
							}
					}
					@$maritalstatus = "$mstatus";
					@$numchil = "$numchil";
					
			}else{
				echo $mstatus = $_SESSION['widow'];
			if($_SESSION['MStatusanychild'] == "nochildren"){
				$_SESSION['widownochild'];
				}else{
					$withchild3 = $_SESSION['MStatusnumofchild'];
					if($_SESSION['MStatusnumofchild'] == ""){
					
					}elseif($_SESSION['MStatusnumofchild'] == "1"){
						echo $numchil = "&nbsp;with 1 child.";
						}else{
							echo $numchil = "&nbsp;with $withchild3 children.";
							}
					}
					@$maritalstatus = "$mstatus";
					@$numchil = "$numchil";
					
					
				}
		?>
        </td>
        </tr>
        <tr>
        <td>Hse/No:</td>
        <td><?php echo $hsn; ?></td>
        </tr>
        <tr>
        <td>Street:</td>
        <td><?php echo $street; ?></td>
        </tr>
        <tr>
        <td>Area:</td>
        <td><?php echo $area; ?></td>
        </tr>
        <tr>
        <td>Contact No.:</td>
        <td><?php echo $cntctadd; ?></td>
        </tr>
        <tr>
        <td>Telephone No.:</td>
        <td><?php echo $telnum; ?></td>
        </tr>
        <tr>
        <td colspan="2" align="center"><form action="adminenglishfuncaddmember.php"><input type="submit" name="memberregfin" class="button" value="FINISH"></form>
        </td>
        </tr>
        </table>
        </div>
</div>
	
<? 	
		
if( @mysql_query("INSERT INTO addmember(memberid, title1, title2, position, firstname, lastname, middlename, gender, congregation, dob, pob, hometown, nationality, fathername, fatherhometown, mothername, motherhometown, langspoken, edubg, profocc, baptized, dobaptized, pobaptized, officiatingminister, communicant, naturalability, spiritualgifting, maritalstatus, withchild, dom, pom, typeofmarriage, spousefn, spousedob, spousepob, spouseht, spousenat, spouseedubg, spouseprofocc, spouselangspok, spousedenomination, spousepreschil, spouseprevchil, housenum, street, area, contactadd, telnum, memberpic) value('$addmemberid', '$title1', '$title2', '$position', '$fn', '$ln', '$mn', '$gen', '$cong', '$dob', '$pob', '$ht', '$specnat', '$fatherfn', '$fatherln', '$motherfn', '$motherln', '$language', '$edubg', '$profocc', '$baptize', '$dobapt', '$pobapt', '$offminbapt', '$communeornot', '$natab', '$spirgif', '$maritalstatus', '$numchil', '$dom', '$pom', '$tom', '$spousename', '$spousedob', '$spousepob', '$spouseht', '$spousenat', '$spouseedubg', '$spouseprofocc', '$spouselang', '$spousedenom', '$preschil', '$prevchil', '$hsn', '$street', '$area', '$cntctadd', '$telnum', '$mpp') ") ){
			}else{
				echo "Something has got to be wrong..".mysql_error();
				}
		

}







function adminengfuncviewmemberformprocessing(){
		
	$sql = mysql_query(" SELECT * FROM extrastoreroom WHERE id = '1' ");
while($fetch = mysql_fetch_array($sql)){
		$hsn = $fetch['housenumber'];
		$street = $fetch['street'];
		$area = $fetch['area'];
		$cntctadd = $fetch['contactaddress'];
		$telnum = $fetch['telephonenumber'];
		$addmemberid = $fetch['addmemberid'];
	}
	
	?>
<div id="contentbox">
<div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>ACHIMOTA MEMBERS PERSONAL RECORD FORM.</h2></div>
        Below are member information that were provided.
        <div style="height:100px; width:100px; background:#FFF; padding:1em; margin: 1em auto;"><div style="border: solid #39F .1em; width:100px; height:100px;"><?php echo @$_SESSION['memberphoto']; ?></div></div>
        <div style="background:#FFF; margin:1em auto; border: solid #39F .1em; width:500px; height:auto; text-align:center;">
        <div style=" margin: 0 auto; background: rgba(0, 0, 0, 0.1)">
		<table align="center"><tr><td>&nbsp;</td><td><? preloader(); ?></td><td>&nbsp;</td></tr></table></div>
        <table border="0" align="center">
        <tr>
        <th align="center" colspan="2">Here's your ID:&nbsp;<? echo $addmemberid; ?></th>
        </tr>
        <tr>
        <td>Firstname:</td>
        <td><?php echo $fn = $_SESSION['sess4form1'][0] ?></td>
        </tr>
        <tr>
        <td>Lastname:</td>
        <td><?php echo $ln = $_SESSION['sess4form1'][1] ?></td>
        </tr>
        <tr>
        <td>Middlename:</td>
        <td><?php echo $mn = $_SESSION['sess4form1'][2] ?></td>
        </tr>
        <tr>
        <td>Sex:</td>
        <td><?php echo $gender = $_SESSION['sess4form1'][3] ?></td>
        </tr>
        <tr>
        <td>Congregation:</td>
        <td>
		<?php 
		if($_SESSION['congregation']=="0"){
			$chrchname = $_SESSION['chrchname'];
			$chrchdist = $_SESSION['chrchdist'];
			echo "$chrchname <br> $chrchdist";
			}else{
			$specchrchname =$_SESSION['specchrchname'];
			$specchrchdist = $_SESSION['specchrchdist'];
			echo "$specchrchname <br> $specchrchdist";
				}
		?></td>
        </tr>
        <tr>
        <td>Date of Birth:</td>
        <td><?php echo $_SESSION['sess4form1'][4] ?></td>
        </tr>
        <tr>
        <td>Place of Birth:</td>
        <td><?php echo $_SESSION['sess4form1'][5] ?></td>
        </tr>
        <tr>
        <td>Home Town:</td>
        <td><?php echo $_SESSION['sess4form1'][6] ?></td>
        </tr>
        <tr>
        <td>Nationality:</td>
        <td><?php 
		if($_SESSION['nationality1']=="others"){
			echo $_SESSION['specnat'];
			}else{
				echo $_SESSION['ghana'];
				}
		?></td>
        </tr>
        <tr>
        <td>Father's Name:<br />        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;From:</td>
        <td><?php echo $_SESSION['sess4form1'][7] ?><br /><?php echo $_SESSION['sess4form1'][8] ?></td>
        </tr>
        <tr>
        <td>Mother's Name:<br />        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;From:</td>
        <td><?php echo $_SESSION['sess4form1'][9] ?><br /><?php echo $_SESSION['sess4form1'][10] ?></td>
        </tr>
        <tr>
        <td>Languages Spoken:</td>
        <td>
		<?
		if($_SESSION['langspok']=="2"){ ?>
        <table><tr><td>
	<?	$lang2_1 = $_SESSION['2_2-1lang'];
		$lang2writt_1 = $_SESSION['2_written2-1'];
		echo "$lang2_1"; ?>
        </td><td>
	<?	if($lang2writt_1==""){  }else{ echo "&nbsp;$lang2writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang2_2 = $_SESSION['2_2-2lang'];
		$lang2writt_2 = $_SESSION['2_written2-2'];
		echo "<br>$lang2_2"; ?>
        </td><td>
	<?	if($lang2writt_2==""){  }else{ echo "&nbsp;$lang2writt_2"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['langspok']=="3"){ ?>
        <table><tr><td>
	<?	$lang3_1 = $_SESSION['3_3-1lang'];
		$lang3writt_1 = $_SESSION['3_written3-1'];
		echo "<br>$lang3_1"; ?>
        </td><td>
	<?	if($lang3writt_1==""){  }else{ echo "&nbsp;$lang3writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_2 = $_SESSION['3_3-2lang'];
		$lang3writt_2 = $_SESSION['3_written3-2'];
		echo "<br>$lang3_2"; ?>
        </td><td>
	<?	if($lang3writt_2==""){  }else{ echo "&nbsp;$lang3writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_3 = $_SESSION['3_3-3lang'];
		$lang3writt_3 = $_SESSION['3_written3-3'];
		echo "<br>$lang3_3"; ?>
        </td><td>
	<?	if($lang3writt_3==""){  }else{ echo "&nbsp;$lang3writt_3"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['langspok']=="4"){ ?>
        <table><tr><td>
	<?	$lang4_1 = $_SESSION['4_4-1lang'];
		$lang4writt_1 = $_SESSION['4_written4-1'];
		echo "<br>$lang4_1"; ?>
        </td><td>
	<?	if($lang4writt_1==""){  }else{ echo "&nbsp;$lang4writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_2 = $_SESSION['4_4-2lang'];
		$lang4writt_2 = $_SESSION['4_written4-2'];
		echo "<br>$lang4_2"; ?>
        </td><td>
	<?	if($lang4writt_2==""){  }else{ echo "&nbsp;$lang4writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_3 = $_SESSION['4_4-3lang'];
		$lang4writt_3 = $_SESSION['4_written4-3'];
		echo "<br>$lang4_3"; ?>
        </td><td>
	<?	if($lang4writt_3==""){  }else{ echo "&nbsp;$lang4writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_4 = $_SESSION['4_4-4lang'];
		$lang4writt_4 = $_SESSION['4_written4-4'];
		echo "<br>$lang4_4"; ?>
        </td><td>
	<?	if($lang4writt_4==""){  }else{ echo "&nbsp;$lang4writt_4"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['langspok']=="5"){ ?>
		<table><tr><td>
	<?	$lang5_1 = $_SESSION['5_5-1lang'];
		$lang5writt_1 = $_SESSION['5_written5-1'];
		echo "<br>$lang5_1"; ?>
        </td><td>
	<?	if($lang5writt_1==""){  }else{ echo "&nbsp;$lang5writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_2 = $_SESSION['5_5-2lang'];
		$lang5writt_2 = $_SESSION['5_written5-2'];
		echo "<br>$lang5_2"; ?>
        </td><td>
	<?	if($lang5writt_2==""){  }else{ echo "&nbsp;$lang5writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_3 = $_SESSION['5_5-3lang'];
		$lang5writt_3 = $_SESSION['5_written5-3'];
		echo "<br>$lang5_3"; ?>
        </td><td>
	<?	if($lang5writt_3==""){  }else{ echo "&nbsp;$lang5writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_4 = $_SESSION['5_5-4lang'];
		$lang5writt_4 = $_SESSION['5_written5-4'];
		echo "<br>$lang5_4"; ?>
        </td><td>
	<?	if($lang5writt_4==""){  }else{ echo "&nbsp;$lang5writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang5_5 = $_SESSION['5_5-5lang'];
		$lang5writt_5 = $_SESSION['5_written5-5'];
		echo "<br>$lang5_5"; ?>
        </td><td>
	<?	if($lang5writt_5==""){  }else{ echo "&nbsp;$lang5writt_5"; } ?>
        </td></tr></table>
	<?	  }elseif($_SESSION['langspok']=="6"){ ?>
		<table><tr><td>
	<?	$lang6_1 = $_SESSION['6_6-1lang'];
		$lang6writt_1 = $_SESSION['6_written6-1'];
		echo "<br>$lang6_1"; ?>
        </td><td>
	<?	if($lang6writt_1==""){  }else{ echo "&nbsp;$lang6writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_2 = $_SESSION['6_6-2lang'];
		$lang6writt_2 = $_SESSION['6_written6-2'];
		echo "<br>$lang6_2"; ?>
        </td><td>
	<?	if($lang6writt_2==""){  }else{ echo "&nbsp;$lang6writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_3 = $_SESSION['6_6-3lang'];
		$lang6writt_3 = $_SESSION['6_written6-3'];
		echo "<br>$lang6_3"; ?>
        </td><td>
	<?	if($lang6writt_3==""){  }else{ echo "&nbsp;$lang6writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_4 = $_SESSION['6_6-4lang'];
		$lang6writt_4 = $_SESSION['6_written6-4'];
		echo "<br>$lang6_4"; ?>
        </td><td>
	<?	if($lang6writt_4==""){  }else{ echo "&nbsp;$lang6writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang6_5 = $_SESSION['6_6-5lang'];
		$lang6writt_5 = $_SESSION['6_written6-5'];
		echo "<br>$lang6_5"; ?>
        </td><td>
	<?	if($lang6writt_5==""){  }else{ echo "&nbsp;$lang6writt_5"; } ?>
        </td></tr><tr><td>
	<?	$lang6_6 = $_SESSION['6_6-6lang'];
		$lang6writt_6 = $_SESSION['6_written6-6'];
		echo "<br>$lang6_6"; ?>
        </td><td>
	<?	if($lang6writt_6==""){  }else{ echo "&nbsp;$lang6writt_6"; } ?>
        </td></tr></table>
	<?	}else{$lang1 = $_SESSION['1_lang1'];
		$lang1writt = $_SESSION['1_written1'];
		echo "$lang1";
		if($lang1writt==""){  }else{ echo "&nbsp;$lang1writt"; }
        } ?>
        </td>
        </tr>
        <tr>
        <td>Educational background:</td>
        <td><?php echo $_SESSION['sess4form1'][11] ?></td>
        </tr>
        <tr>
        <td>Profession/Occupation:</td>
        <td><?php echo $_SESSION['sess4form1'][12] ?></td>
        </tr>
        <tr>
        <td>Baptized?:</td>
        <td>
		<?php 
		if($_SESSION['baptizm'] == "yes"){ 
				if($_SESSION['dateofbaptize'] == "" && $_SESSION['placeofbaptize'] == "" && $_SESSION['officiatingministofbapt'] == ""){
				echo $baptize = "Not yet";
				}else{ ?>
			<table>
                <tr>
                <th>Baptized</th>
                </tr>
                <tr>
                <td>
                <label for="baptizedinfo1" style="cursor:pointer;"><input type="radio" name="baptizedinfo" value="baptized" id="baptizedinfo1" onClick="baptizedInfo(this)" />View details.</label>
               <label for="baptizedinfo2" style="cursor:pointer;"><input type="radio" name="baptizedinfo" value="hidebaptized" id="baptizedinfo2" onClick="baptizedInfo(this)" checked="checked" />Hide details.</label></td>
                </tr></table>
                <div id="viewbaptinfo" style="display:none;">
                <table>
                <tr>
                <td>Date:</td><td><? echo $_SESSION['dateofbaptize']; ?></td>
                </tr>
                <tr>
                <td>Place:</td><td><? echo $_SESSION['placeofbaptize']; ?></td>
                </tr>
                <tr>
                <td>Officiating minister:</td><td><? echo $_SESSION['officiatingministofbapt']; ?></td>
                </tr>
                <tr>
                <td colspan="2" align="center"><? echo $_SESSION['comune/noncomune']; ?></td>
                </tr>
                </table>
                </div>
		<? }

		}else{
				echo $_SESSION['notyetbaptized'];
				}
		?></td>
        </tr>
        <tr>
        <td>Natural Ability:</td>
        <td><?php echo $_SESSION['sess4form2']['0']; ?></td>
        </tr>
        <tr>
        <td>Spiritual Gifting:</td>
        <td><?php echo $_SESSION['sess4form2']['1']; ?></td>
        </tr>
        <tr>
        <td>Marital Status:</td>
        <td><?php
        if($_SESSION['maritalstatus'] == "single"){
			echo $_SESSION['single'];
			if($_SESSION['MStatusanychild'] == "nochildren"){
				$_SESSION['singlenochild'];
				}else{
					$withchild1 = $_SESSION['MStatusnumofchild'];
					if($_SESSION['MStatusnumofchild'] == ""){
					
					}elseif($_SESSION['MStatusnumofchild'] == "1"){
						echo "&nbsp;with 1 child.";
						}else{
							echo "&nbsp;with $withchild1 children.";
							}
					}
			
			}elseif($_SESSION['maritalstatus'] == "married"){ ?>
	  		<table border="0">
            <tr><th align="center">Married</th></tr>
            <tr>
            <td><label for="marriedinfo1" style="cursor:pointer;"><input type="radio" name="marriedinfo" value="married" id="marriedinfo1" onClick="marriedInfo(this)" />View details.</label>
               <label for="marriedinfo2" style="cursor:pointer;"><input type="radio" name="marriedinfo" value="hidemarried" id="marriedinfo2" onClick="marriedInfo(this)" checked="checked" />Hide details.</label></td>
            </tr>
            </table>
            
            <div id="viewmarriedinfo" style="display:none;">
            <table>
            <tr><td><ul style="list-style: none;"><li>Date: <? echo $_SESSION['marrieddom']; ?></li><li>Place: <? echo $_SESSION['marriedpom']; ?></li><li>Type: <? echo $_SESSION['marriedtypeof']; ?></li></ul></td></tr>
            
            <tr><td><b>Details of Spouse:</b>
            <ol style="margin:0;"><li type="a"><p>Name: <br><? echo $_SESSION['marriednameofpartner']; echo "&nbsp;"; echo $_SESSION['SPLname']; ?></p></li>
            <li type="a"><p>Date of Birth: <br><? echo $_SESSION['marriedSPdob']; ?></p></li><li type="a"><p>Place of Birth: <br><? echo $_SESSION['marriedSPpob']; ?></p></li><li type="a"><p>Home Town: <br><? echo $_SESSION['marriedSPhomeT']; ?></p></li><li type="a"><p>
            
            Nationality: <br><? if($_SESSION['SPnationality'] == "others"){ echo $_SESSION['SPcountry']; }else{ echo $_SESSION['SPnation']; } ?>
            
            </p></li><li type="a"><p>Educationalal Background: <br><? echo $_SESSION['marriedSPedubg']; ?></p></li><li type="a"><p>Profession: <br><? echo $_SESSION['marriedSPprof']; ?></p></li><li type="a"><p>
            
            
            
            Language(s) Spoken: 
			<? if($_SESSION['SPlangspoken']=="2"){ ?>
        <table><tr><td>
	<?	$lang2_1 = $_SESSION['SP2_2-1lang'];
		$lang2writt_1 = $_SESSION['SP2_written2-1'];
		echo "$lang2_1"; ?>
        </td><td>
	<?	if($lang2writt_1==""){  }else{ echo "&nbsp;$lang2writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang2_2 = $_SESSION['SP2_2-2lang'];
		$lang2writt_2 = $_SESSION['SP2_written2-2'];
		echo "<br>$lang2_2"; ?>
        </td><td>
	<?	if($lang2writt_2==""){  }else{ echo "&nbsp;$lang2writt_2"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['SPlangspoken']=="3"){ ?>
        <table><tr><td>
	<?	$lang3_1 = $_SESSION['SP3_3-1lang'];
		$lang3writt_1 = $_SESSION['SP3_written3-1'];
		echo "<br>$lang3_1"; ?>
        </td><td>
	<?	if($lang3writt_1==""){  }else{ echo "&nbsp;$lang3writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_2 = $_SESSION['SP3_3-2lang'];
		$lang3writt_2 = $_SESSION['SP3_written3-2'];
		echo "<br>$lang3_2"; ?>
        </td><td>
	<?	if($lang3writt_2==""){  }else{ echo "&nbsp;$lang3writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_3 = $_SESSION['SP3_3-3lang'];
		$lang3writt_3 = $_SESSION['SP3_written3-3'];
		echo "<br>$lang3_3"; ?>
        </td><td>
	<?	if($lang3writt_3==""){  }else{ echo "&nbsp;$lang3writt_3"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['SPlangspoken']=="4"){ ?>
        <table><tr><td>
	<?	$lang4_1 = $_SESSION['SP4_4-1lang'];
		$lang4writt_1 = $_SESSION['SP4_written4-1'];
		echo "<br>$lang4_1"; ?>
        </td><td>
	<?	if($lang4writt_1==""){  }else{ echo "&nbsp;$lang4writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_2 = $_SESSION['SP4_4-2lang'];
		$lang4writt_2 = $_SESSION['SP4_written4-2'];
		echo "<br>$lang4_2"; ?>
        </td><td>
	<?	if($lang4writt_2==""){  }else{ echo "&nbsp;$lang4writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_3 = $_SESSION['SP4_4-3lang'];
		$lang4writt_3 = $_SESSION['SP4_written4-3'];
		echo "<br>$lang4_3"; ?>
        </td><td>
	<?	if($lang4writt_3==""){  }else{ echo "&nbsp;$lang4writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_4 = $_SESSION['SP4_4-4lang'];
		$lang4writt_4 = $_SESSION['SP4_written4-4'];
		echo "<br>$lang4_4"; ?>
        </td><td>
	<?	if($lang4writt_4==""){  }else{ echo "&nbsp;$lang4writt_4"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['SPlangspoken']=="5"){ ?>
		<table><tr><td>
	<?	$lang5_1 = $_SESSION['SP5_5-1lang'];
		$lang5writt_1 = $_SESSION['SP5_written5-1'];
		echo "<br>$lang5_1"; ?>
        </td><td>
	<?	if($lang5writt_1==""){  }else{ echo "&nbsp;$lang5writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_2 = $_SESSION['SP5_5-2lang'];
		$lang5writt_2 = $_SESSION['SP5_written5-2'];
		echo "<br>$lang5_2"; ?>
        </td><td>
	<?	if($lang5writt_2==""){  }else{ echo "&nbsp;$lang5writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_3 = $_SESSION['SP5_5-3lang'];
		$lang5writt_3 = $_SESSION['SP5_written5-3'];
		echo "<br>$lang5_3"; ?>
        </td><td>
	<?	if($lang5writt_3==""){  }else{ echo "&nbsp;$lang5writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_4 = $_SESSION['SP5_5-4lang'];
		$lang5writt_4 = $_SESSION['SP5_written5-4'];
		echo "<br>$lang5_4"; ?>
        </td><td>
	<?	if($lang5writt_4==""){  }else{ echo "&nbsp;$lang5writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang5_5 = $_SESSION['SP5_5-5lang'];
		$lang5writt_5 = $_SESSION['SP5_written5-5'];
		echo "<br>$lang5_5"; ?>
        </td><td>
	<?	if($lang5writt_5==""){  }else{ echo "&nbsp;$lang5writt_5"; } ?>
        </td></tr></table>
	<?	  }elseif($_SESSION['SPlangspoken']=="6"){ ?>
		<table><tr><td>
	<?	$lang6_1 = $_SESSION['SP6_6-1lang'];
		$lang6writt_1 = $_SESSION['SP6_written6-1'];
		echo "<br>$lang6_1"; ?>
        </td><td>
	<?	if($lang6writt_1==""){  }else{ echo "&nbsp;$lang6writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_2 = $_SESSION['SP6_6-2lang'];
		$lang6writt_2 = $_SESSION['SP6_written6-2'];
		echo "<br>$lang6_2"; ?>
        </td><td>
	<?	if($lang6writt_2==""){  }else{ echo "&nbsp;$lang6writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_3 = $_SESSION['SP6_6-3lang'];
		$lang6writt_3 = $_SESSION['SP6_written6-3'];
		echo "<br>$lang6_3"; ?>
        </td><td>
	<?	if($lang6writt_3==""){  }else{ echo "&nbsp;$lang6writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_4 = $_SESSION['SP6_6-4lang'];
		$lang6writt_4 = $_SESSION['SP6_written6-4'];
		echo "<br>$lang6_4"; ?>
        </td><td>
	<?	if($lang6writt_4==""){  }else{ echo "&nbsp;$lang6writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang6_5 = $_SESSION['SP6_6-5lang'];
		$lang6writt_5 = $_SESSION['SP6_written6-5'];
		echo "<br>$lang6_5"; ?>
        </td><td>
	<?	if($lang6writt_5==""){  }else{ echo "&nbsp;$lang6writt_5"; } ?>
        </td></tr><tr><td>
	<?	$lang6_6 = $_SESSION['SP6_6-6lang'];
		$lang6writt_6 = $_SESSION['SP6_written6-6'];
		echo "<br>$lang6_6"; ?>
        </td><td>
	<?	if($lang6writt_6==""){  }else{ echo "&nbsp;$lang6writt_6"; } ?>
        </td></tr></table>
	<?	}else{$lang1 = $_SESSION['SP1_lang1'];
		$lang1writt = $_SESSION['SP1_written1'];
		echo "$lang1";
		if($lang1writt==""){  }else{ echo "&nbsp;$lang1writt"; }
        } ?>
            
            
            
            </p></li><li type="a"><p>Denomination: <br><? echo $_SESSION['SPdenomination']; ?></p></li>
            </ol></td></tr>
            
            <tr>
            <td><b>Number of Children:</b>
            <ul style="margin:0; list-style:none;">
            <li><i>From Present:</i> <? echo $_SESSION['SPnumofchildCM']; ?></li>
            <li><i>From Previous:</i> <? echo $_SESSION['SPnumofchildPM']; ?></li>
            <li><i><b>Total:</b></i><b> <? echo $_SESSION['SPnumofchildCM'] + $_SESSION['SPnumofchildPM']; ?></b></li>
            </ul>
            </td>
            </tr>
            </table>
            </div>
		<?		}elseif($_SESSION['maritalstatus'] == "divorced"){
			echo $_SESSION['divorced'];
			if($_SESSION['MStatusanychild'] == "nochildren"){
				$_SESSION['divorcednochild'];
				}else{
					$withchild2 = $_SESSION['MStatusnumofchild'];
					if($_SESSION['MStatusnumofchild'] == ""){
					
					}elseif($_SESSION['MStatusnumofchild'] == "1"){
						echo "&nbsp;with 1 child.";
						}else{
							echo "&nbsp;with $withchild2 children.";
							}
					}
			}else{
				echo $_SESSION['widow'];
			if($_SESSION['MStatusanychild'] == "nochildren"){
				$_SESSION['widownochild'];
				}else{
					$withchild3 = $_SESSION['MStatusnumofchild'];
					if($_SESSION['MStatusnumofchild'] == ""){
					
					}elseif($_SESSION['MStatusnumofchild'] == "1"){
						echo "&nbsp;with 1 child.";
						}else{
							echo "&nbsp;with $withchild3 children.";
							}
					}
					
				}
		?>
        </td>
        </tr>
        <tr>
        <td>Hse/No:</td>
        <td><?php echo $hsn; ?></td>
        </tr>
        <tr>
        <td>Street:</td>
        <td><?php echo $street; ?></td>
        </tr>
        <tr>
        <td>Area:</td>
        <td><?php echo $area; ?></td>
        </tr>
        <tr>
        <td>Contact No.:</td>
        <td><?php echo $cntctadd; ?></td>
        </tr>
        <tr>
        <td>Telephone No.:</td>
        <td><?php echo $telnum; ?></td>
        </tr>
        <tr>
        <td colspan="2" align="center"><form><input type="submit" name="memberregfin" class="button" value="FINISH" disabled="disabled"></form>
        <?php $memaddsucc = "successfull";  header("Refresh: 3; URL=http://localhost/churchofpentecost/adminenglishfuncaddmember.php?memaddsucc=".$memaddsucc); ?>
        </td>
        </tr>
        </table>
        </div>
</div>
	
<?	}













function adminengfuncmembersuccessful(){
			
	$sql = mysql_query(" SELECT * FROM extrastoreroom WHERE id = '1' ");
while($fetch = mysql_fetch_array($sql)){
		$hsn = $fetch['housenumber'];
		$street = $fetch['street'];
		$area = $fetch['area'];
		$cntctadd = $fetch['contactaddress'];
		$telnum = $fetch['telephonenumber'];
		$addmemberid = $fetch['addmemberid'];
	}
	
	?>
<div id="contentbox">
<div style="background:#FFF; padding:.5em; margin:0px; text-align:center; height:auto;"><h2>ACHIMOTA MEMBERS PERSONAL RECORD FORM.</h2></div>
        Below are member information that were provided.
        <div style="height:100px; width:100px; background:#FFF; padding:1em; margin: 1em auto;"><div style="border: solid #39F .1em; width:100px; height:100px;"><?php echo @$_SESSION['memberphoto']; ?></div></div>
        <div style="background:#FFF; margin:1em auto; border: solid #39F .1em; width:500px; height:auto;">
        <div style=" margin: 0 auto; background: rgba(0, 0, 0, 0.1)">
        <table align="center"><tr><th>
		This person has</th><td><h4 style="color:#0C3; font-style: italic; padding:0; margin:0;">Successfully</h4></td><th>registered as a member.<img src="images/images/correct_07.png" width="17" height="18" alt="successful" /></th></tr></table></div>
        <table border="0" align="center">
        <tr>
        <th align="center" colspan="2">Here's your ID:&nbsp;<? echo $addmemberid; ?></th>
        </tr>
        <tr>
        <td>Firstname:</td>
        <td><?php echo $fn = $_SESSION['sess4form1'][0] ?></td>
        </tr>
        <tr>
        <td>Lastname:</td>
        <td><?php echo $ln = $_SESSION['sess4form1'][1] ?></td>
        </tr>
        <tr>
        <td>Middlename:</td>
        <td><?php echo $mn = $_SESSION['sess4form1'][2] ?></td>
        </tr>
        <tr>
        <td>Sex:</td>
        <td><?php echo $gender = $_SESSION['sess4form1'][3] ?></td>
        </tr>
        <tr>
        <td>Congregation:</td>
        <td>
		<?php 
		if($_SESSION['congregation']=="0"){
			$chrchname = $_SESSION['chrchname'];
			$chrchdist = $_SESSION['chrchdist'];
			echo "$chrchname <br> $chrchdist";
			}else{
			$specchrchname =$_SESSION['specchrchname'];
			$specchrchdist = $_SESSION['specchrchdist'];
			echo "$specchrchname <br> $specchrchdist";
				}
		?></td>
        </tr>
        <tr>
        <td>Date of Birth:</td>
        <td><?php echo $_SESSION['sess4form1'][4] ?></td>
        </tr>
        <tr>
        <td>Place of Birth:</td>
        <td><?php echo $_SESSION['sess4form1'][5] ?></td>
        </tr>
        <tr>
        <td>Home Town:</td>
        <td><?php echo $_SESSION['sess4form1'][6] ?></td>
        </tr>
        <tr>
        <td>Nationality:</td>
        <td><?php 
		if($_SESSION['nationality1']=="others"){
			echo $_SESSION['specnat'];
			}else{
				echo $_SESSION['ghana'];
				}
		?></td>
        </tr>
        <tr>
        <td>Father's Name:<br />        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;From:</td>
        <td><?php echo $_SESSION['sess4form1'][7] ?><br /><?php echo $_SESSION['sess4form1'][8] ?></td>
        </tr>
        <tr>
        <td>Mother's Name:<br />        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;From:</td>
        <td><?php echo $_SESSION['sess4form1'][9] ?><br /><?php echo $_SESSION['sess4form1'][10] ?></td>
        </tr>
        <tr>
        <td>Languages Spoken:</td>
        <td>
		<?
		if($_SESSION['langspok']=="2"){ ?>
        <table><tr><td>
	<?	$lang2_1 = $_SESSION['2_2-1lang'];
		$lang2writt_1 = $_SESSION['2_written2-1'];
		echo "$lang2_1"; ?>
        </td><td>
	<?	if($lang2writt_1==""){  }else{ echo "&nbsp;$lang2writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang2_2 = $_SESSION['2_2-2lang'];
		$lang2writt_2 = $_SESSION['2_written2-2'];
		echo "<br>$lang2_2"; ?>
        </td><td>
	<?	if($lang2writt_2==""){  }else{ echo "&nbsp;$lang2writt_2"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['langspok']=="3"){ ?>
        <table><tr><td>
	<?	$lang3_1 = $_SESSION['3_3-1lang'];
		$lang3writt_1 = $_SESSION['3_written3-1'];
		echo "<br>$lang3_1"; ?>
        </td><td>
	<?	if($lang3writt_1==""){  }else{ echo "&nbsp;$lang3writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_2 = $_SESSION['3_3-2lang'];
		$lang3writt_2 = $_SESSION['3_written3-2'];
		echo "<br>$lang3_2"; ?>
        </td><td>
	<?	if($lang3writt_2==""){  }else{ echo "&nbsp;$lang3writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_3 = $_SESSION['3_3-3lang'];
		$lang3writt_3 = $_SESSION['3_written3-3'];
		echo "<br>$lang3_3"; ?>
        </td><td>
	<?	if($lang3writt_3==""){  }else{ echo "&nbsp;$lang3writt_3"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['langspok']=="4"){ ?>
        <table><tr><td>
	<?	$lang4_1 = $_SESSION['4_4-1lang'];
		$lang4writt_1 = $_SESSION['4_written4-1'];
		echo "<br>$lang4_1"; ?>
        </td><td>
	<?	if($lang4writt_1==""){  }else{ echo "&nbsp;$lang4writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_2 = $_SESSION['4_4-2lang'];
		$lang4writt_2 = $_SESSION['4_written4-2'];
		echo "<br>$lang4_2"; ?>
        </td><td>
	<?	if($lang4writt_2==""){  }else{ echo "&nbsp;$lang4writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_3 = $_SESSION['4_4-3lang'];
		$lang4writt_3 = $_SESSION['4_written4-3'];
		echo "<br>$lang4_3"; ?>
        </td><td>
	<?	if($lang4writt_3==""){  }else{ echo "&nbsp;$lang4writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_4 = $_SESSION['4_4-4lang'];
		$lang4writt_4 = $_SESSION['4_written4-4'];
		echo "<br>$lang4_4"; ?>
        </td><td>
	<?	if($lang4writt_4==""){  }else{ echo "&nbsp;$lang4writt_4"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['langspok']=="5"){ ?>
		<table><tr><td>
	<?	$lang5_1 = $_SESSION['5_5-1lang'];
		$lang5writt_1 = $_SESSION['5_written5-1'];
		echo "<br>$lang5_1"; ?>
        </td><td>
	<?	if($lang5writt_1==""){  }else{ echo "&nbsp;$lang5writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_2 = $_SESSION['5_5-2lang'];
		$lang5writt_2 = $_SESSION['5_written5-2'];
		echo "<br>$lang5_2"; ?>
        </td><td>
	<?	if($lang5writt_2==""){  }else{ echo "&nbsp;$lang5writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_3 = $_SESSION['5_5-3lang'];
		$lang5writt_3 = $_SESSION['5_written5-3'];
		echo "<br>$lang5_3"; ?>
        </td><td>
	<?	if($lang5writt_3==""){  }else{ echo "&nbsp;$lang5writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_4 = $_SESSION['5_5-4lang'];
		$lang5writt_4 = $_SESSION['5_written5-4'];
		echo "<br>$lang5_4"; ?>
        </td><td>
	<?	if($lang5writt_4==""){  }else{ echo "&nbsp;$lang5writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang5_5 = $_SESSION['5_5-5lang'];
		$lang5writt_5 = $_SESSION['5_written5-5'];
		echo "<br>$lang5_5"; ?>
        </td><td>
	<?	if($lang5writt_5==""){  }else{ echo "&nbsp;$lang5writt_5"; } ?>
        </td></tr></table>
	<?	  }elseif($_SESSION['langspok']=="6"){ ?>
		<table><tr><td>
	<?	$lang6_1 = $_SESSION['6_6-1lang'];
		$lang6writt_1 = $_SESSION['6_written6-1'];
		echo "<br>$lang6_1"; ?>
        </td><td>
	<?	if($lang6writt_1==""){  }else{ echo "&nbsp;$lang6writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_2 = $_SESSION['6_6-2lang'];
		$lang6writt_2 = $_SESSION['6_written6-2'];
		echo "<br>$lang6_2"; ?>
        </td><td>
	<?	if($lang6writt_2==""){  }else{ echo "&nbsp;$lang6writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_3 = $_SESSION['6_6-3lang'];
		$lang6writt_3 = $_SESSION['6_written6-3'];
		echo "<br>$lang6_3"; ?>
        </td><td>
	<?	if($lang6writt_3==""){  }else{ echo "&nbsp;$lang6writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_4 = $_SESSION['6_6-4lang'];
		$lang6writt_4 = $_SESSION['6_written6-4'];
		echo "<br>$lang6_4"; ?>
        </td><td>
	<?	if($lang6writt_4==""){  }else{ echo "&nbsp;$lang6writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang6_5 = $_SESSION['6_6-5lang'];
		$lang6writt_5 = $_SESSION['6_written6-5'];
		echo "<br>$lang6_5"; ?>
        </td><td>
	<?	if($lang6writt_5==""){  }else{ echo "&nbsp;$lang6writt_5"; } ?>
        </td></tr><tr><td>
	<?	$lang6_6 = $_SESSION['6_6-6lang'];
		$lang6writt_6 = $_SESSION['6_written6-6'];
		echo "<br>$lang6_6"; ?>
        </td><td>
	<?	if($lang6writt_6==""){  }else{ echo "&nbsp;$lang6writt_6"; } ?>
        </td></tr></table>
	<?	}else{$lang1 = $_SESSION['1_lang1'];
		$lang1writt = $_SESSION['1_written1'];
		echo "$lang1";
		if($lang1writt==""){  }else{ echo "&nbsp;$lang1writt"; }
        } ?>
        </td>
        </tr>
        <tr>
        <td>Educational background:</td>
        <td><?php echo $_SESSION['sess4form1'][11] ?></td>
        </tr>
        <tr>
        <td>Profession/Occupation:</td>
        <td><?php echo $_SESSION['sess4form1'][12] ?></td>
        </tr>
        <tr>
        <td>Baptized?:</td>
        <td>
		<?php 
		if($_SESSION['baptizm'] == "yes"){ 
				if($_SESSION['dateofbaptize'] == "" && $_SESSION['placeofbaptize'] == "" && $_SESSION['officiatingministofbapt'] == ""){
				echo $baptize = "Not yet";
				}else{?>
			<table>
                <tr>
                <th>Baptized</th>
                </tr>
                <tr>
                <td>
                <label for="baptizedinfo1" style="cursor:pointer;"><input type="radio" name="baptizedinfo" value="baptized" id="baptizedinfo1" onClick="baptizedInfo(this)" />View details.</label>
               <label for="baptizedinfo2" style="cursor:pointer;"><input type="radio" name="baptizedinfo" value="hidebaptized" id="baptizedinfo2" onClick="baptizedInfo(this)" checked="checked" />Hide details.</label></td>
                </tr></table>
                <div id="viewbaptinfo" style="display:none;">
                <table>
                <tr>
                <td>Date:</td><td><? echo $_SESSION['dateofbaptize']; ?></td>
                </tr>
                <tr>
                <td>Place:</td><td><? echo $_SESSION['placeofbaptize']; ?></td>
                </tr>
                <tr>
                <td>Officiating minister:</td><td><? echo $_SESSION['officiatingministofbapt']; ?></td>
                </tr>
                <tr>
                <td colspan="2" align="center"><? echo $_SESSION['comune/noncomune']; ?></td>
                </tr>
                </table>
                </div>
		<? }

		}else{
				echo $_SESSION['notyetbaptized'];
				}
		?></td>
        </tr>
        <tr>
        <td>Natural Ability:</td>
        <td><?php echo $_SESSION['sess4form2']['0']; ?></td>
        </tr>
        <tr>
        <td>Spiritual Gifting:</td>
        <td><?php echo $_SESSION['sess4form2']['1']; ?></td>
        </tr>
        <tr>
        <td>Marital Status:</td>
        <td><?php
        if($_SESSION['maritalstatus'] == "single"){
			echo $_SESSION['single'];
			if($_SESSION['MStatusanychild'] == "nochildren"){
				$_SESSION['singlenochild'];
				}else{
					$withchild1 = $_SESSION['MStatusnumofchild'];
					if($_SESSION['MStatusnumofchild'] == ""){
					
					}elseif($_SESSION['MStatusnumofchild'] == "1"){
						echo "&nbsp;with 1 child.";
						}else{
							echo "&nbsp;with $withchild1 children.";
							}
					}
			
			}elseif($_SESSION['maritalstatus'] == "married"){ ?>
	  		<table border="0">
            <tr><th align="center">Married</th></tr>
            <tr>
            <td><label for="marriedinfo1" style="cursor:pointer;"><input type="radio" name="marriedinfo" value="married" id="marriedinfo1" onClick="marriedInfo(this)" />View details.</label>
               <label for="marriedinfo2" style="cursor:pointer;"><input type="radio" name="marriedinfo" value="hidemarried" id="marriedinfo2" onClick="marriedInfo(this)" checked="checked" />Hide details.</label></td>
            </tr>
            </table>
            
            <div id="viewmarriedinfo" style="display:none;">
            <table>
            <tr><td><ul style="list-style: none;"><li>Date: <? echo $_SESSION['marrieddom']; ?></li><li>Place: <? echo $_SESSION['marriedpom']; ?></li><li>Type: <? echo $_SESSION['marriedtypeof']; ?></li></ul></td></tr>
            
            <tr><td><b>Details of Spouse:</b>
            <ol style="margin:0;"><li type="a"><p>Name: <br><? echo $_SESSION['marriednameofpartner']; echo "&nbsp;"; echo $_SESSION['SPLname']; ?></p></li>
            <li type="a"><p>Date of Birth: <br><? echo $_SESSION['marriedSPdob']; ?></p></li><li type="a"><p>Place of Birth: <br><? echo $_SESSION['marriedSPpob']; ?></p></li><li type="a"><p>Home Town: <br><? echo $_SESSION['marriedSPhomeT']; ?></p></li><li type="a"><p>
            
            Nationality: <br><? if($_SESSION['SPnationality'] == "others"){ echo $_SESSION['SPcountry']; }else{ echo $_SESSION['SPnation']; } ?>
            
            </p></li><li type="a"><p>Educationalal Background: <br><? echo $_SESSION['marriedSPedubg']; ?></p></li><li type="a"><p>Profession: <br><? echo $_SESSION['marriedSPprof']; ?></p></li><li type="a"><p>
            
            
            
            Language(s) Spoken: <br />
			<? if($_SESSION['SPlangspoken']=="2"){ ?>
        <table><tr><td>
	<?	$lang2_1 = $_SESSION['SP2_2-1lang'];
		$lang2writt_1 = $_SESSION['SP2_written2-1'];
		echo "$lang2_1"; ?>
        </td><td>
	<?	if($lang2writt_1==""){  }else{ echo "&nbsp;$lang2writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang2_2 = $_SESSION['SP2_2-2lang'];
		$lang2writt_2 = $_SESSION['SP2_written2-2'];
		echo "<br>$lang2_2"; ?>
        </td><td>
	<?	if($lang2writt_2==""){  }else{ echo "&nbsp;$lang2writt_2"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['SPlangspoken']=="3"){ ?>
        <table><tr><td>
	<?	$lang3_1 = $_SESSION['SP3_3-1lang'];
		$lang3writt_1 = $_SESSION['SP3_written3-1'];
		echo "<br>$lang3_1"; ?>
        </td><td>
	<?	if($lang3writt_1==""){  }else{ echo "&nbsp;$lang3writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_2 = $_SESSION['SP3_3-2lang'];
		$lang3writt_2 = $_SESSION['SP3_written3-2'];
		echo "<br>$lang3_2"; ?>
        </td><td>
	<?	if($lang3writt_2==""){  }else{ echo "&nbsp;$lang3writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang3_3 = $_SESSION['SP3_3-3lang'];
		$lang3writt_3 = $_SESSION['SP3_written3-3'];
		echo "<br>$lang3_3"; ?>
        </td><td>
	<?	if($lang3writt_3==""){  }else{ echo "&nbsp;$lang3writt_3"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['SPlangspoken']=="4"){ ?>
        <table><tr><td>
	<?	$lang4_1 = $_SESSION['SP4_4-1lang'];
		$lang4writt_1 = $_SESSION['SP4_written4-1'];
		echo "<br>$lang4_1"; ?>
        </td><td>
	<?	if($lang4writt_1==""){  }else{ echo "&nbsp;$lang4writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_2 = $_SESSION['SP4_4-2lang'];
		$lang4writt_2 = $_SESSION['SP4_written4-2'];
		echo "<br>$lang4_2"; ?>
        </td><td>
	<?	if($lang4writt_2==""){  }else{ echo "&nbsp;$lang4writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_3 = $_SESSION['SP4_4-3lang'];
		$lang4writt_3 = $_SESSION['SP4_written4-3'];
		echo "<br>$lang4_3"; ?>
        </td><td>
	<?	if($lang4writt_3==""){  }else{ echo "&nbsp;$lang4writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang4_4 = $_SESSION['SP4_4-4lang'];
		$lang4writt_4 = $_SESSION['SP4_written4-4'];
		echo "<br>$lang4_4"; ?>
        </td><td>
	<?	if($lang4writt_4==""){  }else{ echo "&nbsp;$lang4writt_4"; } ?>
        </td></tr></table>
	<?	}elseif($_SESSION['SPlangspoken']=="5"){ ?>
		<table><tr><td>
	<?	$lang5_1 = $_SESSION['SP5_5-1lang'];
		$lang5writt_1 = $_SESSION['SP5_written5-1'];
		echo "<br>$lang5_1"; ?>
        </td><td>
	<?	if($lang5writt_1==""){  }else{ echo "&nbsp;$lang5writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_2 = $_SESSION['SP5_5-2lang'];
		$lang5writt_2 = $_SESSION['SP5_written5-2'];
		echo "<br>$lang5_2"; ?>
        </td><td>
	<?	if($lang5writt_2==""){  }else{ echo "&nbsp;$lang5writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_3 = $_SESSION['SP5_5-3lang'];
		$lang5writt_3 = $_SESSION['SP5_written5-3'];
		echo "<br>$lang5_3"; ?>
        </td><td>
	<?	if($lang5writt_3==""){  }else{ echo "&nbsp;$lang5writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang5_4 = $_SESSION['SP5_5-4lang'];
		$lang5writt_4 = $_SESSION['SP5_written5-4'];
		echo "<br>$lang5_4"; ?>
        </td><td>
	<?	if($lang5writt_4==""){  }else{ echo "&nbsp;$lang5writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang5_5 = $_SESSION['SP5_5-5lang'];
		$lang5writt_5 = $_SESSION['SP5_written5-5'];
		echo "<br>$lang5_5"; ?>
        </td><td>
	<?	if($lang5writt_5==""){  }else{ echo "&nbsp;$lang5writt_5"; } ?>
        </td></tr></table>
	<?	  }elseif($_SESSION['SPlangspoken']=="6"){ ?>
		<table><tr><td>
	<?	$lang6_1 = $_SESSION['SP6_6-1lang'];
		$lang6writt_1 = $_SESSION['SP6_written6-1'];
		echo "<br>$lang6_1"; ?>
        </td><td>
	<?	if($lang6writt_1==""){  }else{ echo "&nbsp;$lang6writt_1"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_2 = $_SESSION['SP6_6-2lang'];
		$lang6writt_2 = $_SESSION['SP6_written6-2'];
		echo "<br>$lang6_2"; ?>
        </td><td>
	<?	if($lang6writt_2==""){  }else{ echo "&nbsp;$lang6writt_2"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_3 = $_SESSION['SP6_6-3lang'];
		$lang6writt_3 = $_SESSION['SP6_written6-3'];
		echo "<br>$lang6_3"; ?>
        </td><td>
	<?	if($lang6writt_3==""){  }else{ echo "&nbsp;$lang6writt_3"; } ?>
        </td></tr>
		
        <tr><td>
	<?	$lang6_4 = $_SESSION['SP6_6-4lang'];
		$lang6writt_4 = $_SESSION['SP6_written6-4'];
		echo "<br>$lang6_4"; ?>
        </td><td>
	<?	if($lang6writt_4==""){  }else{ echo "&nbsp;$lang6writt_4"; } ?>
        </td></tr>
        <tr><td>
	<?	$lang6_5 = $_SESSION['SP6_6-5lang'];
		$lang6writt_5 = $_SESSION['SP6_written6-5'];
		echo "<br>$lang6_5"; ?>
        </td><td>
	<?	if($lang6writt_5==""){  }else{ echo "&nbsp;$lang6writt_5"; } ?>
        </td></tr><tr><td>
	<?	$lang6_6 = $_SESSION['SP6_6-6lang'];
		$lang6writt_6 = $_SESSION['SP6_written6-6'];
		echo "<br>$lang6_6"; ?>
        </td><td>
	<?	if($lang6writt_6==""){  }else{ echo "&nbsp;$lang6writt_6"; } ?>
        </td></tr></table>
	<?	}else{$lang1 = $_SESSION['SP1_lang1'];
		$lang1writt = $_SESSION['SP1_written1'];
		echo "$lang1";
		if($lang1writt==""){  }else{ echo "&nbsp;$lang1writt"; }
        } ?>
            
            
            
            </p></li><li type="a"><p>Denomination: <br><? echo $_SESSION['SPdenomination']; ?></p></li>
            </ol></td></tr>
            
            <tr>
            <td><b>Number of Children:</b>
            <ul style="margin:0; list-style:none;">
            <li><i>From Present:</i> <? echo $_SESSION['SPnumofchildCM']; ?></li>
            <li><i>From Previous:</i> <? echo $_SESSION['SPnumofchildPM']; ?></li>
            <li><i><b>Total:</b></i><b> <? echo $_SESSION['SPnumofchildCM'] + $_SESSION['SPnumofchildPM']; ?></b></li>
            </ul>
            </td>
            </tr>
            </table>
            </div>
		<?		}elseif($_SESSION['maritalstatus'] == "divorced"){
			echo $_SESSION['divorced'];
			if($_SESSION['MStatusanychild'] == "nochildren"){
				$_SESSION['divorcednochild'];
				}else{
					$withchild2 = $_SESSION['MStatusnumofchild'];
					if($_SESSION['MStatusnumofchild'] == ""){
					
					}elseif($_SESSION['MStatusnumofchild'] == "1"){
						echo "&nbsp;with 1 child.";
						}else{
							echo "&nbsp;with $withchild2 children.";
							}
					}
			}else{
				echo $_SESSION['widow'];
			if($_SESSION['MStatusanychild'] == "nochildren"){
				$_SESSION['widownochild'];
				}else{
					$withchild3 = $_SESSION['MStatusnumofchild'];
					if($_SESSION['MStatusnumofchild'] == ""){
					
					}elseif($_SESSION['MStatusnumofchild'] == "1"){
						echo "&nbsp;with 1 child.";
						}else{
							echo "&nbsp;with $withchild3 children.";
							}
					}
					
				}
		?>
        </td>
        </tr>
        <tr>
        <td>Hse/No:</td>
        <td><?php echo $hsn; ?></td>
        </tr>
        <tr>
        <td>Street:</td>
        <td><?php echo $street; ?></td>
        </tr>
        <tr>
        <td>Area:</td>
        <td><?php echo $area; ?></td>
        </tr>
        <tr>
        <td>Contact No.:</td>
        <td><?php echo $cntctadd; ?></td>
        </tr>
        <tr>
        <td>Telephone No.:</td>
        <td><?php echo $telnum; ?></td>
        </tr>
        <tr>
        <td colspan="2" align="center"><form><input type="submit" name="memberregfin" class="button" value="FINISH" disabled="disabled"></form>
        <?php
$adminsession = "formenu";
header("Refresh: 3; URL=http://localhost/churchofpentecost/adminenglishservicepage.php?adminsess=".$adminsession); ?>
        </td>
        </tr>
        </table>
        </div>
</div>
	
<?	}

















function funcmemberoptions(){



menufuncnonfocus();
memberoptions();?>
<p>&nbsp;</p>
<div style="width: 350px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
	<table align="center" width="500px">
    <tr>
    <td><a href="adminenglishfuncaddmember.php?addbtn"><img src="images/add btn's_add.png" class="member" width="80" height="80" alt="add member" title="Add member" /></a></td>
    <td>&nbsp;</td>
    <td><a href="adminenglishfuncaddmember.php?viewbtn"><img src="images/add btn's_view.png" class="member" width="80" height="80" alt="view member" title="View member" /></a></td>
    </tr>
    <tr>
    <td colspan="3">&nbsp;</td>
    </tr>
    <tr>
    <td><a href="adminenglishfuncaddmember.php?changebtn"><img src="images/add btn's_change.png" class="member" width="80" height="80" alt="change member" title="Change member" /></a></td>
    <td>&nbsp;</td>
    <td><a href="adminenglishfuncaddmember.php?removebtn"><img src="images/add btn's_delete.png" class="member" width="80" height="80" alt="remove member" title="Remove member" /></a></td>
    </tr>
    </table>
	
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td>
<td>&nbsp;</td>
<td><a href="adminenglishservicepage.php?functions">Back</a></td>
</tr>
</table>
</div>
	
<?	}

















function adminengfuncviewmember(){



menufuncfocus();
addmember();
?>
<p>&nbsp;</p>
	<div style="width: 350px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f1f4a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">Member ID:
          <input type="text" name="viewbyid" id="viewbyid" class="textinput3" value="00" maxlength="11" tabindex="10" /><input type="submit" name="viewbyidbtn" class="button3" value=" " title="Find this member." />
        </label>
      </form>
      <p>&nbsp;</p>
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td>
</tr>
</table>
	</div>
	
<?	}




function adminengfuncview_searchbyid(){



menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$viewbyid = $_POST['viewbyid'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$viewbyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		@$id = $fetch['memberid'];
		@$title1 = $fetch['title1'];
		@$title2 = $fetch['title2'];
		@$position  = $fetch['position'];
		@$fn = $fetch['firstname'];
		@$ln = $fetch['lastname'];
		@$mn = $fetch['middlename'];
		@$gender = $fetch['gender'];
		@$cong = @$fetch['congregation'];
		@$dob = $fetch['dob'];
		@$pob = $fetch['pob'];
		@$ht = $fetch['hometown'];
		@$nat = @$fetch['nationality'];
		@$fathersN = $fetch['fathername'];
		@$fathersht = $fetch['fatherhometown'];
		@$mothersN = $fetch['mothername'];
		@$mothersht = $fetch['motherhometown'];
		@$langspoken = @$fetch['langspoken'];
		@$edubg = $fetch['edubg'];
		@$profocc = $fetch['profocc'];
		@$baptized = $fetch['baptized'];
		@$dobaptized = @$fetch['dobaptized'];
		@$pobaptized = @$fetch['pobaptized'];
		@$officiatingM = @$fetch['officiatingminister'];
		@$com = @$fetch['communicant'];
		@$natability = $fetch['naturalability'];
		@$spirgift = $fetch['spiritualgifting'];
		@$marstatus = $fetch['maritalstatus'];
		@$children = $fetch['withchild'];
		@$dom = @$fetch['dom'];
		@$pom = @$fetch['pom'];
		@$tom = @$fetch['typeofmarriage'];
		@$spousefn = @$fetch['spousefn'];
		@$spousedob = @$fetch['spousedob'];
		@$spousepob = @$fetch['spousepob'];
		@$spouseht = @$fetch['spouseht'];
		@$spousenat = @$fetch['spousenat'];
		@$spouseedubg = @$fetch['spouseedubg'];
		@$spouseprofocc = @$fetch['spouseprofocc'];
		@$spouselangspok = @$fetch['spouselangspok'];
		@$spousedenomination = @$fetch['spousedenomination'];
		@$spousepreschil = @$fetch['spousepreschil'];
		@$spouseprevchil = $fetch['spouseprevchil'];
		@$housenum = @$fetch['housenum'];
		@$street = $fetch['street'];
		@$area = $fetch['area'];
		@$contactadd = $fetch['contactadd'];
		@$telnum = $fetch['telnum'];
		@$memberpic = $fetch['memberpic'];
			}
	?>
	<div style="width: 550px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f1f4a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> View by <b>Member ID</b>:
          <input type="text" name="viewbyid" id="viewbyid" class="textinput3" value="<? echo $viewbyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="viewbyidbtn" class="button3" value=" " />
        </label>
      </form>
<div id="viewmemprintarea">
      <table width="550px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="2" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="2" align="center"><div style="border: solid #39F .1em; width:100px; height:100px; margin-bottom:.5em;"><?php echo "$memberpic"; ?></div></td>
      </tr>
      <tr>
      <td colspan="2">
	  <label style="cursor:pointer;">
           <input type="radio" name="memberview" value="basicview" id="memberview_0" onClick="getViewtype(this)"
checked>
           Basic View</label>
         <label style="cursor:pointer;">
           <input type="radio" name="memberview" value="otherview" id="memberview_1" onClick="getViewtype(this)">
           Other View</label>
         <label style="cursor:pointer;">
           <input type="radio" name="memberview" value="advancedview" id="memberview_2" onClick="getViewtype(this)">
           Advanced View</label>
         <label style="cursor:pointer;">
           <input type="radio" name="memberview" value="generalview" id="memberview_3" onClick="getViewtype(this)">
           General View</label>
			   </td>
      </tr>
      <tr>
      <th align="center" colspan="2">
	  <p>&nbsp;</p><? echo "$title1 $title2 $fn $ln $mn"; ?></th>
      </tr>
      <tr>
      <td align="center" colspan="2"><? echo $position; ?></td></tr>
	  <tr><td colspan="2">
	  
	  <div id="basicview" style="display:block;">
	  <table align="center">
	  <tr><td style="font-style:italic;" align="right"><p>&nbsp;</p>Gender:</td><td><p>&nbsp;</p><? echo $gender; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Congregation:</td><td><? echo $cong; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Date &<br />Place of birth:</td><td><? echo "$dob $pob"; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Home town &<br />Nationality:</td><td><? echo "$ht $nat"; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Father's name &<br />Home town:</td><td><? echo "$fathersN-$fathersht"; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Mother's name &<br />Home town:</td><td><? echo "$mothersN-$mothersht"; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Languages spoken:</td><td><? echo $langspoken; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Educational background:</td><td><? echo $edubg; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Profession/Occupation:</td><td><? echo $profocc; ?></td></tr>
	  </table>
	  </div>
	  
	  <div id="otherview" style="display:none;">
	  <table align="center">
	  <tr><td align="center" colspan="2"><p>&nbsp;</p>
	  Baptized?:
      <?
      if($baptized == "Yes" ){ ?>
		<table>
                <tr>
                <th align="center" colspan="2"><? echo $baptized; ?></th>
                </tr>
                <tr>
                <td style="font-style:italic;" align="right">Date:</td><td><? echo $dobaptized; ?></td>
                </tr>
                <tr>
                <td style="font-style:italic;" align="right">Place:</td><td><? echo $pobaptized; ?></td>
                </tr>
                <tr>
                <td style="font-style:italic;" align="right">Officiating minister:</td><td><? echo $officiatingM; ?></td>
                </tr>
                <tr>
                <td colspan="2" align="center"><? echo $com; ?></td>
                </tr>
                </table>
  
	<?	  }else{
		echo @$baptized;
		}
	  ?>
	  </td></tr>
	  
	  <tr><td style="font-style:italic;" align="right"><p>&nbsp;</p>Natural ability:</td><td><p>&nbsp;</p><? echo $natability; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Spiritual gifting:</td><td><? echo $spirgift; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">House number:</td><td><? echo $housenum; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Street:</td><td><? echo $street; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Area:</td><td><? echo $area; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Contact address:</td><td><? echo $contactadd; ?></td></tr>
	  
	  <tr><td style="font-style:italic;" align="right">Telephone number:</td><td><? echo $telnum; ?></td></tr>
	  </table>
	  </div>
	  
	  <div id="advancedview" style="display:none;">
	  <table align="center">
	  <tr><td>
	  Marital status:
	  <?
	  if($marstatus == "Married"){ ?>
		  <table border="0" width="500px">
            <tr><th align="center" colspan="6">MARRIED</th></tr>
			
			<tr>
			<td style="font-style:italic;" align="right">Date:</td><td><? echo $dom; ?></td>
			<td style="font-style:italic;" align="right">Place:</td><td><? echo $pom; ?></td>
			<td style="font-style:italic;" align="right">Type:</td><td><? echo $tom; ?></td></tr>
            
			<tr><td colspan="6">
			<table border="0" align="center">
			<tr><td colspan="2">
			<p>&nbsp;</p><b>Details of Spouse:</b>
			</td></tr>
			<tr><td style="font-style:italic;" align="right">
            Name:</td><td><? echo $spousefn; ?></td></tr>
			<tr><td style="font-style:italic;" align="right">
			Date of Birth:</td><td><? echo $spousedob; ?></td></tr>
			<tr><td style="font-style:italic;" align="right">
			Place of Birth:</td><td><? echo $spousepob; ?></td></tr>
			<tr><td style="font-style:italic;" align="right">
			Home Town:</td><td><? echo $spouseht; ?></td></tr>
			<tr><td style="font-style:italic;" align="right">
            Nationality:</td><td><? echo $spousenat; ?></td></tr>
			<tr><td style="font-style:italic;" align="right">
            Educational Background:</td><td><? echo $spouseedubg; ?></td></tr>
			<tr><td style="font-style:italic;" align="right">
			Profession:</td><td><? echo $spouseprofocc; ?></td></tr>
			<tr><td style="font-style:italic;" align="right">
            
            
            
            Language(s) Spoken:</td><td>
			<? echo $spouselangspok; ?></td>
            
            
            
            </tr>
			<tr><td style="font-style:italic;" align="right">
			Denomination:</td><td><? echo $spousedenomination; ?>
            </td></tr></table>
			
            </td></tr>
            
            <tr>
            <td colspan="6"><p>&nbsp;</p><b>Number of Children:</b>
            <ul style="margin:0; list-style:none;">
            <li><i>From Present:</i> <? echo $spousepreschil; ?></li>
            <li><i>From Previous:</i> <? echo $spouseprevchil; ?></li>
            <li><i><b>Total:</b></i><b> <? echo $spousepreschil + $spouseprevchil; ?></b></li>
            </ul>
            </td>
            </tr>
            </table>

		<?  }else{
		echo $marstatus; 
		if($children == ""){
		
		}else{ ?>
		<table border="0">
	  <tr><td style="font-style:italic;" align="right">Children:</td><td><? echo $children; ?></td></tr></table>
	<?	}

		}
	  ?>
	  </td></tr>
	  </table>
	  
	  </div>
	  
	  <div id="generalview" style="display:none;">
	  </div>
	  
      </td>
      </tr>
      </table>
</div>

<table>
<tr>
<td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="javascript:printDiv('viewmemprintarea')">Print</a></td><td>&nbsp;</td><td><a href="adminenglishservicepage.php?adminsess=formenu">Done</a></td>
<iframe name=print_frame width=0 height=0 frameborder=0 src=about:blank></iframe>
</tr>
</table>
	</div>
<?	}else{ ?>
	<div style="width: 350px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f1f4a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">Member ID:
          <input type="text" name="viewbyid" id="viewbyid" class="textinput3" value="<? echo $viewbyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="viewbyidbtn" class="button3" value=" " />
        </label>
      </form>
      Sorry!! This ID does not exist..
      <p>&nbsp;</p>
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td>
</tr>
</table>
</div>
<?
}

}












function adminengfuncremovemember(){



menufuncfocus();
addmember();
?>
<p>&nbsp;</p>
	<div style="width: 350px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">Member ID:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="00" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " title="Remove this ID." />
        </label>
      </form>
      <p>&nbsp;</p>
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td>
</tr>
</table>
	</div>
	
<?	}




function adminengfuncremove_searchbyid_nosess(){



menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = @$_POST['removebyid'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = ".$removebyid);
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
		$gender = $fetch['gender'];
		$cong = @$fetch['congregation'];
		$dob = $fetch['dob'];
		$pob = $fetch['pob'];
		$ht = $fetch['hometown'];
		$nat = @$fetch['nationality'];
		$fathersN = $fetch['fathername'];
		$fathersht = $fetch['fatherhometown'];
		$mothersN = $fetch['mothername'];
		$mothersht = $fetch['motherhometown'];
		$langspoken = @$fetch['langspoken'];
		$edubg = $fetch['edubg'];
		$profocc = $fetch['profocc'];
		$baptized = $fetch['baptized'];
		$dobaptized = @$fetch['dobaptized'];
		$pobaptized = @$fetch['pobaptized'];
		$officiatingM = @$fetch['officiatingminister'];
		$com = @$fetch['communicant'];
		$natability = $fetch['naturalability'];
		$spirgift = $fetch['spiritualgifting'];
		$single = @$fetch['single'];
		$divorced = @$fetch['divorced'];
		$widow = @$fetch['widower'];
		$married = @$fetch['married'];
		$dom = @$fetch['dom'];
		$pom = @$fetch['pom'];
		$tom = @$fetch['typeofmarriage'];
		$spousefn = @$fetch['spousefn'];
		$spousedob = @$fetch['spousedob'];
		$spousepob = @$fetch['spousepob'];
		$spouseht = @$fetch['spouseht'];
		$spousenat = @$fetch['spousenat'];
		$spouseedubg = @$fetch['spouseedubg'];
		$spouseprofocc = @$fetch['spouseprofocc'];
		$spouselangspok = @$fetch['spouselangspok'];
		$spousedenomination = @$fetch['spousedenomination'];
		$spousepreschil = @$fetch['spousepreschil'];
		$spouseprevchil = $fetch['spouseprevchil'];
		$housenum = @$fetch['housenum'];
		$street = $fetch['street'];
		$area = $fetch['area'];
		$contactadd = $fetch['contactadd'];
		$telnum = $fetch['telnum'];
		$memberpic = $fetch['memberpic'];
			}
	?>

	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebyname=<? echo $_SESSION['removename']=$id; ?>">Name</a></td>
      <td class="memberremove"><a href="">Languages spoken</a></td>
      <td class="memberremove"><a href="">Area</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebygen=<? echo $_SESSION['removename']=$id; ?>">Gender</a></td>
      <td class="memberremove"><a href="">Educational background</a></td>
      <td class="memberremove"><a href="">Contact address</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebycong=<? echo $_SESSION['removename']=$id; ?>">Congregation</a></td>
      <td class="memberremove"><a href="">Profession/Occupation</a></td>
      <td class="memberremove"><a href="">Telephone number</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebydob=<? echo $_SESSION['removename']=$id; ?>">Date of birth</a></td>
      <td class="memberremove"><a href="">Baptizm</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebypob=<? echo $_SESSION['removename']=$id; ?>">Place of birth</a></td>
      <td class="memberremove"><a href="">Natural ability</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebyht=<? echo $_SESSION['removename']=$id; ?>">Home town</a></td>
      <td class="memberremove"><a href="">Spiritual gifting</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebynat=<? echo $_SESSION['removename']=$id; ?>">Nationality</a></td>
      <td class="memberremove"><a href="">Marital status</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="">Father's name & home town</a></td><td class="memberremove"><a href="">House number</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="">Mother's name & home town</a></td><td class="memberremove"><a href="">Street</a></td>
      </tr>
<tr>
<td align="right" colspan="3">Or <a href="adminenglishservicepage.php?adminsess=formenu" class="memberrecremoved" onclick="()">remove</a> this member.</td>
</tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td>
</tr>
</table>
	</div>
<?	}else{ ?>
	<div style="width: 350px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">Member ID:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      Sorry!! This ID does not exist..
      <p>&nbsp;</p>
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td>
</tr>
</table>
	</div>
<?
}

}



function adminengfuncremove_searchbyid(){



menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = @$_POST['removebyid'];
$removebyidsess = @$_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = ".$removebyid.$removebyidsess);
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
		$gender = $fetch['gender'];
		$cong = @$fetch['congregation'];
		$dob = $fetch['dob'];
		$pob = $fetch['pob'];
		$ht = $fetch['hometown'];
		$nat = @$fetch['nationality'];
		$fathersN = $fetch['fathername'];
		$fathersht = $fetch['fatherhometown'];
		$mothersN = $fetch['mothername'];
		$mothersht = $fetch['motherhometown'];
		$langspoken = @$fetch['langspoken'];
		$edubg = $fetch['edubg'];
		$profocc = $fetch['profocc'];
		$baptized = $fetch['baptized'];
		$dobaptized = @$fetch['dobaptized'];
		$pobaptized = @$fetch['pobaptized'];
		$officiatingM = @$fetch['officiatingminister'];
		$com = @$fetch['communicant'];
		$natability = $fetch['naturalability'];
		$spirgift = $fetch['spiritualgifting'];
		$single = @$fetch['single'];
		$divorced = @$fetch['divorced'];
		$widow = @$fetch['widower'];
		$married = @$fetch['married'];
		$dom = @$fetch['dom'];
		$pom = @$fetch['pom'];
		$tom = @$fetch['typeofmarriage'];
		$spousefn = @$fetch['spousefn'];
		$spousedob = @$fetch['spousedob'];
		$spousepob = @$fetch['spousepob'];
		$spouseht = @$fetch['spouseht'];
		$spousenat = @$fetch['spousenat'];
		$spouseedubg = @$fetch['spouseedubg'];
		$spouseprofocc = @$fetch['spouseprofocc'];
		$spouselangspok = @$fetch['spouselangspok'];
		$spousedenomination = @$fetch['spousedenomination'];
		$spousepreschil = @$fetch['spousepreschil'];
		$spouseprevchil = $fetch['spouseprevchil'];
		$housenum = @$fetch['housenum'];
		$street = $fetch['street'];
		$area = $fetch['area'];
		$contactadd = $fetch['contactadd'];
		$telnum = $fetch['telnum'];
		$memberpic = $fetch['memberpic'];
			}
	?>

	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid.$removebyidsess; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebyname=<? echo $_SESSION['removename']=$id; ?>">Name</a></td>
      <td class="memberremove"><a href="">Languages spoken</a></td>
      <td class="memberremove"><a href="">Area</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebygen=<? echo $_SESSION['removename']=$id; ?>">Gender</a></td>
      <td class="memberremove"><a href="">Educational background</a></td>
      <td class="memberremove"><a href="">Contact address</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebycong=<? echo $_SESSION['removename']=$id; ?>">Congregation</a></td>
      <td class="memberremove"><a href="">Profession/Occupation</a></td>
      <td class="memberremove"><a href="">Telephone number</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebydob=<? echo $_SESSION['removename']=$id; ?>">Date of birth</a></td>
      <td class="memberremove"><a href="">Baptizm</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebypob=<? echo $_SESSION['removename']=$id; ?>">Place of birth</a></td>
      <td class="memberremove"><a href="">Natural ability</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebyht=<? echo $_SESSION['removename']=$id; ?>">Home town</a></td>
      <td class="memberremove"><a href="">Spiritual gifting</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="adminenglishfuncaddmember.php?removebynat=<? echo $_SESSION['removename']=$id; ?>">Nationality</a></td>
      <td class="memberremove"><a href="">Marital status</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="">Father's name & home town</a></td><td class="memberremove"><a href="">House number</a></td>
      </tr>
      <tr>
      <td class="memberremove"><a href="">Mother's name & home town</a></td><td class="memberremove"><a href="">Street</a></td>
      </tr>
<tr>
<td align="right" colspan="3">Or <a href="adminenglishservicepage.php?adminsess=formenu" class="memberrecremoved" onclick="()">remove</a> this member.</td>
</tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td>
</tr>
</table>
	</div>
<?	}else{ ?>
	<div style="width: 350px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">Member ID:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      Sorry!! This ID does not exist..
      <p>&nbsp;</p>
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td>
</tr>
</table>
	</div>
<?
}

}


/////////////// THIS PART IS FOR REMOVE MEMBER NAME ONLY ////////////////////
function removename(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = @$_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NAME...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebyfn" title="Remove"><? echo $fn; ?></a></td><td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebyln" title="Remove"><? echo $ln; ?></a></td><td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebymn" title="Remove"><? echo $mn; ?></a></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

////////////////// FOR FIRSTNAME ONLY ///////////////////////////
function removefnpass(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NAME...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremoved">Removed..</td><td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebyln" title="Remove">&nbsp;<? echo @$ln; ?></a></td><td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebymn" title="Remove">&nbsp;<? echo @$mn; ?></a></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Done</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}


function removefnfailed(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NAME...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>Failed to remove.</td><td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebyln" title="Remove">&nbsp;<? echo @$ln; ?></a></td><td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebymn" title="Remove">&nbsp;<? echo @$mn; ?></a></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

////////////////// FOR LASTNAME ONLY ///////////////////////////
function removelnpass(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NAME...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebyfn" title="Remove">&nbsp;<? echo @$fn; ?></a></td><td class="memberrecremoved">Removed..</td><td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebymn" title="Remove">&nbsp;<? echo @$mn; ?></a></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Done</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removelnfailed(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NAME...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebyfn" title="Remove">&nbsp;<? echo @$fn; ?></a></td><td>Failed to remove.</td><td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebymn" title="Remove">&nbsp;<? echo @$mn; ?></a></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

////////////////// FOR MIDDLENAME ONLY ///////////////////////////
function removemnpass(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NAME...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebyfn" title="Remove">&nbsp;<? echo @$fn; ?></a></td><td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebyln" title="Remove">&nbsp;<? echo @$ln; ?></a></td><td class="memberrecremoved">Removed..</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Done</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removemnfailed(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="1" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NAME...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebyfn" title="Remove"><? echo $fn; ?></a></td><td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removebyln" title="Remove"><? echo $ln; ?></a></td><td>Failed to remove.</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////




////////////////// FOR GENDER ONLY ///////////////////////////
function removegender(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$gen = $fetch['gender'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>GENDER...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removegen" title="Remove"><? echo $gen; ?></a></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removegenpass(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$gen = $fetch['gender'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>GENDER...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremoved">Removed..</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Done</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removegenfailed(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$gen = $fetch['gender'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="1" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>GENDER...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>Failed to remove.</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////





////////////////// FOR CONGREGATION ONLY ///////////////////////////
function removecongregation(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$cong = $fetch['congregation'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>CONGREGATION...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removecong" title="Remove"><? echo $cong; ?></a></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removecongpass(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$cong = $fetch['congregation'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>CONGREGATION...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremoved">Removed..</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Done</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removecongfailed(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$cong = $fetch['congregation'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="1" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>CONGREGATION...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>Failed to remove.</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////






////////////////// FOR DATE OF BIRTH ONLY ///////////////////////////
function removedateofbirth(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$dob = $fetch['dob'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>DATE OF BIRTH...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removedob" title="Remove"><? echo $dob; ?></a></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removedobpass(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$dob = $fetch['dob'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>DATE OF BIRTH...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremoved">Removed..</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Done</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removedobfailed(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$dob = $fetch['dob'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="1" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>DATE OF BIRTH...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>Failed to remove.</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////






////////////////// FOR PLACE OF BIRTH ONLY ///////////////////////////
function removeplaceofbirth(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$pob = $fetch['pob'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>PLACE OF BIRTH...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removepob" title="Remove"><? echo $pob; ?></a></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removepobpass(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$pob = $fetch['pob'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>PLACE OF BIRTH...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremoved">Removed..</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Done</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removepobfailed(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$pob = $fetch['pob'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="1" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>PLACE OF BIRTH...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>Failed to remove.</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////






////////////////// FOR HOMETOWN ONLY ///////////////////////////
function removehometown(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$ht = $fetch['hometown'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>HOMETOWN...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removeht" title="Remove"><? echo $ht; ?></a></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removehtpass(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$ht = $fetch['hometown'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>HOMETOWN...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremoved">Removed..</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Done</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removehtfailed(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$ht = $fetch['hometown'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="1" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>HOMETOWN...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>Failed to remove.</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////






////////////////// FOR NATIONALITY ONLY ///////////////////////////
function removenationality(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$nat = $fetch['nationality'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NATIONALITY...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremove"><a href="adminenglishfuncaddmember.php?removenat" title="Remove"><? echo $nat; ?></a></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removenatpass(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$nat = $fetch['nationality'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NATIONALITY...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td class="memberrecremoved">Removed..</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Done</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}

function removenatfailed(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$removebyid = $_SESSION['removename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$removebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$nat = $fetch['nationality'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Remove by <b>Member ID</b>:
          <input type="text" name="removebyid" id="removebyid" class="textinput3" value="<? echo $removebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="removebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="1" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4a0a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">remove</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NATIONALITY...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>Failed to remove.</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?removebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
















function adminengfunccrtegrp(){



menufuncnonfocus();
creategroup();
	?> 

<? if(isset($_REQUEST['engfunccrtegrpe'])){ echo "Create Group"; } ?>
<? } 















function adminengfuncstrtactvt(){


menufuncnonfocus();
startactivity();
	?>

<? if(isset($_REQUEST['engfuncstrtactvt'])){ echo "Start an Activity"; } ?>

	
<?	} 















function adminengfuncmkemembrtrnsfr(){


menufuncnonfocus();
membertransfer();
	?>

<? if(isset($_REQUEST['engfuncmkemembrtrnsfr'])){ echo "Make a Member Transfer"; } ?>
	
<?	} ?>
<script type="text/javascript">
<!--
var spryconfirm1 = new Spry.Widget.ValidationConfirm("spryconfirm1", "removebyid");
//-->
</script>
