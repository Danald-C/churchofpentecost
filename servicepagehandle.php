<?php
session_start();
?>
<? if(!isset($_SESSION['correctname'])){ header("location: home.php"); }else{ $servicepage = $_POST['servicepage']; if($servicepage == "englishservice"){ header("location: adminenglishservice.php"); }elseif($servicepage == "akanservice"){ header("location: adminakanservice.php"); }else{header("location: home.php");} }?>