<?php

function title(){

require_once("connection.php");
@$memberid = $_SESSION['admininfo'];
	//////////////////////////////////////////////////////////////////////////
		$query = mysql_query(" SELECT * FROM addmember WHERE memberid = '$memberid' ");
		$admininfo = mysql_fetch_array($query);
		$title1 = $admininfo['title1'];
		$title2 = $admininfo['title2'];
		$fname = $admininfo['firstname'];
		$mname = $admininfo['middlename'];
		$lname = $admininfo['lastname'];
		$mempic = $admininfo['memberpic'];
		///////////////////////////////////////// 
		
@$uname = $_SESSION['logoutname'];
echo "<p>&nbsp;</p>";
echo "<table border='0' align='center'><tr><td>";
if(!isset($_SESSION['logoutname'])){}else{ echo "<a href='adminenglishservicepage.php?adminsess=formenu' title='Home'><img src='images/pentecost_logo over.png' class='member' alt='logo' name='Image1' width='150' height='150' /></a>"; } ?>
</td><td>
<h1 class='title'>Born Again Worship Center (COP)</h1>
</td><? if(isset($_SESSION['logoutname'])){echo "<td width='150px'><div id='userprofile'><ul><li><h4 style='background:#fff; color:#000; margin:0; padding:.2em; height:auto; width:auto;'>$title1 $title2 $fname $mname $lname
</h4><ul><li><div id='profilecontainer'>
<div class='profilepicpane'>$mempic</div><div class='profileinfopane'><table><tr><td><a href='adminenglishservicepage.php?addnewadmin'>New<br />Administrator</a></td></tr><tr><td>&nbsp;</td></tr><tr><td align='center'><form><input type='submit' name='adminprofile' class='button2' value='Profile Info.'></form></td></tr><tr><td align='center'><a href='adminlogoutsuccessfull.php' name='adminuserlogout'>Logout</a></td></tr></table></div>
</div></li></ul>
</li></ul></div>
</td>"; }else{  } ?></tr></table>
<?

}








function footer(){ 
echo "<p>&nbsp;</p><table align='center'><tr><td>&nbsp;</td><td><h4 style='background:#fff; color:#000; margin:0; padding-top:.3em; height:25px; width:700px;'>The church of pentecost (BAWC) Copy Rights&copy; All Rights Reserved&reg;. 2014</h4></td></tr></table>";

}











function preloader(){ 
echo "<table><tr><td width='60px'>&nbsp;</td>
             <td width='200px'>
             <div id='facebook' >
             <div id='block_1' class='facebook_block'></div>
             <div id='block_2' class='facebook_block'></div>
             <div id='block_3' class='facebook_block'></div>
			 &nbsp;&nbsp;&nbsp;Loading...
			</div>
            <p>&nbsp;</p></td>
            </tr></table>";

}














function menu(){ 
echo
"<div id='menudiv'>
<div>
<ul>

<li>
<a href='adminenglishservicepage.php?functions'>Functions</a>
</li>

<li>
<a href='adminenglishservicepage.php?accessories'>Accessories</a>
</li>

<li><a href='adminenglishservicepage.php?information'>Information</a></li>
</ul>
</div>
</div>";

}

function menufuncnonfocus(){ 
echo
"<div id='menudiv'>
<div>
<ul>

<li>
<a href='adminenglishservicepage.php?functions' class='current'>Functions</a>
</li>

<li>
<a href='adminenglishservicepage.php?accessories'>Accessories</a>
</li>

<li><a href='adminenglishservicepage.php?information'>Information</a></li>
</ul>
</div>
</div>";

}

function menufuncfocus(){ 
echo
"<div class='menudiv'>
<div>
<ul>

<li>
<a href='adminenglishservicepage.php?functions' class='current'>Functions</a>
</li>

<li>
<a href='#' class='noncurrent'>Accessories</a>
</li>

<li>
<a href='#' class='noncurrent'>Information</a>
</li>
</ul>
</div>
</div>";

}

function menuhomefocus(){ 
echo
"<div class='menudiv'>
<div>
<ul>

<li>
<a href='#' class='noncurrent'>Functions</a>
</li>

<li>
<a href='#' class='noncurrent'>Accessories</a>
</li>

<li>
<a href='#' class='noncurrent'>Information</a>
</li>
</ul>
</div>
</div>";

}

function menuaccessmain(){ 
echo
"<div id='menudiv'>
<div>
<ul>

<li>
<a href='adminenglishservicepage.php?functions'>Functions</a>
</li>

<li>
<a href='adminenglishservicepage.php?accessories' class='current'>Accessories</a>
</li>

<li><a href='adminenglishservicepage.php?information'>Information</a></li>
</ul>
</div>
</div>";

}

function menuinfomain(){ 
echo
"<div id='menudiv'>
<div>
<ul>

<li>
<a href='adminenglishservicepage.php?functions'>Functions</a>
</li>

<li>
<a href='adminenglishservicepage.php?accessories'>Accessories</a>
</li>

<li><a href='adminenglishservicepage.php?information' class='current'>Information</a></li>
</ul>
</div>
</div>";

}














function menu1funcs(){ 
echo "<div id='funcmenu'>
<div>
<ul>

<li><a href='adminenglishfuncaddmember.php?engfuncaddmem'>Member</a></li>
<li><a href='adminenglishfunccrtegrp.php?engfunccrtegrpe'>Group</a></li>
<li><a href='adminenglishfuncstrtactvty.php?engfuncstrtactvt'>Activity</a></li>
<li><a href='adminenglishfuncmkemembrtrnsfr.php?engfuncmkemembrtrnsfr'>Transfer</a></li>

</ul>
</div>
</div>";

}

function memberoptions(){ 
echo "<div id='funcmenu'>
<div>
<ul>

<li><a href='adminenglishfuncaddmember.php?engfuncaddmem' class='current'>Member</a></li>
<li><a href='adminenglishfunccrtegrp.php?engfunccrtegrpe'>Group</a></li>
<li><a href='adminenglishfuncstrtactvty.php?engfuncstrtactvt'>Activity</a></li>
<li><a href='adminenglishfuncmkemembrtrnsfr.php?engfuncmkemembrtrnsfr'>Transfer</a></li>

</ul>
</div>
</div>";

}

function addmember(){ 
echo "<div id='funcmenu'>
<div>
<ul>

<li><a href='adminenglishfuncaddmember.php?engfuncaddmem' class='current'>Member</a></li>
<li><a href='#' class='notcurrent'>Group</a></li>
<li><a href='#' class='notcurrent'>Activity</a></li>
<li><a href='#' class='notcurrent'>Transfer</a></li>

</ul>
</div>
</div>";

}

function creategroup(){ 
echo "<div id='funcmenu'>
<div>
<ul>

<li><a href='adminenglishfuncaddmember.php?engfuncaddmem'>Member</a></li>
<li><a href='adminenglishfunccrtegrp.php?engfunccrtegrpe' class='current'>Group</a></li>
<li><a href='adminenglishfuncstrtactvty.php?engfuncstrtactvt'>Activity</a></li>
<li><a href='adminenglishfuncmkemembrtrnsfr.php?engfuncmkemembrtrnsfr'>Transfer</a></li>

</ul>
</div>
</div>";

}

function startactivity(){ 
echo "<div id='funcmenu'>
<div>
<ul>

<li><a href='adminenglishfuncaddmember.php?engfuncaddmem'>Member</a></li>
<li><a href='adminenglishfunccrtegrp.php?engfunccrtegrpe'>Group</a></li>
<li><a href='adminenglishfuncstrtactvty.php?engfuncstrtactvt' class='current'>Activity</a></li>
<li><a href='adminenglishfuncmkemembrtrnsfr.php?engfuncmkemembrtrnsfr'>Transfer</a></li>

</ul>
</div>
</div>";

}

function membertransfer(){ 
echo "<div id='funcmenu'>
<div>
<ul>

<li><a href='adminenglishfuncaddmember.php?engfuncaddmem'>Member</a></li>
<li><a href='adminenglishfunccrtegrp.php?engfunccrtegrpe'>Group</a></li>
<li><a href='adminenglishfuncstrtactvty.php?engfuncstrtactvt'>Activity</a></li>
<li><a href='adminenglishfuncmkemembrtrnsfr.php?engfuncmkemembrtrnsfr' class='current'>Transfer</a></li>

</ul>
</div>
</div>";

}















function bgwall(){ 
echo "<div id='funcmenu'>
<div>
<ul>

<li><a href='adminenglishaccessessories.php?bgwall' class='current'>Background wall</a></li>
<li><a href='adminenglishaccessessories.php?accessbgtxt'>Home text</a></li>
<li><a href='adminenglishaccessessories.php?calc'>Calculator</a></li>

</ul>
</div>
</div>";

}



function bgtext(){ 
echo "<div id='funcmenu'>
<div>
<ul>

<li><a href='adminenglishaccessessories.php?accessbgwall'>Background wall</a></li>
<li><a href='adminenglishaccessessories.php?accessbgtxt' class='current'>Home text</a></li>
<li><a href='adminenglishaccessessories.php?calc'>Calculator</a></li>

</ul>
</div>
</div>";

}



function calc(){ 
echo "<div id='funcmenu'>
<div>
<ul>

<li><a href='adminenglishaccessessories.php?accessbgwall'>Background wall</a></li>
<li><a href='adminenglishaccessessories.php?accessbgtxt'>Home text</a></li>
<li><a href='adminenglishaccessessories.php?calc' class='current'>Calculator</a></li>

</ul>
</div>
</div>";

}

?>