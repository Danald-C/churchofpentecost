<?php
session_start();
?>
<?
include('connection.php');
	$name = $_POST['name'];
	$pass = $_POST['pass'];
if(!isset($_REQUEST['Submit'])){
	header("location: home.php");
	}else{
		$query1 = mysql_query(" SELECT username FROM adminlogin WHERE username = '$name'");
		$query2 = mysql_query(" SELECT * FROM adminlogin WHERE username = '$name' AND password = '$pass'");
		if($name == "" || $pass == ""){
				header("location: index.php");
				}elseif(!mysql_num_rows($query1)>0){
				header("location: unexistinguser.php");
				$_SESSION['unexuser'] = $name;
				}elseif(!mysql_num_rows($query2)>0){
					header("location: incorrectpass.php");
					}else{
					header("location: home.php");
					$_SESSION['loginname'] = $name;
					$_SESSION['loginpass'] = $pass;
					unset($_SESSION['unexuser']);
					}
		}
?>