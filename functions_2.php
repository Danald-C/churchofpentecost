<?PHP
function adminengfuncchangemember(){



menufuncfocus();
addmember();
?>
<p>&nbsp;</p>
	<div style="width: 350px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">Member ID:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="00" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " title="Change this ID's details." />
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







function adminengfuncchange_searchbyid_nosess(){



menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_POST['changebyid'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = ".$changebyid);
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
		$position = $fetch['position'];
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
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
	  
      <tr>
	  <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyname=<? echo $_SESSION['changename']=$id; ?>">Name</a></td>
      
	  <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebylang_spok=<? echo $_SESSION['changename']=$id; ?>">Languages spoken</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyarea=<? echo $_SESSION['changename']=$id; ?>">Area</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebygen=<? echo $_SESSION['changename']=$id; ?>">Gender</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyedubg=<? echo $_SESSION['changename']=$id; ?>">Educational background</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebycontadd=<? echo $_SESSION['changename']=$id; ?>">Contact address</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebycong=<? echo $_SESSION['changename']=$id; ?>">Congregation</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyprofocc=<? echo $_SESSION['changename']=$id; ?>">Profession/Occupation</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebytelnum=<? echo $_SESSION['changename']=$id; ?>">Telephone number</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebydob=<? echo $_SESSION['changename']=$id; ?>">Date of birth</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebybaptizm=<? echo $_SESSION['changename']=$id; ?>">Baptizm</a></td>
	  
	  <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyposition=<? echo $_SESSION['changename']=$id; ?>">Position</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebypob=<? echo $_SESSION['changename']=$id; ?>">Place of birth</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebynatability=<? echo $_SESSION['changename']=$id; ?>">Natural ability</a></td>
	  
	  <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebypic=<? echo $_SESSION['changename']=$id; ?>">Picture</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyht=<? echo $_SESSION['changename']=$id; ?>">Home town</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyspiritgift=<? echo $_SESSION['changename']=$id; ?>">Spiritual gifting</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebynat=<? echo $_SESSION['changename']=$id; ?>">Nationality</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebymarstatus=<? echo $_SESSION['changename']=$id; ?>">Marital status</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyfathers_n_ht=<? echo $_SESSION['changename']=$id; ?>">Father's name & home town</a></td>
	  
	  <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyhousenum=<? echo $_SESSION['changename']=$id; ?>">House number</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebymothers_n_ht=<? echo $_SESSION['changename']=$id; ?>">Mother's name & home town</a></td>
	  
	  <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebystreet=<? echo $_SESSION['changename']=$id; ?>">Street</a></td>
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
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">Member ID:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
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

function adminengfuncchange_searchbyid(){



menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_POST['changebyid'];
$changebyidsess = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = ".$changebyid.$changebyidsess);
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
		$position = $fetch['position'];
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
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid.$changebyidsess; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyname=<? echo $_SESSION['changename']=$id; ?>">Name</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebylang_spok=<? echo $_SESSION['changename']=$id; ?>">Languages spoken</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyarea=<? echo $_SESSION['changename']=$id; ?>">Area</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebygen=<? echo $_SESSION['changename']=$id; ?>">Gender</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyedubg=<? echo $_SESSION['changename']=$id; ?>">Educational background</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebycontadd=<? echo $_SESSION['changename']=$id; ?>">Contact address</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebycong=<? echo $_SESSION['changename']=$id; ?>">Congregation</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyprofocc=<? echo $_SESSION['changename']=$id; ?>">Profession/Occupation</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebytelnum=<? echo $_SESSION['changename']=$id; ?>">Telephone number</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebydob=<? echo $_SESSION['changename']=$id; ?>">Date of birth</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebybaptizm=<? echo $_SESSION['changename']=$id; ?>">Baptizm</a></td>
	  
      
	  <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyposition=<? echo $_SESSION['changename']=$id; ?>">Position</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebypob=<? echo $_SESSION['changename']=$id; ?>">Place of birth</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebynatability=<? echo $_SESSION['changename']=$id; ?>">Natural ability</a></td>
	  
	  <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebypic=<? echo $_SESSION['changename']=$id; ?>">Picture</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyht=<? echo $_SESSION['changename']=$id; ?>">Home town</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyspiritgift=<? echo $_SESSION['changename']=$id; ?>">Spiritual gifting</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebynat=<? echo $_SESSION['changename']=$id; ?>">Nationality</a></td>
	  
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebymarstatus=<? echo $_SESSION['changename']=$id; ?>">Marital status</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyfathers_n_ht=<? echo $_SESSION['changename']=$id; ?>">Father's name & home town</a></td>
	  
	  <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebyhousenum=<? echo $_SESSION['changename']=$id; ?>">House number</a></td>
      </tr>
	  
      <tr>
      <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebymothers_n_ht=<? echo $_SESSION['changename']=$id; ?>">Mother's name & home town</a></td>
	  
	  <td class="memberchange"><a href="adminenglishfuncaddmember.php?changebystreet=<? echo $_SESSION['changename']=$id; ?>">Street</a></td>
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
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">Member ID:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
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

/////////////// THIS PART IS FOR CHANGE MEMBER NAME ONLY ////////////////////
function changename(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$fn = $fetch['firstname'];
		$ln = $fetch['lastname'];
		$mn = $fetch['middlename'];
		$gender = $fetch['gender'];
		$title1 = $fetch['title1'];
		$title2 = $fetch['title2'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NAME...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
      <table border="0">
				  <tr>
				  <td colspan="2">Title 1:<br />
				  <? 
				  if($gender == "Male"){ ?>
				 <table><tr><td>
				 <? if($title1 == ""){ ?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none" selected>None</option>
				  <option value="Pastor">Pastor</option>
				  <option value="Rev.">Reverend</option>
				  <option value="Presiding Elder">Presiding Elder</option>
				  <option value="Elder">Elder</option>
				  <option value="Deacon">Deacon</option>
				  <option value="other">Other</option>
				  </select></td><td>
				  <div id="titleother" style="display:none;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="specify..." onfocus="if(this.value == 'specify...') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'specify...'; }" />
				  </div>
				  <? }elseif($title1 == "Pastor"){ ?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none">None</option>
				  <option value="Pastor" selected>Pastor</option>
				  <option value="Rev.">Reverend</option>
				  <option value="Presiding Elder">Presiding Elder</option>
				  <option value="Elder">Elder</option>
				  <option value="Deacon">Deacon</option>
				  <option value="other">Other</option>
				  </select></td><td>
				  <div id="titleother" style="display:none;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="specify..." onfocus="if(this.value == 'specify...') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'specify...'; }" />
				  </div>
				  <? }elseif($title1 == "Rev."){ ?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none">None</option>
				  <option value="Pastor">Pastor</option>
				  <option value="Rev." selected>Reverend</option>
				  <option value="Presiding Elder">Presiding Elder</option>
				  <option value="Elder">Elder</option>
				  <option value="Deacon">Deacon</option>
				  <option value="other">Other</option>
				  </select></td><td>
				  <div id="titleother" style="display:none;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="specify..." onfocus="if(this.value == 'specify...') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'specify...'; }" />
				  </div>
				  <? }elseif($title1 == "Presiding Elder"){ ?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none">None</option>
				  <option value="Pastor">Pastor</option>
				  <option value="Rev.">Reverend</option>
				  <option value="Presiding Elder" selected>Presiding Elder</option>
				  <option value="Elder">Elder</option>
				  <option value="Deacon">Deacon</option>
				  <option value="other">Other</option>
				  </select></td><td>
				  <div id="titleother" style="display:none;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="specify..." onfocus="if(this.value == 'specify...') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'specify...'; }" />
				  </div>
				  <? }elseif($title1 == "Elder"){ ?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none">None</option>
				  <option value="Pastor">Pastor</option>
				  <option value="Rev.">Reverend</option>
				  <option value="Presiding Elder">Presiding Elder</option>
				  <option value="Elder" selected>Elder</option>
				  <option value="Deacon">Deacon</option>
				  <option value="other">Other</option>
				  </select></td><td>
				  <div id="titleother" style="display:none;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="specify..." onfocus="if(this.value == 'specify...') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'specify...'; }" />
				  </div>
				  <? }elseif($title1 == "Deacon"){ ?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none">None</option>
				  <option value="Pastor">Pastor</option>
				  <option value="Rev.">Reverend</option>
				  <option value="Presiding Elder">Presiding Elder</option>
				  <option value="Elder">Elder</option>
				  <option value="Deacon" selected>Deacon</option>
				  <option value="other">Other</option>
				  </select></td><td>
				  <div id="titleother" style="display:none;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="specify..." onfocus="if(this.value == 'specify...') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'specify...'; }" />
				  </div>
				  <? }else{ ?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none">None</option>
				  <option value="Pastor">Pastor</option>
				  <option value="Rev.">Reverend</option>
				  <option value="Presiding Elder">Presiding Elder</option>
				  <option value="Elder">Elder</option>
				  <option value="Deacon">Deacon</option>
				  <option value="other" selected>Other</option>
				  </select></td><td>
				  <div id="titleother" style="display:block;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="<? echo $title1; ?>" onfocus="if(this.value == '<? echo $title1; ?>') { this.value = ''; }" onblur="if(this.value == '') { this.value = '<? echo $title1; ?>'; }" />
				  </div>
				  <? } ?></td></tr></table>
				  
				 <? }else{ ?>
				 <table><tr><td>
				 <? if($title1 == ""){ ?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none" selected>None</option>
				  <option value="Rev.">Reverend</option>
				  <option value="Deaconness">Deaconness</option>
				  <option value="other">Other</option>
				  </select></td><td>
				  <div id="titleother" style="display:none;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="specify..." onfocus="if(this.value == 'specify...') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'specify...'; }" />
				  </div>
				  <? }elseif($title1 == "Rev."){ ?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none">None</option>
				  <option value="Rev." selected>Reverend</option>
				  <option value="Deaconness">Deaconness</option>
				  <option value="other">Other</option>
				  </select></td><td>
				  <div id="titleother" style="display:none;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="specify..." onfocus="if(this.value == 'specify...') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'specify...'; }" />
				  </div>
				  <?}elseif($title1 == "Deaconness"){?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none">None</option>
				  <option value="Rev.">Reverend</option>
				  <option value="Deaconness" selected>Deaconness</option>
				  <option value="other">Other</option>
				  </select></td><td>
				  <div id="titleother" style="display:none;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="specify..." onfocus="if(this.value == 'specify...') { this.value = ''; }" onblur="if(this.value == '') { this.value = 'specify...'; }" />
				  </div>
				  <?}else{?>
				  <select name="title" id="title" class="selectinput" onchange="checkTitle(this.value)">
				  <option value="none">None</option>
				  <option value="Rev.">Reverend</option>
				  <option value="Deaconness">Deaconness</option>
				  <option value="other" selected>Other</option>
				  </select></td><td>
				  <div id="titleother" style="display:block;">
				  <input type="text" name="specifytitle" id="specifytitle" class="textinput2" value="<? echo $title1; ?>" onfocus="if(this.value == '<? echo $title1; ?>') { this.value = ''; }" onblur="if(this.value == '') { this.value = '<? echo $title1; ?>'; }" />
				  </div>
				  <?} ?></td></tr></table>
				  
				 <? } ?>
				  </td>
				  <td>Title 2:<br />
				  <input type="text" name="titleoutside" id="titleoutside" class="inputdescription" value="<? echo $title2; ?>" onfocus="if(this.value == '<? echo $title2; ?>') { this.value = ''; }" onblur="if(this.value == '') { this.value = '<? echo $title2; ?>'; }" style="width: 180px; height: 2em; border: .1em #39F solid; padding-top: 0.2em; padding-right: 0.5em; padding-bottom: 0.2em; padding-left: 0.5em; font-size: .8em; background:#FFF;" />
				  </td></tr>
				  <tr><td>
      <p>
      <label>Firstname:<br>
         <input type="text" name="firstname" class="textinput2" id="firstname" tabindex="10" value="<? echo $fn; ?>" title="Change">
       </label>
       </p>
       </td><td>
       <label>Lastname:<br>
         <input type="text" name="lastname" class="textinput2" id="lastname" tabindex="20" value="<? echo $ln; ?>" title="Change">
       </label>
       </td><td>
       <label>Middlename:<br>
         <input type="text" name="middlename" class="textinput2" id="middlename" tabindex="30" value="<? echo $mn; ?>" title="Change">
       </label>
       </td></tr>
       <tr><td align="center" colspan="3">
       <input type="submit" name="changemembername" value="Change" class="memberrecchange" />
       </td></tr></table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER GENDER ONLY ////////////////////
