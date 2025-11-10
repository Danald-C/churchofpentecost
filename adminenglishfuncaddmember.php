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


<script>
printDivCSS = new String ('<link href="myprintstyle.css" rel="stylesheet" type="text/css">')
function printDiv(divId) {
    window.frames["print_frame"].document.body.innerHTML=printDivCSS + document.getElementById(divId).innerHTML
    window.frames["print_frame"].window.focus()
    window.frames["print_frame"].window.print()
}
</script>

<script type="text/javascript">
function doClick(objRad){
if (objRad.value=="0"){	
document.getElementById("textbox").style.display='none'; //hide textbox
document.getElementById("otherOpt").style.display='block'; //show other options
}
else{	
document.getElementById("otherOpt").style.display='none'; //hide other options
document.getElementById("textbox").style.display='block'; //show textbox
}
}
</script>






<script type="text/javascript">
function getID(objRad){
if (objRad.value=="0"){	
document.getElementById("entermemberid2").style.display='none'; //hide textbox
document.getElementById("entermemberid1").style.display='block'; //show other options
}
else{	
document.getElementById("entermemberid1").style.display='none'; //hide other options
document.getElementById("entermemberid2").style.display='block'; //show textbox
}
}
</script>





<script type="text/javascript">
function baptizedInfo(objBapt){
if (objBapt.value=="baptized"){	
document.getElementById("viewbaptinfo").style.display='block'; //show other options
}
else{	
document.getElementById("viewbaptinfo").style.display='none'; //hide other options
}
}
</script>




<script type="text/javascript">
function marriedInfo(objmarried){
if (objmarried.value=="married"){	
document.getElementById("viewmarriedinfo").style.display='block'; //show other options
}
else{	
document.getElementById("viewmarriedinfo").style.display='none'; //hide other options
}
}
</script>




<script type="text/javascript">
function checkMStatus(marraigestatus){
if (marraigestatus.value=="married"){	
document.getElementById("marraigedate").style.display='block'; //show textbox
document.getElementById("numberofchildren").style.display='none'; //Hide textbox
	}else if(marraigestatus.value=="single"){
		document.getElementById("numberofchildren").style.display='block'; //show textbox
		document.getElementById("marraigedate").style.display='none'; //Hide textbox
		}else if(marraigestatus.value=="divorced"){
		document.getElementById("numberofchildren").style.display='block'; //show textbox
		document.getElementById("marraigedate").style.display='none'; //Hide textbox
		}else if(marraigestatus.value=="widow"){
		document.getElementById("numberofchildren").style.display='block'; //show textbox
		document.getElementById("marraigedate").style.display='none'; //Hide textbox
		}
		
}
</script>









<script type="text/javascript">
function getViewtype(viewtype){
if (viewtype.value=="basicview"){	
document.getElementById("basicview").style.display='block'; //show textbox
document.getElementById("otherview").style.display='none'; //Hide textbox
document.getElementById("advancedview").style.display='none'; //Hide textbox
document.getElementById("generalview").style.display='none'; //Hide textbox
		}else if(viewtype.value=="otherview"){
		document.getElementById("basicview").style.display='none'; //Hide textbox
		document.getElementById("otherview").style.display='block'; //show textbox
		document.getElementById("advancedview").style.display='none'; //Hide textbox
		document.getElementById("generalview").style.display='none'; //Hide textbox
		}else if(viewtype.value=="advancedview"){
		document.getElementById("basicview").style.display='none'; //Hide textbox
		document.getElementById("otherview").style.display='none'; //Hide textbox
		document.getElementById("advancedview").style.display='block'; //show textbox
		document.getElementById("generalview").style.display='none'; //Hide textbox
		}else if(viewtype.value=="generalview"){
		document.getElementById("basicview").style.display='none'; //Hide textbox
		document.getElementById("otherview").style.display='none'; //Hide textbox
		document.getElementById("advancedview").style.display='none'; //Hide textbox
		document.getElementById("generalview").style.display='block'; //show textbox
		}
		
}
</script>





<!--THESE ARE FOR DATE SELECTORS-->
<script type="text/javascript" src="JavaScript/script.js"></script>
<script type="text/javascript" src="JavaScript/jquery.js"></script>
<script type="text/javascript" src="JavaScript/validation.js"></script>
<script src="JavaScript/gen_validatorv4.js" type="text/javascript"></script>
<script src="JavaScript/jquery-1.9.1.min.js"></script>

