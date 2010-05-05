<?
/**
 * This page displays all the currently set session variables to the screen.
 * 
 * @author Charles LeDoux
 * @date Feb 28, 2010
 * @package development
 */

session_start();
//include_once("include/common.php");
?>

<?php
/*
 * DATA SECTION
 */

?>


<?php
/*
 * BUSINESS SECTION
 */

?>


<?php
/*
 * PRESENTATION SECTION
 */

//Display HTML
//include_once('include/html/session.php');

echo "Key => Value <br />";
foreach($_SESSION as $key=>$value){

	echo "$key => $value <br />";

}

?>