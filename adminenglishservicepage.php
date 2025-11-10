<?php
ob_start();
?>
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
<? include("functions_2.php"); ?>
<? require_once("title&footer.php"); ?>
<? require_once("functions_access.php"); ?>
<? require_once("connection.php"); ?>
<div id="pagecontainer">
<div id="header">
<?
title();
?>
</div>
<div id="content">
  <?
        if(isset($_GET['adminsess']) == "formenu"){
			menu(); ?>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
				<?	
				
				unset( $_SESSION['SPLname'], $_SESSION['congregation'], $_SESSION['chrchname'], $_SESSION['chrchdist'], $_SESSION['specchrchname'], $_SESSION['specchrchdist'], $_SESSION['nationality1'], $_SESSION['ghana'], $_SESSION['specnat'], $_SESSION['langspok'], $_SESSION['2_2-1lang'], $_SESSION['2_written2-1'], $_SESSION['2_2-2lang'], $_SESSION['2_written2-2'], $_SESSION['3_3-1lang'], $_SESSION['3_written3-1'], $_SESSION['3_3-2lang'], $_SESSION['3_written3-2'], $_SESSION['3_3-3lang'], $_SESSION['3_written3-3'], $_SESSION['4_4-1lang'], $_SESSION['4_written4-1'], $_SESSION['4_4-2lang'], $_SESSION['4_written4-2'], $_SESSION['4_4-3lang'], $_SESSION['4_written4-3'], $_SESSION['4_4-4lang'], $_SESSION['4_written4-4'], $_SESSION['5_5-1lang'], $_SESSION['5_written5-1'], $_SESSION['5_5-2lang'], $_SESSION['5_written5-2'], $_SESSION['5_5-3lang'], $_SESSION['5_written5-3'], $_SESSION['5_5-4lang'], $_SESSION['5_written5-4'], $_SESSION['5_5-5lang'], $_SESSION['5_written5-5'], $_SESSION['6_6-1lang'], $_SESSION['6_written6-1'], $_SESSION['6_6-2lang'], $_SESSION['6_written6-2'], $_SESSION['6_6-3lang'], $_SESSION['6_written6-3'], $_SESSION['6_6-4lang'], $_SESSION['6_written6-4'], $_SESSION['6_6-5lang'], $_SESSION['6_written6-5'], $_SESSION['6_6-6lang'], $_SESSION['6_written6-6'], $_SESSION['1_lang1'], $_SESSION['1_written1'], $_SESSION['sess4form1'], $_SESSION['baptizm'], $_SESSION['dateofbaptize'], $_SESSION['placeofbaptize'], $_SESSION['officiatingministofbapt'], $_SESSION['comune/noncomune'], $_SESSION['notyetbaptized'], $_SESSION['maritalstatus'], $_SESSION['single'], $_SESSION['MStatusanychild'], $_SESSION['singlenochild'], $_SESSION['MStatusnumofchild'], $_SESSION['marrieddom'], $_SESSION['marriedpom'], $_SESSION['marriedtypeof'], $_SESSION['marriednameofpartner'], $_SESSION['marriedSPdob'], $_SESSION['marriedSPpob'], $_SESSION['marriedSPhomeT'], $_SESSION['SPnationality'], $_SESSION['SPcountry'], $_SESSION['SPnation'], $_SESSION['marriedSPedubg'], $_SESSION['marriedSPprof'], $_SESSION['SPdenomination'], $_SESSION['SPnumofchildCM'], $_SESSION['SPnumofchildPM'], $_SESSION['divorced'], $_SESSION['MStatusanychild'], $_SESSION['divorcednochild'], $_SESSION['MStatusnumofchild'], $_SESSION['widow'], $_SESSION['MStatusanychild'], $_SESSION['widownochild'], $_SESSION['MStatusnumofchild'], $_SESSION['SPlangspoken'], $_SESSION['SP2_2-1lang'], $_SESSION['SP2_written2-1'], $_SESSION['SP2_2-2lang'], $_SESSION['SP2_written2-2'], $_SESSION['SP3_3-1lang'], $_SESSION['SP3_written3-1'], $_SESSION['SP3_3-2lang'], $_SESSION['SP3_written3-2'], $_SESSION['SP3_3-3lang'], $_SESSION['SP3_written3-3'], $_SESSION['SP4_4-1lang'], $_SESSION['SP4_written4-1'], $_SESSION['SP4_4-2lang'], $_SESSION['SP4_written4-2'], $_SESSION['SP4_4-3lang'], $_SESSION['SP4_written4-3'], $_SESSION['SP4_4-4lang'], $_SESSION['SP4_written4-4'], $_SESSION['SP5_5-1lang'], $_SESSION['SP5_written5-1'], $_SESSION['SP5_5-2lang'], $_SESSION['SP5_written5-2'], $_SESSION['SP5_5-3lang'], $_SESSION['SP5_written5-3'], $_SESSION['SP5_5-4lang'], $_SESSION['SP5_written5-4'], $_SESSION['SP5_5-5lang'], $_SESSION['SP5_written5-5'], $_SESSION['SP6_6-1lang'], $_SESSION['SP6_written6-1'], $_SESSION['SP6_6-2lang'], $_SESSION['SP6_written6-2'], $_SESSION['SP6_6-3lang'], $_SESSION['SP6_written6-3'], $_SESSION['SP6_6-4lang'], $_SESSION['SP6_written6-4'], $_SESSION['SP6_6-5lang'], $_SESSION['SP6_written6-5'], $_SESSION['SP6_6-6lang'], $_SESSION['SP6_written6-6'], $_SESSION['SP1_lang1'], $_SESSION['SP1_written1'], $_SESSION['sess4form2'], $_SESSION['memberphoto'], $_SESSION['memberid'], $_SESSION['removename'], $_SESSION['changename'] ); ?>

				<table align="center" width="700px"><tr><td>
				
				<?		$sqlbgtxt = mysql_query(" SELECT * FROM extrastoreroom WHERE id = '1' " );
		if(mysql_num_rows($sqlbgtxt)>0){
		while($fetchbgtxt = mysql_fetch_array($sqlbgtxt)){
		$defsubj = $fetchbgtxt['defaultsubj'];
		$defmess = $fetchbgtxt['defaultmess'];
		$subj = $fetchbgtxt['subject'];
		$mess = $fetchbgtxt['message'];
		}
		if($defsubj == "" && $defmess == "" && $subj == "" && $mess == ""){
			echo "<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>";
			}elseif($subj == "" && $mess == "" || $subj != "" && $mess == "" || $mess != "" && $subj == ""){
			echo "<h2><i>$defsubj</i><br /><p>&nbsp;</p>$defmess</h2><p>&nbsp;</p><p>&nbsp;</p>";}else{
			echo "<h2><i>$subj</i><br /><p>&nbsp;</p>$mess</h2><p>&nbsp;</p><p>&nbsp;</p>";
			}
		
		}
		
			/*	if($subj == "" && $mess == "" || $subj != "" && $mess == "" || $mess != "" && $subj == ""){
			echo "<h2><i>$defsubj</i><br /><p>&nbsp;</p>$defmess</h2><p>&nbsp;</p><p>&nbsp;</p>";
			}elseif($defsubj == "" && $defmess == "" || $defsubj != "" && $defmess == "" || $defmess != "" && $defsubj == ""){
			echo "<h2><i>$subj</i><br /><p>&nbsp;</p>$mess</h2><p>&nbsp;</p><p>&nbsp;</p>";}else{
			}*/

		
		?>
		
		</td></tr></table>		
		
				
<?			}elseif(isset($_GET['functions'])){ engpagefunction();
		}elseif(isset($_GET['accessories'])){
			backgroundwall();
			}elseif(isset($_POST['upload']) || @($_REQUEST['later'])){
				
$bgcolor1 = "#000;";
$bgcolor2 = "lavender;";
  if(!$_REQUEST['later'] == "skip"){
	  
	  if ($_FILES["bg_image"]["error"] > 0)
  {
  echo "Error: " . $_FILES["bg_image"]["error"] . "<br>";
  }
else
  {
 
 /////////////   THIS CLEARS THE FOLDER FOR A NEW ONE TO BE UPLOADED    //////////////////
 $files = glob('bg_images/*'); // get all file names
foreach($files as $file){ // iterate files
  if(is_file($file))
    unlink($file); // delete file
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 
$allowedExts = array("gif", "jpeg", "jpg", "png");
// Divide from the point'.'
$temp = explode(".", $_FILES["bg_image"]["name"]);
// Get last value from explode
$extension = end($temp);
 if ((($_FILES["bg_image"]["type"] == "image/gif")
|| ($_FILES["bg_image"]["type"] == "image/jpeg")
|| ($_FILES["bg_image"]["type"] == "image/jpg")
|| ($_FILES["bg_image"]["type"] == "image/pjpeg")
|| ($_FILES["bg_image"]["type"] == "image/x-png")
|| ($_FILES["bg_image"]["type"] == "image/png"))
&& ($_FILES["bg_image"]["size"] *1048576)
&& in_array($extension, $allowedExts))
  {
	  
	  //This function separates the extension from the rest of the file name and returns it 
 function findexts ($filename) 
 { 
 $filename = strtolower($filename) ; 
 $exts = @split("[/\\.]", $filename) ; 
 $n = count($exts)-1; 
 $exts = $exts[$n]; 
 return $exts; 
 } 

      //This applies the function to our file  
 $ext = findexts ($_FILES['bg_image']['name']) ;
 
 //This line assigns a random number to a variable. You could also use a timestamp here if you prefer. 
 $ran = rand () ;

 //This takes the random number (or timestamp) you generated and adds a . on the end, so it is ready of the file extension to be appended.
 $ran2 = $ran.".";

 //This assigns the subdirectory you want to save into... make sure it exists!
 $target = "bg_images/";
 //This combines the directory, the random file name, and the extension
 $target = $target . $ran2.$ext; 
 $extensh = $ran2.$ext;
 
 if(move_uploaded_file($_FILES['bg_image']['tmp_name'], $target)) 
 {
 echo "The file has been uploaded as ".$ran2.$ext;
 /*?>header("Refresh: 3; URL=http://localhost/churchofpentecost/adminenglishservicepage.php"); <?php */
 
 if( mysql_query( "UPDATE backgroundimage SET id='1' ") ){mysql_query( "UPDATE backgroundimage SET bgimage='$extensh' " );}
 
 $bg = $ran2.$ext;
 
	 header("location: CSS/css.php");
	 $_SESSION['changebg'] = $bg;
 
 } 
 else
 {
 echo "Sorry, there was a problem uploading your file.";
 }

      }else{ echo "Not a valid image file."; }
    };
	  
	 
	 
	}else{
 if( mysql_query( "UPDATE backgroundimage SET id='1' ") ){mysql_query( "UPDATE backgroundimage SET bgimage='lavender;' " );}
	 header("location: CSS/css2.php");
	 $_SESSION['changebg'] = $bgcolor2;
		}
				
				}elseif(isset($_GET['information'])){
					////////////		THIS PLACE CONTAINS CONTENT FOR INFORMATION MENU		///////////
				menuinfomain();
				echo "Informations";
				}
				elseif(isset($_REQUEST['addnewadmin'])){
					////////////		THIS PLACE IS FOR ADDING NEW ADMINISTRATORS		///////////
				newadmin();
				}
				elseif(isset($_POST['findnewadminid'])){
					////////////		THIS PLACE IS FOR ADDING NEW ADMINISTRATORS		///////////
				newadminid();
				}
				elseif(isset($_POST['createnewadmin'])){
					////////////		THIS PLACE IS FOR ADDING NEW ADMINISTRATORS		///////////
				createnewadminid();
				}else{ ?>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
					

				<table align="center" width="700px"><tr><td>
				
				<?		$sqlbgtxt = mysql_query(" SELECT * FROM extrastoreroom WHERE id = '1' " );
		if(mysql_num_rows($sqlbgtxt)>0){
		while($fetchbgtxt = mysql_fetch_array($sqlbgtxt)){
		$defsubj = $fetchbgtxt['defaultsubj'];
		$defmess = $fetchbgtxt['defaultmess'];
		$subj = $fetchbgtxt['subject'];
		$mess = $fetchbgtxt['message'];
		}
		if($defsubj == "" && $defmess == "" && $subj == "" && $mess == ""){
			echo "<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>";
			}elseif($subj == "" && $mess == "" || $subj != "" && $mess == "" || $mess != "" && $subj == ""){
			echo "<h2><i>$defsubj</i><br /><p>&nbsp;</p>$defmess</h2><p>&nbsp;</p><p>&nbsp;</p>";}else{
			echo "<h2><i>$subj</i><br /><p>&nbsp;</p>$mess</h2><p>&nbsp;</p><p>&nbsp;</p>";
			}
		
		}
		
			/*	if($subj == "" && $mess == "" || $subj != "" && $mess == "" || $mess != "" && $subj == ""){
			echo "<h2><i>$defsubj</i><br /><p>&nbsp;</p>$defmess</h2><p>&nbsp;</p><p>&nbsp;</p>";
			}elseif($defsubj == "" && $defmess == "" || $defsubj != "" && $defmess == "" || $defmess != "" && $defsubj == ""){
			echo "<h2><i>$subj</i><br /><p>&nbsp;</p>$mess</h2><p>&nbsp;</p><p>&nbsp;</p>";}else{
			}*/

		
		?>
		
		</td></tr></table>		
		
				<?	} ?>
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