<script type="text/javascript">
function CheckColors(val){
 var element=document.getElementById('color');
 if(val=='nationality'||val=='others')
   element.style.display='block';
 else  
   element.style.display='none';
}
</script>

<script type="text/javascript">
function ChangeSPouseLang(changeSPlang){
 var changelang=document.getElementById('changeSPlang');
 if(changeSPlang=='change')
   changelang.style.display='block';
 else  
   changelang.style.display='none';
}
</script>

<script type="text/javascript">
function CheckLanguage(lang){
 var lang1=document.getElementById('1lang');
 if(lang=='1')
   lang1.style.display='block';
 else  
   lang1.style.display='none';

var lang2=document.getElementById('2lang');
 if(lang=='2')
   lang2.style.display='block';
 else  
   lang2.style.display='none';
   
var lang3=document.getElementById('3lang');
 if(lang=='3')
   lang3.style.display='block';
 else  
   lang3.style.display='none';
   
var lang4=document.getElementById('4lang');
 if(lang=='4')
   lang4.style.display='block';
 else  
   lang4.style.display='none';
   
var lang5=document.getElementById('5lang');
 if(lang=='5')
   lang5.style.display='block';
 else  
   lang5.style.display='none';
   
var lang6=document.getElementById('6lang');
 if(lang=='6')
   lang6.style.display='block';
 else  
   lang6.style.display='none';
}
</script>






<script type="text/javascript">
function  CheckBaptizim(baptizim){
var baptizimvar=document.getElementById('yesbaptized');
 if(baptizim=="yes")
   baptizimvar.style.display='block';
 else  
   baptizimvar.style.display='none';
}
</script>






<script type="text/javascript">
function  notYetBaptizim(notyetbaptizim){
var notyetvar=document.getElementById('notyetbapt');
 if(notyetbaptizim=="notyet")
   notyetvar.style.display='none';
 else  
   notyetvar.style.display='block';
}
</script>






<script type="text/javascript">
function  checkTitle(gettitle){
 if(gettitle=="other")
   document.getElementById('titleother').style.display='block';
 else  
   document.getElementById('titleother').style.display='none';
}
</script>


<script type="text/javascript">
function  checkPosition(getpost){
 if(getpost=="yes")
   document.getElementById('yesposition').style.display='block';
 else  
   document.getElementById('yesposition').style.display='none';
}
</script>






<script type="text/javascript"><!--
function CheckIfChecked()
{
   var CheckboxID = "termsaggreement";
   var SubmitButtonContainerID = "registermemberbtn";
   if( document.getElementById(CheckboxID).checked ) { document.getElementById(SubmitButtonContainerID).style.display = "block"; }
   else { document.getElementById(SubmitButtonContainerID).style.display = "none"; }
}
CheckIfChecked();
//-->
</script>





<script type="text/javascript">
function  CheckChildren(children){
var childrenvar=document.getElementById('yeschildren');
 if(children=="yeschildren")
   childrenvar.style.display='block';
 else  
   childrenvar.style.display='none';
}
</script>









</head>

