<?php
	function validateFirstname($fname){
		//if it's NOT valid
		if(strlen($fname) < 4)
			return false;
		//if it's valid
		else
			return true;
	}
	function validateEmail($email){
		return ereg("^[a-zA-Z0-9]+[a-zA-Z0-9_-]+@[a-zA-Z0-9]+[a-zA-Z0-9.-]+[a-zA-Z0-9]+.[a-z]{2,4}$", $email);
	}
	function validatePasswords($pass1, $pass2) {
		//if DOESN'T MATCH
		if(strpos($pass1, ' ') !== false)
			return false;
		//if are valid
		return $pass1 == $pass2 && strlen($pass1) > 5;
	}
	function validateLastname($lname){
		//if it's NOT valid
		if(strlen($lname) < 5)
			return false;
		//if it's valid
		else
			return true;
	}
		function validateMiddlename($mname){
		//if it's NOT valid
		if(strlen($mname) < 5)
			return false;
		//if it's valid
		else
			return true;
	}
?>