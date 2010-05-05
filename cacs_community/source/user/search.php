<?
/**
 * Page to search for a user.
 * @author Charles LeDoux
 * @date Feb 27, 2010
 * @package core
 */

//Standard page opening
$site_title="User Search";
/**
 * Include common functionality
 */
include_once('include/user-common.php');
?>

<?php
/*
 * DATA SECTION
 */

//Get GET and POST variables
$search=get('search');
$first = get('first');
$last = get('last');
$email = get('email');

// Convert to boolean
$first = $first == 'checked';
$last = $last == 'checked';
$email = $email == 'checked';

//Get full script path
$script_path=current_script(true);
if($search != ""){
	$script_path = $script_path."?search=$search";
}

if($search != "") {
	$search_parameters = 0;
	if ($first)
		$search_parameters = ($search_parameters | SEARCH_FIRST);
	if ($last)
		$search_parameters = ($search_parameters | SEARCH_LAST);
	if ($email)
		$search_parameters = ($search_parameters | SEARCH_EMAIL);
	$user_data=searchUser($db, $search, $first, $last, $email);
}
else {
	$user_data = false;
}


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
/**
 * Display HTML.
 */
include_once HTML_PATH.'search.php';
?>