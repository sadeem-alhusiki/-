<?php
$conn=mysqli_connect("localhost","root","");
if ($conn==true) {
	mysqli_select_db($conn,"project");
//	echo "ok";
	mysqli_query($conn,"set character_set_server='utf8'");
	mysqli_query($conn,"set_names'utf8'");
}
?>