<?php
/**
 * Page for user to login to access account, contribute to site, etc.
 * @author Kevin Suir
 * @date March 1, 2010
 * @package core
 * @require dbinfo $db dbinfo object, initialized.
 * @require string $home_script Link to the home page.
 * @require string $login_script Link to login page.
 * @post email The email address submitted by the user.
 * @post password The password submitted by the user.
 * @get dologin Presence signifies a login attempt has been commited and needs to be checked.
 * Absence signifies that this is either the first page load, or that an error occurred in login
 * form processing.
 * @allows login_message Session variable which contains error login message.
 * @allows $return URL of page to return to after successful login
 */
 
$page_title = "Login";

/**
 * Include common functionality
 */
include_once ("include/common.php");

$return = request("return");
if(empty($return)) 
{
	$return = getReturnToPage();
	if (!empty($return))
		unsetReturnToPage();
	else
		$return = $home_script;
} 
else 
{
	foreach($_GET as $key => $val) {
		if($key != 'return')
			$return = $return.'&'.$key.'='.$val;
	}
}

if (loggedIn($db))
	redirect($return);

$email = strtolower(post("email"));
$password = post("password");

// display login form
if (!($_SERVER['REQUEST_METHOD'] == "POST"))
{
	$msg = sessionGet("login_message");
	if (!empty ($msg))
	{
		sessionSet("login_message","");
	}
	
	/**
	 * Include presentation layer.
	 */
	$email = get("email");
	include_once("include/html/login.php");
}
// process login
else
{
	$success = login($db, $email, $password);
  
	if($success == true) {
		updateLastLogin($db,$email);
		redirect($return);
	} else {
		sessionSet("login_message","Invalid login. Please try again.");
		redirect($login_script."?return=".$return);
	}
}
?>


