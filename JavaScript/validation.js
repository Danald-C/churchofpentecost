/***************************/
//@Author: Adrian "yEnS" Mato Gondelle & Ivan Guardado Castro
//@website: www.yensdesign.com
//@email: yensamg@gmail.com
//@license: Feel free to use it, but keep this credits please!					
/***************************/

$(document).ready(function(){
	//global vars
	var form = $("#adminenglishfuncaddmemberform1");
	var fname = $("#firstname");
	var fnameInfo = $("#fninfo");
	var mname = $("#middlename");
	var mnameInfo = $("#mninfo");
	var lname = $("#lastname");
	var lnameInfo = $("#lninfo");
	
	//On blur
	fname.blur(validateFirstname);
	mname.blur(validateMiddlename);
	lname.blur(validateLastname);
	//On key press
	fname.blur(validateFirstname);
	mname.blur(validateMiddlename);
	lname.blur(validateLastname);
	//On Submitting
	form.submit(function(){
		if(validateFirstname() & validateMiddlename() & validateLastname())
			return true
		else
			return false;
	});
	
	
	function validateFirstname(){
		//if it's NOT valid
		if(fname.val().length < 4){
			fname.addClass("error");
			fnameInfo.text("Firstname-Not empty or less than 3 letters!");
			fnameInfo.addClass("error");
			return false;
		}
		//if it's valid
		else{
			fname.removeClass("error");
			fnameInfo.text("What's your name?");
			fnameInfo.removeClass("error");
			return true;
		}
	}
	function validateMiddlename(){
		//if it's NOT valid
		if(mname.val().length < 4){
			mname.addClass("error");
			mnameInfo.text("Firstname-Not empty or less than 3 letters!");
			mnameInfo.addClass("error");
			return false;
		}
		//if it's valid
		else{
			mname.removeClass("error");
			mnameInfo.text("What's your name?");
			mnameInfo.removeClass("error");
			return true;
		}
	}
	function validateLastname(){
		//if it's NOT valid
		if(lname.val().length < 4){
			lname.addClass("error");
			lnameInfo.text("Firstname-Not empty or less than 3 letters!");
			lnameInfo.addClass("error");
			return false;
		}
		//if it's valid
		else{
			lname.removeClass("error");
			lnameInfo.text("What's your name?");
			lnameInfo.removeClass("error");
			return true;
		}
	}
});