<body>
<? include("functions.php"); ?>
<? require_once("functions_2.php"); ?>
<? require_once("functions_3.php"); ?>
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
        if(isset($_GET['engfuncaddmem'])){ funcmemberoptions(); unset( $_SESSION['removename'], $_SESSION['changename'] ); }
		elseif(isset($_REQUEST['addbtn'])){ getmemberid(); }
		elseif(isset($_POST['getmemberidbtn'])){ checkmemberid();   }
		elseif(isset($_REQUEST['continue']) == "startmemberreg"){ adminengfuncaddmember();   }
		elseif(isset($_POST['proceedtoform2'])){ adminengfuncaddmemberform2();   }
		elseif(isset($_POST['proceed2form3'])){ adminengfuncaddmemberform3(); }
		elseif(isset($_REQUEST['pictureadded'])){ adminengfuncviewmemberform(); }
		elseif(isset($_REQUEST['memberregfin'])){ adminengfuncviewmemberformprocessing(); }
		elseif(isset($_REQUEST['memaddsucc']) == "successfull"){ adminengfuncmembersuccessful(); }
		elseif(isset($_REQUEST['viewbtn'])){ adminengfuncviewmember(); }
		elseif(isset($_POST['viewbyidbtn'])){ adminengfuncview_searchbyid(); }
		elseif(isset($_REQUEST['removebtn'])){ adminengfuncremovemember(); }
		elseif(isset($_REQUEST['removebyidlink']) == "back"){ adminengfuncremove_searchbyid(); }
		elseif(isset($_REQUEST['removebyidbtn'])){ adminengfuncremove_searchbyid_nosess(); }
		
		
		
		
		////////////////////////////////////////////////////////// THIS PART IS FOR MEMBER DELETING //////////////////////////////////////////////////////////////
		
		////////////////////// NAME /////////////////////////////
		elseif(isset($_REQUEST['removebyname'])){ removename(); }
		elseif(isset($_REQUEST['removebyfn'])){
			$fnsess = $_SESSION['removename'];
			$query1 = mysql_query(" UPDATE addmember SET firstname='' WHERE memberid='$fnsess' ");
					if($query1){
						removefnpass();
						}else{
							removefnfailed();
							}
			}
			elseif(isset($_REQUEST['removebyln'])){
			$lnsess = $_SESSION['removename'];
			$query1 = mysql_query(" UPDATE addmember SET lastname='' WHERE memberid='$lnsess' ");
					if($query1){
						removelnpass();
						}else{
							removelnfailed();
							}
			}
			elseif(isset($_REQUEST['removebymn'])){
			$fnsess = $_SESSION['removename'];
			$query1 = mysql_query(" UPDATE addmember SET middlename='' WHERE memberid='$fnsess' ");
					if($query1){
						removemnpass();
						}else{
							removemnfailed();
							}
			}
			
			////////////////////// GENDER /////////////////////////////
			elseif(isset($_REQUEST['removebygen'])){ removegender(); }
			elseif(isset($_REQUEST['removegen'])){
			$fnsess = $_SESSION['removename'];
			$query1 = mysql_query(" UPDATE addmember SET gender='' WHERE memberid='$fnsess' ");
					if($query1){
						removegenpass();
						}else{
							removegenfailed();
							}
			}
			
			////////////////////// CONGREGATION /////////////////////////////
			elseif(isset($_REQUEST['removebycong'])){ removecongregation(); }
			elseif(isset($_REQUEST['removecong'])){
			$fnsess = $_SESSION['removename'];
			$query1 = mysql_query(" UPDATE addmember SET congregation='' WHERE memberid='$fnsess' ");
					if($query1){
						removecongpass();
						}else{
							removecongfailed();
							}
			}
			
			////////////////////// DATE OF BIRTH /////////////////////////////
			elseif(isset($_REQUEST['removebydob'])){ removedateofbirth(); }
			elseif(isset($_REQUEST['removedob'])){
			$fnsess = $_SESSION['removename'];
			$query1 = mysql_query(" UPDATE addmember SET dob='' WHERE memberid='$fnsess' ");
					if($query1){
						removedobpass();
						}else{
							removedobfailed();
							}
			}
			
			////////////////////// PLACE OF BIRTH /////////////////////////////
			elseif(isset($_REQUEST['removebypob'])){ removeplaceofbirth(); }
			elseif(isset($_REQUEST['removepob'])){
			$fnsess = $_SESSION['removename'];
			$query1 = mysql_query(" UPDATE addmember SET pob='' WHERE memberid='$fnsess' ");
					if($query1){
						removepobpass();
						}else{
							removepobfailed();
							}
			}
			
			////////////////////// HOMETOWN /////////////////////////////
			elseif(isset($_REQUEST['removebyht'])){ removehometown(); }
			elseif(isset($_REQUEST['removeht'])){
			$fnsess = $_SESSION['removename'];
			$query1 = mysql_query(" UPDATE addmember SET hometown='' WHERE memberid='$fnsess' ");
					if($query1){
						removehtpass();
						}else{
							removehtfailed();
							}
			}
			
			////////////////////// NATIONALITY /////////////////////////////
			elseif(isset($_REQUEST['removebynat'])){ removenationality(); }
			elseif(isset($_REQUEST['removenat'])){
			$fnsess = $_SESSION['removename'];
			$query1 = mysql_query(" UPDATE addmember SET nationality='' WHERE memberid='$fnsess' ");
					if($query1){
						removenatpass();
						}else{
							removenatfailed();
							}
			}
			///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		
		
		
		
		
		elseif(isset($_REQUEST['changebtn'])){ adminengfuncchangemember(); }
		elseif(isset($_REQUEST['changebyidlink']) == "back"){ adminengfuncchange_searchbyid(); }
		elseif(isset($_REQUEST['changebyidbtn'])){ adminengfuncchange_searchbyid_nosess(); }
		
		
		
		
		
		////////////////////////////////////////////////////////// THIS PART IS FOR MEMBER CHANGING //////////////////////////////////////////////////////////////
		
		////////////////////// NAME /////////////////////////////
		elseif(isset($_REQUEST['changebyname'])){ changename(); }
		elseif(isset($_REQUEST['changemembername'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$fn = $_POST['firstname'];
			$ln = $_POST['lastname'];
			$mn = $_POST['middlename'];
			$titleoutside = $_POST['titleoutside'];
			$query = mysql_query(" UPDATE addmember SET firstname='$fn', lastname='$ln', middlename='$mn', title2='$titleoutside' WHERE memberid='$fnsess' ");
			
				
				$title1 = $_POST['title'];
				$specifytitle = $_POST['specifytitle'];
				if($title1 == "other" && $specifytitle == "specify..."){
				
				}elseif($title1 == "none"){
				mysql_query(" UPDATE addmember SET title1='' WHERE memberid='$fnsess' ");
				}elseif($title1 == "other"){
				mysql_query(" UPDATE addmember SET title1='$specifytitle' WHERE memberid='$fnsess' ");
				}else{
				mysql_query(" UPDATE addmember SET title1='$title1' WHERE memberid='$fnsess' ");
				}
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// GENDER /////////////////////////////
		elseif(isset($_REQUEST['changebygen'])){ changegender(); }
		elseif(isset($_REQUEST['changemembergen'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$gen = $_POST['sex'];
			$query = mysql_query(" UPDATE addmember SET gender='$gen' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// CONGREGATION /////////////////////////////
		elseif(isset($_REQUEST['changebycong'])){ changecong(); }
		elseif(isset($_REQUEST['changemembercong'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$cong = $_POST['congregation'];
			$query = mysql_query(" UPDATE addmember SET congregation='$cong' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// DATE OF BIRTH /////////////////////////////
		elseif(isset($_REQUEST['changebydob'])){ changedob(); }
		elseif(isset($_REQUEST['changememberdob'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$dobold = $_POST['dateofbirth'];
			$dobnew = $_POST['dob'];
						if($dobnew == ""){
						
							}else{
			$query = mysql_query(" UPDATE addmember SET dob='$dobnew' WHERE memberid='$fnsess' ");
								}
							
						}
			////////////////////////////////////////////////////////////////////
			
						////////////////////// PLACE OF BIRTH /////////////////////////////
		elseif(isset($_REQUEST['changebypob'])){ changepob(); }
		elseif(isset($_REQUEST['changememberpob'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$pob = $_POST['placeofbirth'];
			$query = mysql_query(" UPDATE addmember SET pob='$pob' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// HOME TOWN /////////////////////////////
		elseif(isset($_REQUEST['changebyht'])){ changeht(); }
		elseif(isset($_REQUEST['changememberht'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$ht = $_POST['hometown'];
			$query = mysql_query(" UPDATE addmember SET hometown='$ht' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// NATIONALITY /////////////////////////////
		elseif(isset($_REQUEST['changebynat'])){ changenat(); }
		elseif(isset($_REQUEST['changemembernat'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$natold = $_POST['nationality'];
			$natnew = $_POST['color'];
					if($natold == "others"){
							if($natnew == ""){
							
							}else{ $query = mysql_query(" UPDATE addmember SET nationality='$natnew' WHERE memberid='$fnsess' "); }
							
							}else{
								
								}
							
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// FATHER'S NAME & HOMETOWN /////////////////////////////
		elseif(isset($_REQUEST['changebyfathers_n_ht'])){ changefathers_n_ht(); }
		elseif(isset($_REQUEST['changememberfather_n_ht'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$fathers_n = $_POST['fathers_n'];
			$fathers_ht = $_POST['fathers_ht'];
			$query = mysql_query(" UPDATE addmember SET fathername='$fathers_n', fatherhometown='$fathers_ht' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// MOTHER'S NAME & HOMETOWN /////////////////////////////
		elseif(isset($_REQUEST['changebymothers_n_ht'])){ changemothers_n_ht(); }
		elseif(isset($_REQUEST['changemembermother_n_ht'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$mothers_n = $_POST['mothers_n'];
			$mothers_ht = $_POST['mothers_ht'];
			$query = mysql_query(" UPDATE addmember SET mothername='$mothers_n', motherhometown='$mothers_ht' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// LANGUAGES SPOKEN /////////////////////////////
		elseif(isset($_REQUEST['changebylang_spok'])){ changelanguages_spoken(); }
		elseif(isset($_REQUEST['changememberlang_spok'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$languagesspoken = @$_POST['languagesspoken'];
			
			////////////LANGUAGES/////////////
			$onelang1 = @$_POST['1lang1'];
			
			$onelang2 = @$_POST['1lang2'];
			$twolang2 = @$_POST['2lang2'];
			
			$onelang3 = @$_POST['1lang3'];
			$twolang3 = @$_POST['2lang3'];
			$threelang3 = @$_POST['3lang3'];
			
			$onelang4 = @$_POST['1lang4'];
			$twolang4 = @$_POST['2lang4'];
			$threelang4 = @$_POST['3lang4'];
			$fourlang4 = @$_POST['4lang4'];
			
			$onelang5 = @$_POST['1lang5'];
			$twolang5 = @$_POST['2lang5'];
			$threelang5 = @$_POST['3lang5'];
			$fourlang5 = @$_POST['4lang5'];
			$fivelang5 = @$_POST['5lang5'];
			
			$onelang6 = @$_POST['1lang6'];
			$twolang6 = @$_POST['2lang6'];
			$threelang6 = @$_POST['3lang6'];
			$fourlang6 = @$_POST['4lang6'];
			$fivelang6 = @$_POST['5lang6'];
			$sixlang6 = @$_POST['6lang6'];
			
			////////////WRITTEN/////////////
			$onewritten1 = $_POST['1written1'];
			
			$onewritten2 = $_POST['1written2'];
			$twowritten2 = $_POST['2written2'];
			
			$onewritten3 = $_POST['1written3'];
			$twowritten3 = $_POST['2written3'];
			$threewritten3 = $_POST['3written3'];
			
			$onewritten4 = $_POST['1written4'];
			$twowritten4 = $_POST['2written4'];
			$threewritten4 = $_POST['3written4'];
			$fourwritten4 = $_POST['4written4'];
			
			$onewritten5 = $_POST['1written5'];
			$twowritten5 = $_POST['2written5'];
			$threewritten5 = $_POST['3written5'];
			$fourwritten = $_POST['4written5'];
			$fivewritten5 = $_POST['5written5'];
			
			$onewritten6 = $_POST['1written6'];
			$twowritten6 = $_POST['2written6'];
			$threewritten6 = $_POST['3written6'];
			$fourwritten6 = $_POST['4written6'];
			$fivewritten6 = $_POST['5written6'];
			$sixwritten6 = $_POST['6written6'];
			
			if($onelang1=="" && $onelang2=="" && $twolang2=="" && $onelang3=="" && $twolang3=="" && $threelang3=="" && $onelang4=="" && $twolang4=="" && $threelang4=="" && $fourlang4=="" && $onelang5=="" && $twolang5=="" && $threelang5=="" && $fourlang5=="" && $fivelang5=="" && $onelang6=="" && $twolang6=="" && $threelang6=="" && $fourlang6=="" && $fivelang6=="" && $sixlang6==""){
			
			}elseif($languagesspoken == "1"){
			$lanone = "$onelang1 <i>$onewritten1</i>";
			$query = mysql_query(" UPDATE addmember SET langspoken='$lanone' WHERE memberid='$fnsess' ");
			}elseif($languagesspoken == "2"){
			$lantwo = "$onelang2 <i>$onewritten2</i>
			$twolang2 <i>$twowritten2</i>";
			$query = mysql_query(" UPDATE addmember SET langspoken='$lantwo' WHERE memberid='$fnsess' ");
			}elseif($languagesspoken == "3"){
			$lanthree = "$onelang3 <i>$onewritten3</i>
			$twolang3 <i>$twowritten3</i>
			$threelang3 <i>$threewritten3</i>";
			$query = mysql_query(" UPDATE addmember SET langspoken='$lanthree' WHERE memberid='$fnsess' ");
			}elseif($languagesspoken == "4"){
			$lanfour = "$onelang4 <i>$onewritten4</i>
			$twolang4 <i>$twowritten4</i>
			$threelang4 <i>$threewritten4</i>
			$fourlang4 <i>$fourwritten4</i>";
			$query = mysql_query(" UPDATE addmember SET langspoken='$lanfour' WHERE memberid='$fnsess' ");
			}elseif($languagesspoken == "5"){
			$lanfive = "$onelang5 <i>$onewritten5</i>
			$twolang5 <i>$twowritten5</i>
			$threelang5 <i>$threewritten5</i>
			$fourlang5 <i>$fourwritten5</i>
			$fivelang5 <i>$fivewritten5</i>";
			$query = mysql_query(" UPDATE addmember SET langspoken='$lanfive' WHERE memberid='$fnsess' ");
			}else{
			$lansix = "$onelang6 <i>$onewritten6</i>
			$twolang6 <i>$twowritten6</i>
			$threelang6 <i>$threewritten6</i>
			$fourlang6 <i>$fourwritten6</i>
			$fivelang6 <i>$fivewritten6</i>
			$sixlang6 <i>$sixwritten6</i>";
			$query = mysql_query(" UPDATE addmember SET langspoken='$lansix' WHERE memberid='$fnsess' ");
			}
			
			/*$ht = $_POST['hometown'];
			$query = mysql_query(" UPDATE addmember SET hometown='$ht' WHERE memberid='$fnsess' ");*/
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// EDUCATIONAL BACKGROUND /////////////////////////////
		elseif(isset($_REQUEST['changebyedubg'])){ changeedubg(); }
		elseif(isset($_REQUEST['changememberedubg'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$edubg = $_POST['edubg'];
			$query = mysql_query(" UPDATE addmember SET edubg='$edubg' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// PROFESSION/OCCUPATION /////////////////////////////
		elseif(isset($_REQUEST['changebyprofocc'])){ changeprofocc(); }
		elseif(isset($_REQUEST['changememberprofocc'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$profocc = $_POST['profocc'];
			$query = mysql_query(" UPDATE addmember SET profocc='$profocc' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// BAPTIZM /////////////////////////////
		elseif(isset($_REQUEST['changebybaptizm'])){ changebaptizim(); }
		elseif(isset($_REQUEST['changememberbaptizm'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$bapt = $_REQUEST['baptizm'];
			
			@$dateofbaptize = $_REQUEST['dateofbaptize'];
			@$placeofbaptize = $_REQUEST['placeofbaptize'];
			@$officiatingministofbapt = $_REQUEST['officiatingministofbapt'];
			@$comunenoncomune = $_REQUEST['comunenoncomune'];
			
			@$nowdobapt = $_REQUEST['nowdobapt'];
			@$nowpobapt = $_REQUEST['nowpobapt'];
			@$nowoffmin_bapt = $_REQUEST['nowoffmin_bapt'];
			@$now_comunenoncomune_bapt = $_REQUEST['now_comunenoncomune_bapt'];
							if($bapt == "notyet"){
								
							}elseif($bapt == "baptizednow"){
								if($nowdobapt == "" && $nowpobapt == "" && $nowoffmin_bapt == ""){
								
								}else{
			$query = mysql_query(" UPDATE addmember SET baptized='Yes', dobaptized='$nowdobapt', pobaptized='$nowpobapt', officiatingminister='$nowoffmin_bapt', communicant='$now_comunenoncomune_bapt' WHERE memberid='$fnsess' ");
								}
								
								}else{
			$query = mysql_query(" UPDATE addmember SET dobaptized='$dateofbaptize', pobaptized='$placeofbaptize', officiatingminister='$officiatingministofbapt', communicant='$comunenoncomune' WHERE memberid='$fnsess' ");
								}
							
							
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// NATURAL ABILITY /////////////////////////////
		elseif(isset($_REQUEST['changebynatability'])){ changenatability(); }
		elseif(isset($_REQUEST['changemembernatability'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$naturalabilities = $_POST['naturalabilities'];
			$query = mysql_query(" UPDATE addmember SET naturalability='$naturalabilities' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// SPIRITUAL GIFTING ////////////////////////////
		elseif(isset($_REQUEST['changebyspiritgift'])){ changespiritgifting(); }
		elseif(isset($_REQUEST['changememberspiritgift'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$spiritgifting = $_POST['spiritgifting'];
			$query = mysql_query(" UPDATE addmember SET spiritualgifting='$spiritgifting' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// MARITAL STATUS ////////////////////////////
		elseif(isset($_REQUEST['changebymarstatus'])){ changemarstatus(); }
		elseif(isset($_REQUEST['changemembermarstaus'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			
			@$maritalstatus = $_POST['maritalstatus'];
			@$dateofmarraige = $_POST['dateofmarraige'];
			@$placeofmarraige = $_POST['placeofmarraige'];
			@$typeofmarriage = $_POST['typeofmarriage'];
			@$nameofspouse = $_POST['nameofspouse'];
			@$spousedob = $_POST['spousedob'];
			@$spousecityofbirth = $_POST['spousecityofbirth'];
			@$spousehometown = $_POST['spousehometown'];
			
			@$spouseedubg = $_POST['spouseedubg'];
			@$spouseprof = $_POST['spouseprof'];
			
			
			@$spousedenom = $_POST['spousedenom'];
			
			
			if($maritalstatus == "single"){
			$query = mysql_query(" UPDATE addmember SET maritalstatus='Single' WHERE memberid='$fnsess' ");
				$anychildren = $_POST['anychildren'];
				$howmanychildren = $_POST['howmanychildren'];
				if($anychildren == "nochildren"){
				mysql_query(" UPDATE addmember SET withchild='' WHERE memberid='$fnsess' ");
				}else{
					if($howmanychildren == ""){
				
					}else{
					mysql_query(" UPDATE addmember SET withchild='$howmanychildren' WHERE memberid='$fnsess' ");
					}
				}
			
			}elseif($maritalstatus == "divorced"){
			mysql_query(" UPDATE addmember SET maritalstatus='Divorced' WHERE memberid='$fnsess' ");
				$anychildren = $_POST['anychildren'];
				$howmanychildren = $_POST['howmanychildren'];
				if($anychildren == "nochildren"){
				mysql_query(" UPDATE addmember SET withchild='' WHERE memberid='$fnsess' ");
				}else{
					if($howmanychildren == ""){
				
					}else{
					mysql_query(" UPDATE addmember SET withchild='$howmanychildren' WHERE memberid='$fnsess' ");
					}
				}
				
			}elseif($maritalstatus == "widow"){
			$query = mysql_query(" UPDATE addmember SET maritalstatus='Widow' WHERE memberid='$fnsess' ");
				$anychildren = $_POST['anychildren'];
				$howmanychildren = $_POST['howmanychildren'];
				if($anychildren == "nochildren"){
				mysql_query(" UPDATE addmember SET withchild='' WHERE memberid='$fnsess' ");
				}else{
					if($howmanychildren == ""){
				
					}else{
					mysql_query(" UPDATE addmember SET withchild='$howmanychildren' WHERE memberid='$fnsess' ");
					}
				}
				
			}else{
			mysql_query(" UPDATE addmember SET maritalstatus='Married' WHERE memberid='$fnsess' ");
			$query = mysql_query(" UPDATE addmember SET dom='$dateofmarraige', pom='$placeofmarraige', typeofmarriage='$typeofmarriage', spousefn='$nameofspouse', spousedob='$spousedob', spousepob='$spousecityofbirth', spouseht='$spousehometown', spouseedubg='$spouseedubg', spouseprofocc='$spouseprof', spousedenomination='$spousedenom' WHERE memberid='$fnsess' ");
			
				$nationality = $_POST['nationality'];
				$spousecountry = $_POST['spousecountry'];
				if($nationality == "others"){
					if($spousecountry == ""){
				
						}else{
						mysql_query(" UPDATE addmember SET spousenat='$spousecountry' WHERE memberid='$fnsess' ");
						}
				}else{
				mysql_query(" UPDATE addmember SET spousenat='$nationality' WHERE memberid='$fnsess' ");
				}
				
				$SPlanguagesspoken = $_POST['SPlanguagesspoken'];
				$spouselang = $_POST['spouselang'];
				if($SPlanguagesspoken == "change"){
					if($spouselang == ""){
				
						}else{
						mysql_query(" UPDATE addmember SET spouselangspok='$spouselang' WHERE memberid='$fnsess' ");
						}
				}else{
				mysql_query(" UPDATE addmember SET spouselangspok='$SPlanguagesspoken' WHERE memberid='$fnsess' ");
				}
			
			$numbofchildrenpresmarr = $_POST['numbofchildrenpresmarr'];
			$numbofchildrenothers = $_POST['numbofchildrenothers'];
			if($numbofchildrenpresmarr == "select" && $numbofchildrenothers == "select"){
				
			}else{
			mysql_query(" UPDATE addmember SET spousepreschil='$numbofchildrenpresmarr', spouseprevchil='$numbofchildrenothers' WHERE memberid='$fnsess' ");
			}
				
			}
			
			
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// HOUSE NUMBER ////////////////////////////
		elseif(isset($_REQUEST['changebyhousenum'])){ changehousenumber(); }
		elseif(isset($_REQUEST['changememberhousenum'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$housenumber = $_POST['housenumber'];
			$query = mysql_query(" UPDATE addmember SET housenum='$housenumber' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// STREET ////////////////////////////
		elseif(isset($_REQUEST['changebystreet'])){ changestreet(); }
		elseif(isset($_REQUEST['changememberstreet'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$street = $_POST['street'];
			$query = mysql_query(" UPDATE addmember SET street='$street' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// AREA ////////////////////////////
		elseif(isset($_REQUEST['changebyarea'])){ changearea(); }
		elseif(isset($_REQUEST['changememberarea'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$area = $_POST['area'];
			$query = mysql_query(" UPDATE addmember SET area='$area' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// CONTACT ADDRESS ////////////////////////////
		elseif(isset($_REQUEST['changebycontadd'])){ changecontadd(); }
		elseif(isset($_REQUEST['changemembercontadd'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$contactadd = $_POST['contactadd'];
			$query = mysql_query(" UPDATE addmember SET contactadd='$contactadd' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// TELEPHONE NUMBER ////////////////////////////
		elseif(isset($_REQUEST['changebytelnum'])){ changetelnum(); }
		elseif(isset($_REQUEST['changemembertelnum'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$telnum = $_POST['telnum'];
			$query = mysql_query(" UPDATE addmember SET telnum='$telnum' WHERE memberid='$fnsess' ");
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// POSITION ////////////////////////////
		elseif(isset($_REQUEST['changebyposition'])){ changeposition(); }
		elseif(isset($_REQUEST['changememberposition'])){ changeloading();
			$fnsess = $_SESSION['changename'];
			$yesornoposit = $_POST['yesornoposit'];
			$position = $_POST['position'];
			if($yesornoposit == "no"){
			$query = mysql_query(" UPDATE addmember SET position='' WHERE memberid='$fnsess' ");
			}elseif($position == ""){
			
			}else{
			$query = mysql_query(" UPDATE addmember SET position='$position' WHERE memberid='$fnsess' ");
			}
						}
			////////////////////////////////////////////////////////////////////
			
			////////////////////// PICTURE ////////////////////////////
		elseif(isset($_REQUEST['changebypic'])){ changepic(); }
		elseif(isset($_REQUEST['removebyfn'])){
			$fnsess = $_SESSION['removename'];
			$query1 = mysql_query(" UPDATE addmember SET firstname='' WHERE memberid='$fnsess' ");
					if($query1){
						removefnpass();
						}else{
							removefnfailed();
							}
			}
			////////////////////////////////////////////////////////////////////
			///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		
		elseif(isset($_GET['accessories'])){ background(); }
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