function changegender(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$gen = $fetch['gender'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>GENDER...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
      <?php
	  if($gen == "Male"){ ?>
      <table border="0"><tr><td>
      <label>
           <input type="radio" name="sex" value="Male" id="sex_0" checked>
           Male:</label>
         <label>
           <input type="radio" name="sex" value="Female" id="sex_1" title="Change">
           Female:</label>
           </td></tr>
           <tr><td>
       <input type="submit" name="changemembergen" value="Change" class="memberrecchange" />
       </td></tr></table>
       <? }else{ ?>
      <table border="0"><tr><td>
      <label>
           <input type="radio" name="sex" value="Male" id="sex_0" title="Change">
           Male:</label>
         <label>
           <input type="radio" name="sex" value="Female" id="sex_1" checked>
           Female:</label>
           </td></tr>
           <tr><td>
       <input type="submit" name="changemembergen" value="Change" class="memberrecchange" />
       </td></tr></table>
       <? } ?>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER CONGREGATION ONLY ////////////////////
function changecong(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$cong = $fetch['congregation'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>CONGREGATION...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
      <p>
      <label>Church:
         <input type="text" name="congregation" id="congregation" tabindex="10" value="<? echo $cong; ?>" style="width: 300px; height: 2.5em; border: .1em #39F solid; padding-top: 0.2em; padding-right: 0.5em; padding-bottom: 0.2em; padding-left: 0.5em; font-family:Arial, 'Helvetica', sans-serif; font-size: .8em; color: #333; background:#FFF;" title="Change">
       </label>
       </p>
       </td></tr>
       <tr><td align="center" colspan="3">
       <input type="submit" name="changemembercong" value="Change" class="memberrecchange" />
       </td></tr></table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}






/////////////// THIS PART IS FOR CHANGE MEMBER DATE OF BIRTH ONLY ////////////////////
function changedob(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$dob = $fetch['dob'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>DATE OF BIRTH...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
      <p>
      <label>Date:
      <input type="text" name="dateofbirth" id="dateofbirth" class="textinput2" value="<? echo $dob; ?>" disabled="disabled">
      <input type="hidden" name="dateofbirth" id="dateofbirth" value="<? echo $dob; ?>"><br />
      <p>
      New: <input type="text" name="dob" id="dob" class="tcal" value="">
      </p>
       </label>
       </p>
       </td></tr>
       <tr><td align="center" colspan="3">
       <input type="submit" name="changememberdob" value="Change" class="memberrecchange" />
       </td></tr></table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}






/////////////// THIS PART IS FOR CHANGE MEMBER PLACE OF BIRTH ONLY ////////////////////
function changepob(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$pob = $fetch['pob'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>PLACE OF BIRTH...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
      <p>
      <label>Place:
      <input type="text" name="placeofbirth" id="placeofbirth" class="textinput2" value="<? echo $pob; ?>" title="Change">
       </label>
       </p>
       </td></tr>
       <tr><td align="center" colspan="3">
       <input type="submit" name="changememberpob" value="Change" class="memberrecchange" />
       </td></tr></table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}







/////////////// THIS PART IS FOR CHANGE MEMBER HOMETOWN ONLY ////////////////////
function changeht(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$ht = $fetch['hometown'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>HOME TOWN...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
      <p>
      <label>Home town:
      <input type="text" name="hometown" id="hometown" class="textinput2" value="<? echo $ht; ?>" title="Change">
       </label>
       </p>
       </td></tr>
       <tr><td align="center" colspan="3">
       <input type="submit" name="changememberht" value="Change" class="memberrecchange" />
       </td></tr></table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}







/////////////// THIS PART IS FOR CHANGE MEMBER NATIONALITY ONLY ////////////////////
function changenat(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$nat = $fetch['nationality'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NATIONALITY...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
       
       <p>Nationality:<label>
         <select name="nationality" class="selectinput" id="nationality" onchange='CheckColors(this.value);' tabindex="60">
           <option value="<? echo $nat; ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<? echo $nat; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
           </option>
           <option value="others">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OTHER&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
           </option>
         </select>
       </label></p>
       </td></tr>
       <tr><td>
       <p>
       <div id="color" style='display:none;'>
       <label for="country">Country:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><input type="text" id="country" name="color" class="textinput2" title="Change"/>
       </div></p>
       </td></tr>
       <tr><td align="center" colspan="3">
       <input type="submit" name="changemembernat" value="Change" class="memberrecchange" />
       </td></tr></table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}







/////////////// THIS PART IS FOR CHANGE MEMBER FATHER'S NAME & HOMETOWN ONLY ////////////////////
function changefathers_n_ht(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$father_n = $fetch['fathername'];
		$father_ht = $fetch['fatherhometown'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>FATHER'S NAME & HOMETOWN...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
      <p>
      <label>Name:
      <input type="text" name="fathers_n" id="fathers_n" class="textinput2" value="<? echo $father_n; ?>" title="Change">
       </label>
       </td></tr>
       <tr><td>&nbsp;</td></tr>
       <tr><td>
      <label>Home town:
      <input type="text" name="fathers_ht" id="fathers_ht" class="textinput2" value="<? echo $father_ht; ?>" title="Change">
       </label>
       </p>
       </td></tr>
       <tr><td align="center" colspan="3">
       <input type="submit" name="changememberfather_n_ht" value="Change" class="memberrecchange" />
       </td></tr></table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}







/////////////// THIS PART IS FOR CHANGE MEMBER MOTHER'S NAME & HOMETOWN ONLY ////////////////////
function changemothers_n_ht(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$mother_n = $fetch['mothername'];
		$mother_ht = $fetch['motherhometown'];
	}
?>
	<div style="width: 600px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="600px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>MOTHER'S NAME & HOMETOWN...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
      <label>Name:
      <input type="text" name="mothers_n" id="fathers_n" class="textinput2" value="<? echo $mother_n; ?>" title="Change">
       </label>
       </td></tr>
       <tr><td>&nbsp;</td></tr>
       <tr><td>
      <label>Home town:
      <input type="text" name="mothers_ht" id="fathers_ht" class="textinput2" value="<? echo $mother_ht; ?>" title="Change">
       </label>
       </td></tr>
       <tr><td align="center" colspan="3">
       <input type="submit" name="changemembermother_n_ht" value="Change" class="memberrecchange" />
       </td></tr></table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}






/////////////// THIS PART IS FOR CHANGE MEMBER LANGUAGES SPOKEN ONLY ////////////////////
function changelanguages_spoken(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$lang_spok = $fetch['langspoken'];
	}
?>
	<div style="width: 680px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="670px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>LANGUAGES SPOKEN...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0" width="630px"><tr><td>
      <p>
      <label>
	  <? echo $lang_spok; ?>
      <input type="hidden" name="lang_spoke" id="lang_spoke" value="<? echo "$lang_spok"; ?>">
       </label>
       </p>
       
       <p>
	<p style="padding: 1em;">Language(s) Spoken:</p>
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
  </select></p>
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
  </p>
       
       </td></tr>
       <tr><td align="center" colspan="3">
       <input type="submit" name="changememberlang_spok" value="Change" class="memberrecchange" />
       </td></tr></table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}






/////////////// THIS PART IS FOR CHANGE MEMBER EDUCATIONAL BACKGROUND ONLY ////////////////////
function changeedubg(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$edubg = $fetch['edubg'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>EDUCATIONAL BACKGROUND...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
       <label>
           <textarea name="edubg" class="textareainput" id="edubg" cols="45" rows="5" tabindex="120">
		   <? echo $edubg; ?>
		   </textarea>
         </label>
       </td></tr>
       <tr><td align="center" colspan="3">
       <input type="submit" name="changememberedubg" value="Change" class="memberrecchange" />
       </td></tr></table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}






/////////////// LOADING MEMBER CHANGE ////////////////////
function changeloading(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td width="300px" align="center">
	  <?php
header("Refresh: 2; URL=http://localhost/churchofpentecost/adminenglishfuncaddmember.php?changebyidlink=back");

preloader();
?>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER PROFESSION/OCCUPATION ONLY ////////////////////
function changeprofocc(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$profocc = $fetch['profocc'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>PROFESSION/OCCUPATION...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
       <label>
           <textarea name="profocc" class="textareainput" id="profocc" cols="45" rows="5" tabindex="120">
		   <? echo $profocc; ?>
		   </textarea>
         </label>
       </td></tr>
       <tr><td align="center" colspan="3">
       <input type="submit" name="changememberprofocc" value="Change" class="memberrecchange" />
       </td></tr></table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER BAPTIZM ONLY ////////////////////
function changebaptizim(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$baptized = $fetch['baptized'];
		$dobaptized = $fetch['dobaptized'];
		$pobaptized = $fetch['pobaptized'];
		$officiatingminister = $fetch['officiatingminister'];
		$communicant = $fetch['communicant'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>BAPTIZM...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
	  <?
	  if($baptized == "Yes"){ ?>
	  <table><tr><td colspan="3">
	  <label>
           <select name="baptizm" class="selectinput" id="baptizm"  onchange='CheckBaptizim(this.value);' tabindex="10">
           <option value="yes">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yes I'm
baptized.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
           </select>
         </label>
		 </td></tr>
		 <tr><td>&nbsp;</td></tr>
		<tr><td>
		 <label>Date:<br><input type="text" name="dateofbaptize" id="dateofbaptize" class="tcal" value="<? echo $dobaptized; ?>" /></label>
		 </td><td>
		 <label>Place:<br><input type="text" name="placeofbaptize" class="textinput2" id="placeofbaptize" value="<? echo $pobaptized; ?>" /></label>
		 </td><td>
		 <label>Officiating Minister:<br><input type="text" name="officiatingministofbapt" class="textinput2" id="officiatingministofbapt" value="<? echo $officiatingminister; ?>" /></label>
		 </td></tr>
		 <tr><td colspan="3">
		 
		 <? if($communicant == "communicant"){ ?>
		 <label>
    <input type="radio" name="comune/noncomune" id="comune/noncomune1" value="communicant" checked>
Communicant</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;or&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label>
    <input type="radio" name="comune/noncomune" id="comune/noncomune2" value="non-communicant">
Non-Communicant</label>
		<?	}else{ ?>
			<label>
    <input type="radio" name="comune/noncomune" id="comune/noncomune1" value="communicant">
Communicant</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;or&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label>
    <input type="radio" name="comune/noncomune" id="comune/noncomune2" value="non-communicant" checked />
Non-Communicant</label>
			<?	} ?>
			</td></tr>
	<tr><td colspan="3" align="center">
       <input type="submit" name="changememberprofocc" value="Change" class="memberrecchange" />
	</td></tr></table>
			
	 <? }else{ ?>
	  <table><tr><td colspan="3">
	  <label>
           <select name="baptizm" class="selectinput" id="baptizm"  onchange='notYetBaptizim(this.value);' tabindex="10">
           <option value="notyet">No, I'm not baptized.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
    <option value="baptizednow">I am NOW baptized.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
           </select>
         </label>
		 </td></tr>
		 <tr><td>&nbsp;</td></tr>
		<tr><td>
		<div id="notyetbapt" style="display:none;">
		<table><tr><td>
		 <label>Date:<br><input type="text" name="nowdobapt" id="nowdobapt" class="tcal" /></label></td><td>
		 <label>Place:<br><input type="text" name="nowpobapt" class="textinput2" id="nowpobapt" /></label></td><td>
		 <label>Officiating Minister:<br><input type="text" name="nowoffmin_bapt" class="textinput2" id="nowoffmin_bapt" /></label></td></tr>
		 <tr><td colspan="3">
		 <label>
    <input type="radio" name="now_comunenoncomune_bapt" id="now_comunenoncomune_bapt" value="communicant">
Communicant</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;or&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label>
    <input type="radio" name="now_comunenoncomune_bapt" id="now_comunenoncomune_bapt" value="non-communicant" checked />
Non-Communicant</label></td></tr>
	<tr><td colspan="3" align="center">
       <input type="submit" name="changememberprofocc" value="Change" class="memberrecchange" />
	</td></tr>
	</table>
	</div>
		
       </td></tr></table>
	  <? } ?>
	  </td></tr></table>
       </form>
	   </td>
      </tr></table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER NATURAL ABILITY ONLY ////////////////////
function changenatability(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$naturalability = $fetch['naturalability'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>NATURAL ABILITY...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
	  <label>Natural Abilities:<br>
           <textarea name="naturalabilities" class="textareainput" id="naturalabilities" cols="45" rows="3" tabindex="20"><? echo $naturalability; ?></textarea>
         </label>
	  </td></tr>
	<tr><td colspan="3" align="center">
       <input type="submit" name="changemembernatability" value="Change" class="memberrecchange" />
	</td></tr></table>
       </form>
	   </td>
      </tr></table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER SPIRITUAL GIFTING ONLY ////////////////////
function changespiritgifting(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$spiritualgifting = $fetch['spiritualgifting'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>SPIRITUAL GIFTING...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
	  <label>Spiritual giftings:<br>
           <textarea name="naturalabilities" class="textareainput" id="naturalabilities" cols="45" rows="3" tabindex="20"><? echo $spiritualgifting; ?></textarea>
         </label>
	  </td></tr>
	<tr><td colspan="3" align="center">
       <input type="submit" name="changememberspiritgift" value="Change" class="memberrecchange" />
	</td></tr></table>
       </form>
	   </td>
      </tr></table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER MARITAL STATUS ONLY ////////////////////
function changemarstatus(){ 



/*<script type="text/javascript">
function checkMStatus(marraigestatus){
if (marraigestatus.value=="married"){	
document.getElementById("capsthismar").style.textTransform='uppercase'; //show textbox
document.getElementById("capsthissing").style.textTransform='lowercase'; //show textbox
document.getElementById("capsthisdiv").style.textTransform='lowercase'; //show textbox
document.getElementById("capsthiswid").style.textTransform='lowercase'; //show textbox
	}else if(marraigestatus.value=="single"){
document.getElementById("capsthismar").style.textTransform='lowercase'; //show textbox
document.getElementById("capsthissing").style.textTransform='uppercase'; //show textbox
document.getElementById("capsthisdiv").style.textTransform='lowercase'; //show textbox
document.getElementById("capsthiswid").style.textTransform='lowercase'; //show textbox
		}else if(marraigestatus.value=="divorced"){
document.getElementById("capsthismar").style.textTransform='lowercase'; //show textbox
document.getElementById("capsthissing").style.textTransform='lowercase'; //show textbox
document.getElementById("capsthisdiv").style.textTransform='uppercase'; //show textbox
document.getElementById("capsthiswid").style.textTransform='lowercase'; //show textbox
		}else if(marraigestatus.value=="widow"){
document.getElementById("capsthismar").style.textTransform='lowercase'; //show textbox
document.getElementById("capsthissing").style.textTransform='lowercase'; //show textbox
document.getElementById("capsthisdiv").style.textTransform='lowercase'; //show textbox
document.getElementById("capsthiswid").style.textTransform='uppercase'; //show textbox
		}
		
}
</script>  />*/




menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$maritalstatus = $fetch['maritalstatus'];
		$withchild = $fetch['withchild'];
		$dom = $fetch['dom'];
		$pom = $fetch['pom'];
		$typeofmarriage = $fetch['typeofmarriage'];
		$spousefn = $fetch['spousefn'];
		$spousedob = $fetch['spousedob'];
		$spousepob = $fetch['spousepob'];
		$spouseht = $fetch['spouseht'];
		$spousenat = $fetch['spousenat'];
		$spouseedubg = $fetch['spouseedubg'];
		$spouseprofocc = $fetch['spouseprofocc'];
		$spouselangspok = $fetch['spouselangspok'];
		$spousedenomination = $fetch['spousedenomination'];
		$spousepreschil = $fetch['spousepreschil'];
		$spouseprevchil = $fetch['spouseprevchil'];
	}
?>
	<div style="width: auto; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table align="center" border="0" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>MARITAL STATUS...</h4></td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
	  
	  
	  
	  <table><tr>
       <td align="center" colspan="3">
	   <? if($maritalstatus == "Single"){ ?>
       <p>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="single" id="maritalstatus_0" onClick="checkMStatus(this)" checked>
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
       </p>
	   <? }elseif($maritalstatus == "Married"){ ?>
	   <p>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="single" id="maritalstatus_0" onClick="checkMStatus(this)">
           Single</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="married" id="maritalstatus_1" onClick="checkMStatus(this)" checked>
           Married</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="divorced" id="maritalstatus_2" onClick="checkMStatus(this)">
           Divorced</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="widow" id="maritalstatus_3" onClick="checkMStatus(this)">
           Widow/(er)</label>
       </p>
	   <? }elseif($maritalstatus == "Divorced"){ ?>
	   <p>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="single" id="maritalstatus_0" onClick="checkMStatus(this)">
           Single</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="married" id="maritalstatus_1" onClick="checkMStatus(this)">
           Married</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="divorced" id="maritalstatus_2" onClick="checkMStatus(this)" checked>
           Divorced</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="widow" id="maritalstatus_3" onClick="checkMStatus(this)">
           Widow/(er)</label>
       </p>
	   <? }else{ ?>
	   <p>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="single" id="maritalstatus_0" onClick="checkMStatus(this)">
           Single</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="married" id="maritalstatus_1" onClick="checkMStatus(this)">
           Married</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="divorced" id="maritalstatus_2" onClick="checkMStatus(this)">
           Divorced</label>
         <label style="cursor:pointer;">
           <input type="radio" name="maritalstatus" value="widow" id="maritalstatus_3" onClick="checkMStatus(this)" checked>
           Widow/(er)</label>
       </p>
	   <? } ?>
	   </td>
       </tr>
       <tr>
       <td colspan="3">
	   <? if($maritalstatus == "Single"){
if($withchild == ""){ ?>
<div id="numberofchildren" style="display:block;">
<table border="0">
<tr><td>
<label>Do you have children?<br>
  <select name="anychildren" class="selectinput" id="anychildren"  onchange='CheckChildren(this.value);'>
    <option value="yeschildren">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yes I have.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
    <option value="nochildren" selected>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No I don't have.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
  </select>
</label>
</td>
<td width="50px">&nbsp;</td>
<td>
<div id="yeschildren" style="display:none;">
  <label>How many children do you have?<br>
    <input type="text" name="howmanychildren" class="textinput2" id="howmanychildren">
  </label>
</div>
</td>
</tr>
</table>
</div>
<? }else{ ?>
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
    <input type="text" name="howmanychildren" class="textinput2" value="<? echo $withchild; ?>" id="howmanychildren">
  </label>
</div>
</td>
</tr>
</table>
</div>
<? }

}elseif($maritalstatus == "Divorced"){
if($withchild == ""){ ?>
<div id="numberofchildren" style="display:block;">
<table border="0">
<tr><td>
<label>Do you have children?<br>
  <select name="anychildren" class="selectinput" id="anychildren"  onchange='CheckChildren(this.value);'>
    <option value="yeschildren">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yes I have.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
    <option value="nochildren" selected>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No I don't have.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
  </select>
</label>
</td>
<td width="50px">&nbsp;</td>
<td>
<div id="yeschildren" style="display:none;">
  <label>How many children do you have?<br>
    <input type="text" name="howmanychildren" class="textinput2" id="howmanychildren">
  </label>
</div>
</td>
</tr>
</table>
</div>
<? }else{ ?>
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
    <input type="text" name="howmanychildren" class="textinput2" value="<? echo $withchild; ?>" id="howmanychildren">
  </label>
</div>
</td>
</tr>
</table>
</div>
<? }

}elseif($maritalstatus == "Widow"){
if($withchild == ""){ ?>
<div id="numberofchildren" style="display:block;">
<table border="0">
<tr><td>
<label>Do you have children?<br>
  <select name="anychildren" class="selectinput" id="anychildren"  onchange='CheckChildren(this.value);'>
    <option value="yeschildren">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yes I have.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
    <option value="nochildren" selected>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No I don't have.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
  </select>
</label>
</td>
<td width="50px">&nbsp;</td>
<td>
<div id="yeschildren" style="display:none;">
  <label>How many children do you have?<br>
    <input type="text" name="howmanychildren" class="textinput2" id="howmanychildren">
  </label>
</div>
</td>
</tr>
</table>
</div>
<? }else{ ?>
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
    <input type="text" name="howmanychildren" class="textinput2" value="<? echo $withchild; ?>" id="howmanychildren">
  </label>
</div>
</td>
</tr>
</table>
</div>
<? }

}else{
if($withchild == ""){ ?>
<div id="numberofchildren" style="display:block;">
<table border="0">
<tr><td>
<label>Do you have children?<br>
  <select name="anychildren" class="selectinput" id="anychildren"  onchange='CheckChildren(this.value);'>
    <option value="yeschildren">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yes I have.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
    <option value="nochildren" selected>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No I don't have.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
  </select>
</label>
</td>
<td width="50px">&nbsp;</td>
<td>
<div id="yeschildren" style="display:none;">
  <label>How many children do you have?<br>
    <input type="text" name="howmanychildren" class="textinput2" id="howmanychildren">
  </label>
</div>
</td>
</tr>
</table>
</div>
<? }else{ ?>
<div id="numberofchildren" style="display:none;">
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
    <input type="text" name="howmanychildren" class="textinput2" value="<? echo $withchild; ?>" id="howmanychildren">
  </label>
</div>
</td>
</tr>
</table>
</div>
<? }

} ?>




<? if($maritalstatus == "Married"){ ?>
<p>
<div id="marraigedate" style="display:block; background:#FFF; padding-left:1em; border:solid 1px #666; width:750px;">
<p>
<b>Specify Date & Place.</b><br>
<label for="dateofmarraige">Date:</label>
<input type="text" name="dateofmarraige" id="dateofmarraige" value="<? echo $dom; ?>" class="tcal" value="" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label for="placeofmarraige">Place: </label>
<input type="text" name="placeofmarraige" class="textinput2" value="<? echo $pom; ?>" id="placeofmarraige"></p>
<p><b>Type of Marraige:</b><br>

<? if($typeofmarriage == "Customary"){ ?>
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
<? }elseif($typeofmarriage == "Ordinance"){ ?>
<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Customary" id="TypeofMarraige:_0">
    A. Customary</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Ordinance" id="TypeofMarraige:_1" checked>
    B. Ordinance</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Blessing" id="TypeofMarraige:_2">
    C. Blessing</label>
  &nbsp;&nbsp;&nbsp;<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="None" id="TypeofMarraige:_3">
    D. None</label>
<? }elseif($typeofmarriage == "Blessing"){ ?>
<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Customary" id="TypeofMarraige:_0">
    A. Customary</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Ordinance" id="TypeofMarraige:_1">
    B. Ordinance</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Blessing" id="TypeofMarraige:_2" checked>
    C. Blessing</label>
  &nbsp;&nbsp;&nbsp;<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="None" id="TypeofMarraige:_3">
    D. None</label>
<? }else{ ?>
<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Customary" id="TypeofMarraige:_0">
    A. Customary</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Ordinance" id="TypeofMarraige:_1">
    B. Ordinance</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Blessing" id="TypeofMarraige:_2">
    C. Blessing</label>
  &nbsp;&nbsp;&nbsp;<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="None" id="TypeofMarraige:_3" checked>
    D. None</label>
<? } ?>

</p><br>
<table border="0">
<tr><td colspan="3">
<p><b>Details of spouse:</b></p>
<p>
<label for="nameofspouse">Name: </label>
<input type="text" name="nameofspouse" class="textinput2" value="<? echo $spousefn; ?>" id="nameofspouse">
</p>
</td></tr>
<tr><td>
<p>
<label for="spousedob">Date of Birth:</label><br>
<input type="text" name="spousedob" id="spousedob" class="tcal" value="<? echo $spousedob; ?>" /></p></td><td colspan="2">
<label for="spousecityofbirth">Place of Birth : </label><br>
<input type="text" name="spousecityofbirth" class="textinput2" value="<? echo $spousepob; ?>" id="spousecityofbirth">
</td></tr>
<p>
<tr><td>
<label for="spousehometown">Home Town : </label><br>
<input type="text" name="spousehometown" class="textinput2" value="<? echo $spouseht; ?>" id="spousehometown">
</td>
<td>
        Nationality : <br>
        <select name="nationality" class="selectinput" onchange='CheckspouseBG(this.value);'> 
    <option value="<? echo $spousenat; ?>"><? echo $spousenat; ?></option>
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
                    <option value="select">Select</option>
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
                    <option value="select">Select</option>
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
<textarea name="spouseedubg" class="textareainput" id="spouseedubg" cols="45" rows="5" tabindex="120"><? echo $spouseedubg; ?></textarea>
</label></p>
<p>
Profession / Occupation:<label><br>
<textarea name="spouseprof" class="textareainput" id="spouseprof" cols="45" rows="5" tabindex="130"><? echo $spouseprofocc; ?></textarea>
</label></p>
<p>
	Language(s) Spoken:
        <select name="SPlanguagesspoken" class="selectinput" onchange='ChangeSPouseLang(this.value);' tabindex="110"> 
    <option value="<? echo $spouselangspok; ?>"><? echo $spouselangspok; ?></option>
    <option value="change">Change</option>
  </select></p>
<div id="changeSPlang" style="display:none;">
<textarea name="spouselang" class="textareainput" id="spouselang" cols="45" rows="5" tabindex="140"><? echo $spouselangspok; ?></textarea>
</div>
  

  <p>
<label for="spousedenom">Denomination: </label><br>
<input type="text" name="spousedenom" class="textinput2" value="<? echo $spousedenomination; ?>" id="spousedenom" tabindex="150" />
</p>

</div>
</p>


<? }else{ ?><p>
<div id="marraigedate" style="display:none; background:#FFF; padding-left:1em; border:solid 1px #666; width:750px;">
<p>
<b>Specify Date & Place.</b><br>
<label for="dateofmarraige">Date:</label>
<input type="text" name="dateofmarraige" id="dateofmarraige" value="<? echo $dom; ?>" class="tcal" value="" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label for="placeofmarraige">Place: </label>
<input type="text" name="placeofmarraige" class="textinput2" value="<? echo $pom; ?>" id="placeofmarraige"></p>
<p><b>Type of Marraige:</b><br>

<? if($typeofmarriage == "Customary"){ ?>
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
<? }elseif($typeofmarriage == "Ordinance"){ ?>
<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Customary" id="TypeofMarraige:_0">
    A. Customary</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Ordinance" id="TypeofMarraige:_1" checked>
    B. Ordinance</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Blessing" id="TypeofMarraige:_2">
    C. Blessing</label>
  &nbsp;&nbsp;&nbsp;<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="None" id="TypeofMarraige:_3">
    D. None</label>
<? }elseif($typeofmarriage == "Blessing"){ ?>
<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Customary" id="TypeofMarraige:_0">
    A. Customary</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Ordinance" id="TypeofMarraige:_1">
    B. Ordinance</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Blessing" id="TypeofMarraige:_2" checked>
    C. Blessing</label>
  &nbsp;&nbsp;&nbsp;<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="None" id="TypeofMarraige:_3">
    D. None</label>
<? }else{ ?>
<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Customary" id="TypeofMarraige:_0">
    A. Customary</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Ordinance" id="TypeofMarraige:_1">
    B. Ordinance</label>
  <label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="Blessing" id="TypeofMarraige:_2">
    C. Blessing</label>
  &nbsp;&nbsp;&nbsp;<label style="cursor:pointer;">
    <input type="radio" name="typeofmarriage" value="None" id="TypeofMarraige:_3" checked>
    D. None</label>
<? } ?>

</p><br>
<table border="0">
<tr><td colspan="3">
<p><b>Details of spouse:</b></p>
<p>
<label for="nameofspouse">Name: </label>
<input type="text" name="nameofspouse" class="textinput2" value="<? echo $spousefn; ?>" id="nameofspouse">
</p>
</td></tr>
<tr><td>
<p>
<label for="spousedob">Date of Birth:</label><br>
<input type="text" name="spousedob" id="spousedob" class="tcal" value="<? echo $spousedob; ?>" /></p></td><td colspan="2">
<label for="spousecityofbirth">Place of Birth : </label><br>
<input type="text" name="spousecityofbirth" class="textinput2" value="<? echo $spousepob; ?>" id="spousecityofbirth">
</td></tr>
<p>
<tr><td>
<label for="spousehometown">Home Town : </label><br>
<input type="text" name="spousehometown" class="textinput2" value="<? echo $spouseht; ?>" id="spousehometown">
</td>
<td>
        Nationality : <br>
        <select name="nationality" class="selectinput" onchange='CheckspouseBG(this.value);'> 
    <option value="<? echo $spousenat; ?>"><? echo $spousenat; ?></option>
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
                    <option value="select">Select</option>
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
                    <option value="select">Select</option>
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
<textarea name="spouseedubg" class="textareainput" id="spouseedubg" cols="45" rows="5" tabindex="120"><? echo $spouseedubg; ?></textarea>
</label></p>
<p>
Profession / Occupation:<label><br>
<textarea name="spouseprof" class="textareainput" id="spouseprof" cols="45" rows="5" tabindex="130"><? echo $spouseprofocc; ?></textarea>
</label></p>
<p>
	Language(s) Spoken:
        <select name="SPlanguagesspoken" class="selectinput" onchange='ChangeSPouseLang(this.value);' tabindex="110"> 
    <option value="<? echo $spouselangspok; ?>"><? echo $spouselangspok; ?></option>
    <option value="change">Change</option>
  </select></p>
<div id="changeSPlang" style="display:none;">
<textarea name="spouselang" class="textareainput" id="spouselang" cols="45" rows="5" tabindex="140"><? echo $spouselangspok; ?></textarea>
</div>
  

  <p>
<label for="spousedenom">Denomination: </label><br>
<input type="text" name="spousedenom" class="textinput2" value="<? echo $spousedenomination; ?>" id="spousedenom" tabindex="150" />
</p>

</div>
</p>





<? } ?>
       </td>
	   </tr></table>
	  
	  
	  
	  </td></tr>
	<tr><td colspan="3" align="center">
       <input type="submit" name="changemembermarstaus" value="Change" class="memberrecchange" />
	</td></tr></table>
       </form>
	   </td>
      </tr></table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER HOUSE NUMBER ONLY ////////////////////
function changehousenumber(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$housenum = $fetch['housenum'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>HOUSE NUMBER...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
	  <label for="housenumber">House Number:
                    <input type="text" name="housenumber" class="textinput2" id="housenumber" value="<? echo $housenum; ?>" ></label>
	  </td></tr>
	<tr><td colspan="3" align="center">
       <input type="submit" name="changememberhousenum" value="Change" class="memberrecchange" />
	</td></tr></table>
       </form>
	   </td>
      </tr></table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER STREET ONLY ////////////////////
function changestreet(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$street = $fetch['street'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>STREET...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
	  <label for="housenumber">Street:
                    <input type="text" name="street" class="textinput2" id="street" value="<? echo $street; ?>" ></label>
	  </td></tr>
	<tr><td colspan="3" align="center">
       <input type="submit" name="changememberstreet" value="Change" class="memberrecchange" />
	</td></tr></table>
       </form>
	   </td>
      </tr></table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER AREA ONLY ////////////////////
function changearea(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$area = $fetch['area'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>AREA...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
	  <label for="housenumber">Area:
                    <input type="text" name="area" class="textinput2" id="area" value="<? echo $area; ?>" ></label>
	  </td></tr>
	<tr><td colspan="3" align="center">
       <input type="submit" name="changememberarea" value="Change" class="memberrecchange" />
	</td></tr></table>
       </form>
	   </td>
      </tr></table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER CONTACT ADDRESS ONLY ////////////////////
function changecontadd(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$contactadd = $fetch['contactadd'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>CONTACT ADDRESS...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
	  <label for="housenumber">Contact Address:
                    <input type="text" name="contactadd" class="textinput2" id="contactadd" value="<? echo $contactadd; ?>" ></label>
	  </td></tr>
	<tr><td colspan="3" align="center">
       <input type="submit" name="changemembercontadd" value="Change" class="memberrecchange" />
	</td></tr></table>
       </form>
	   </td>
      </tr></table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER TELEPHONE NUMBER ONLY ////////////////////
function changetelnum(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$telnum = $fetch['telnum'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>TELEPHONE NUMBER...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
	  <label for="housenumber">Telephone Number:
                    <input type="text" name="telnum" class="textinput2" id="telnum" value="<? echo $telnum; ?>" ></label>
	  </td></tr>
	<tr><td colspan="3" align="center">
       <input type="submit" name="changemembertelnum" value="Change" class="memberrecchange" />
	</td></tr></table>
       </form>
	   </td>
      </tr></table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER POSITION ONLY ////////////////////
function changeposition(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$position = $fetch['position'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>POSITION...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
	  <? if($position == ""){ ?>
	  Church position?:<br />
	<select name="yesornoposit" id="yesornoposit" class="selectinput" onchange="checkPosition(this.value)">
	<option value="no" selected>No</option>
	<option value="yes">Yes</option>
	</select>
	<div id="yesposition" style="display:none;">
	<textarea name="position" class="textareainput" id="position" cols="45" rows="5"></textarea>
	</div>
	<? }else{ ?>
	  Church position?:<br />
	<select name="yesornoposit" id="yesornoposit" class="selectinput" onchange="checkPosition(this.value)">
	<option value="no">No</option>
	<option value="yes" selected>Yes</option>
	</select>
	<div id="yesposition" style="display:block;">
	<textarea name="position" class="textareainput" id="position" cols="45" rows="5">
	<? echo $position; ?>
	</textarea>
	</div>
	<? } ?>
	  </td></tr>
	<tr><td colspan="3" align="center">
       <input type="submit" name="changememberposition" value="Change" class="memberrecchange" />
	</td></tr></table>
       </form>
	   </td>
      </tr></table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////// THIS PART IS FOR CHANGE MEMBER PICTURE ONLY ////////////////////
function changepic(){ 


menufuncfocus();
addmember();

echo "<p>&nbsp;</p>";

$changebyid = @$_SESSION['changename'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$changebyid' ");
if(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
		$memberpic = $fetch['memberpic'];
	}
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <form id="form4" name="form4" method="post" action="adminenglishfuncaddmember.php">
        <label style="color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;"> Change by <b>Member ID</b>:
          <input type="text" name="changebyid" id="changebyid" class="textinput3" value="<? echo $changebyid; ?>" maxlength="11" tabindex="10" /><input type="submit" name="changebyidbtn" class="button3" value=" " />
        </label>
      </form>
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr><td colspan="3" align="center"><h4 style="color:#39F;">The Church Of Pentecost (BAWC) Member ID: <? echo $id; ?></h4></td></tr>
      <tr>
      <td colspan="3"><table><tr><th>I want to</th><th><h3 style="margin:0; color:#f4c9a0; text-shadow: -.8px -.8px 0 #000, 1px -.8px 0 #000, -.8px 1px 0 #000, 1px 1px 0 #000;">change</h3></th><th>my..</th></tr></table></td>
      </tr>
      <tr>
      <td align="center" colspan="3"><h4>PICTURE...</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishfuncaddmember.php">
      <table border="0"><tr><td>
	  
	  </td></tr>
	<tr><td colspan="3" align="center">
       
	</td></tr></table>
       </form>
	   </td>
      </tr></table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?engfuncaddmem">Switch action</a></td><td>&nbsp;</td><td><a href="adminenglishfuncaddmember.php?changebyidlink=back">Back < </a></td>
</tr>
</table>
	</div>
<?
}

}





/////////////////////////////////////////////////////////////////////////////////////////////////////////////////// THIS PART IS FOR ADDING NEW ADMINISTRATORS
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function newadmin(){ 


menu();

echo "<p>&nbsp;</p>";
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr>
      <td align="center" colspan="3"><h4>ADMINISTRATOR REGISTRATION.</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishservicepage.php">
      <table border="0" align="center" width="500px;"><tr><th align="right">Church ID:</th><td align="left" width="100px"><input type="text" name="churchid" id="churchid" class="textinput2" maxlength="11" /></td>
	  <td align="left"><input type="submit" name="findnewadminid" id="findnewadminid" value="Find" style="border:.1em #39F solid; background:#FFCCCC; height:32px; cursor:pointer;"></td>
	   </tr>
	   <tr><td colspan="3" style="border-bottom:solid #333 .1em;"></td></tr>
	   </table>
       </form>
       </td>
      </tr>
      <tr>
      <td></td>
      </tr>
      </table>
	</div>
<?

}


function newadminid(){ 


menuhomefocus();

echo "<p>&nbsp;</p>";

$checknewadminid = $_POST['churchid'];
$sql = mysql_query(" SELECT * FROM addmember WHERE memberid = '$checknewadminid' ");
$sql2 = mysql_query(" SELECT * FROM addmember LEFT JOIN administrators ON addmember.memberid = administrators.memberid WHERE addmember.memberid = '$checknewadminid' AND administrators.memberid = '$checknewadminid' ");
if(mysql_num_rows($sql2)>0){ ?>
<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr>
      <td align="center" colspan="3"><h4>ADMINISTRATOR REGISTRATION.</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishservicepage.php">
      <table border="0" align="center" width="500px;"><tr><th align="right">Church ID:</th><td align="left" width="100px"><input type="text" name="churchid" id="churchid" class="textinput2" maxlength="11" value="<? echo $checknewadminid; ?>" /></td>
	  <td align="left"><input type="submit" name="findnewadminid" id="findnewadminid" value="Find" style="border:.1em #39F solid; background:#FFCCCC; height:32px; cursor:pointer;"></td>
	   </tr>
	   <tr><td colspan="3" style="border-bottom:solid #333 .1em;"></td></tr>
	   </table>
       </form>
       </td>
      </tr>
      <tr>
      <td style="color:red;">Sorry, it's not possible to have more than one Administrators account..</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td>
</tr>
</table>
	</div>
<?	}elseif(mysql_num_rows($sql)>0){
	
	while($fetch = mysql_fetch_array($sql)){
		$id = $fetch['memberid'];
	}
	

echo "<p>&nbsp;</p>";
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr>
      <td align="center" colspan="3"><h4>ADMINISTRATOR REGISTRATION.</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishservicepage.php">
      <table border="0" align="center" width="500px;"><tr><th align="right">Church ID:</th><td align="left" width="100px"><input type="text" name="churchid" id="churchid" class="textinput2" value="<? echo $checknewadminid; ?>" maxlength="11" /></td>
	  <td align="left"><input type="submit" name="findnewadminid" id="findnewadminid" value="Find" style="border:.1em #39F solid; background:#FFCCCC; height:32px; cursor:pointer;"></td>
	   </tr>
	   <tr><td colspan="3" style="border-bottom:solid #333 .1em;"><p>&nbsp;</p></td></tr>
	   <tr><td colspan="3">
	   <table aiign="center" width="350px">
	   <tr>
	   <td>Admin Username:</td><td><input type="text" name="adminuname" id="adminuname" class="textinput2" /></td>
	   </tr><tr>
	   <td>Admin Password:</td><td><input type="password" name="adminpword" id="adminpword" class="textinput2" /></td></tr>
	   <tr><td>&nbsp;</td></tr>
	   <tr>
	   <td colspan="2"><input type="submit" name="createnewadmin" id="createnewadmin" value="Create new administrator" style="cursor:pointer; color:#39F; background:#fff; border:.1em #FFF solid;"></td>
	   </tr>
	   </table>
	   </td></tr>
	   </table>
       </form>
       </td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td>
</tr>
</table>
	</div>
<?

}else{ ?>


	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr>
      <td align="center" colspan="3"><h4>ADMINISTRATOR REGISTRATION.</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishservicepage.php">
      <table border="0" align="center" width="500px;"><tr><th align="right">Church ID:</th><td align="left" width="100px"><input type="text" name="churchid" id="churchid" class="textinput2" value="<? echo $checknewadminid; ?>" maxlength="11" /></td>
	  <td align="left"><input type="submit" name="findnewadminid" id="findnewadminid" value="Find" style="border:.1em #39F solid; background:#FFCCCC; height:32px; cursor:pointer;"></td>
	   </tr>
	   <tr><td colspan="3" style="border-bottom:solid #333 .1em;"></td></tr>
	   </table>
       </form>
       </td>
      </tr>
      <tr>
      <td>Sorry, this ID was not found..</td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td>
</tr>
</table>
	</div>

<?	}

}


function createnewadminid(){ 


menuhomefocus();

echo "<p>&nbsp;</p>";

$checknewadminid = $_POST['churchid'];
$adminuname = $_POST['adminuname'];
$adminpword = $_POST['adminpword'];

if($adminuname == "" && $adminpword == "" || $adminuname == "" && $adminpword != "" || $adminpword == "" && $adminuname != ""){

echo "<p>&nbsp;</p>";
?>
	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr>
      <td align="center" colspan="3"><h4>ADMINISTRATOR REGISTRATION.</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishservicepage.php">
      <table border="0" align="center" width="500px;"><tr><th align="right">Church ID:</th><td align="left" width="100px"><input type="text" name="churchid" id="churchid" class="textinput2" value="<? echo $checknewadminid; ?>" maxlength="11" /></td>
	  <td align="left"><input type="submit" name="findnewadminid" id="findnewadminid" value="Find" style="border:.1em #39F solid; background:#FFCCCC; height:32px; cursor:pointer;"></td>
	   </tr>
	   <tr><td colspan="3" style="border-bottom:solid #333 .1em;"><p>&nbsp;</p></td></tr>
	   <tr><td colspan="3">
	   <table aiign="center" width="350px">
	   <tr>
	   <td>Admin Username:</td><td><input type="text" name="adminuname" id="adminuname" class="textinput2" /></td>
	   </tr><tr>
	   <td>Admin Password:</td><td><input type="password" name="adminpword" id="adminpword" class="textinput2" /></td></tr>
	   <tr><td colspan="2" style="color:red;">An empty information cannot<br />register a new Administrator.</td></tr>
	   <tr><td>&nbsp;</td></tr>
	   <tr>
	   <td colspan="2"><input type="submit" name="createnewadmin" id="createnewadmin" value="Create new administrator" style="cursor:pointer; color:#39F; background:#fff; border:.1em #FFF solid;"></td>
	   </tr>
	   </table>
	   </td></tr>
	   </table>
       </form>
       </td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td>
</tr>
</table>
	</div>
<?

}else{

$generate = (rand(0,0).rand(0,0).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand( 0,9).rand(0,9));
			$sql = mysql_query(" SELECT * FROM administrators WHERE adminid = '$generate' ");
$fetch = mysql_fetch_array($sql);
$autoid = $fetch['id'];
					if($generate == $autoid){
						$genagain = (rand(0,0).rand(0,0).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand(0,9));
											if($genagain != $autoid){
												mysql_query( " INSERT INTO administrators (adminid, memberid) VALUE ('$genagain', '$checknewadminid') " );
mysql_query( " INSERT INTO adminlogin (id, adminid, username, password) VALUE ('','$genagain', '$adminuname', '$adminpword') " );
												}else{
													$genagain2 = (rand(0,0).rand(0,0).rand(0,9).rand(0,9).rand(0,9).rand(0,9).rand( 0,9).rand(0,9));
												mysql_query( " INSERT INTO administrators (adminid, memberid) VALUE ('$genagain2', '$checknewadminid') " );
mysql_query( " INSERT INTO adminlogin (id, adminid, username, password) VALUE ('','$genagain2', '$adminuname', '$adminpword') " );
													}
						}else{
							mysql_query( " INSERT INTO administrators (adminid, memberid) VALUE ('$generate', '$checknewadminid') " );
mysql_query( " INSERT INTO adminlogin (id, adminid, username, password) VALUE ('','$generate', '$adminuname', '$adminpword') " );
							}

?>


	<div style="width: 650px; height: auto; border: .1em solid #666; padding:1em; margin: 0 auto; text-align:center; background-image:url(images/images/blur-bg_03.png); background-repeat: repeat;">
      <table border="0" width="650px" bgcolor="#FFF" style="padding:1em;">
      <tr>
      <td align="center" colspan="3"><h4>ADMINISTRATOR REGISTRATION.</h4></td>
      </tr>
      <tr>
      <td colspan="3">&nbsp;</td>
      </tr>
      <tr>
      <td>
      <form id="form3" name="form3" method="post" action="adminenglishservicepage.php">
      <table border="0" align="center" width="500px;"><tr><th align="right">Church ID:</th><td align="left" width="100px"><input type="text" name="churchid" id="churchid" class="textinput2" value="<? echo $checknewadminid; ?>" maxlength="11" /></td>
	  <td align="left"><input type="submit" name="findnewadminid" id="findnewadminid" value="Find" style="border:.1em #39F solid; background:#FFCCCC; height:32px; cursor:pointer;"></td>
	   </tr>
	   <tr><td colspan="3" style="border-bottom:solid #333 .1em;"><p>&nbsp;</p></td></tr>
	   <tr><td colspan="3">
	   <table aiign="center" width="350px">
	   <tr>
	   <td>Admin Username:</td><td><input type="text" disabled="disabled" name="adminuname" id="adminuname" value="<? echo $adminuname; ?>" class="textinput2" /></td>
	   </tr><tr>
	   <td>Admin Password:</td><td><input type="password" disabled="disabled" name="adminpword" id="adminpword" value="<? echo $adminpword; ?>" class="textinput2" /></td></tr>
	   <tr><td>&nbsp;</td></tr>
	   <tr>
	   <td colspan="2"><input disabled="disabled" name="createnewadmin" id="createnewadmin" value="Create new administrator" style="cursor:pointer; color:#39F; background:#fff; border:.1em #FFF solid;"></td>
	   </tr>
	   <tr><td colspan="2">
	  <?php
header("Refresh: 2; URL=http://localhost/churchofpentecost/adminenglishservicepage.php?adminsess=formenu");
preloader();
?></td></tr>
	   </table>
	   </td></tr>
	   </table>
       </form>
       </td>
      </tr>
      </table>
      
<table>
<tr>
<td><a href="adminenglishservicepage.php?adminsess=formenu">Quit</a></td>
</tr>
</table>
	</div>

<?	}

}

?>