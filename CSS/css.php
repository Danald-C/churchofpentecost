<?php
header("Content-type: text/css; charset: UTF-8");

session_start();
require_once("../connection.php");

$adminsession = "formenu";
header("Refresh: 0.1; URL=http://localhost/churchofpentecost/adminenglishservicepage.php?adminsess=".$adminsession);

$brandColor="#F66;";

/*?>$bg = $_SESSION['changebg'];<?php */

$sql = mysql_query(" SELECT * FROM backgroundimage WHERE id = '1' ");
while($fetch = mysql_fetch_array($sql)){
		$bg = $fetch['bgimage'];
	}


?>

body {
background-image:url(<? echo "../bg_images/$bg"; ?>);
background-repeat: no-repeat;
background-attachment: fixed;
}