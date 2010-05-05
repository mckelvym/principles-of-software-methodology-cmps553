<?php
/**
 * Page to register new user accounts into the system, as well as confirm newly registered accounts.
 *
 * @author Mark McKelvy
 * @date Mar 4, 2010
 * @package registration
 * @require $db dbinfo object, initialized.
 * @require $home_script Link to the home page.
 * @require $reset_script Link to reset password page.
 * @require $login_script Link to login.
 * @require $site_title The name of this website.
 * @post firstname Firstname of user registering.
 * @post lastname Lastname of user registering.
 * @post email E-mail address of user registering.
 * @post password The password the user has chosen.
 * @post password2 As a check for 'password'.
 * @post type The user type chosen by the user.
 * @post alt_email Alternate contact email address for the user.
 * @post show_email Show email preference.
 * @post notify Notification by email preference.
 * @get m Current mode the script should use. "register", "confirm", "confirmform", as well
 * 	as the empty string are valid.
 * @get h Confirmation hash code submitted by the user (which the system has sent to the user).
 */

//Standard page opening
$page_title = "Register";
/**
 * Include common functionality
 */
if (defined(INCLUDE_PATH))
	include_once (INCLUDE_PATH."common.php");
else
	include_once ("include/common.php");

if (loggedIn($db))
{
	echo loggedIn($db) . isset ($_SESSION) . isset ($_SESSION['ID']);
	redirect(HOME_LINK);
}	
	
$firstname = post("firstname");
$lastname = post("lastname");
$email = strtolower(post("email"));
$password1 = post("password");
$password2 = post("password2");
$status = "NeedConfirm";
list($confirm_salt, $hash) = generateHash($email);
$last_login = "";
$type = post("type");
$authority = "None";
$alt_email = post("alt_email");
$phone = post("phone");
$aliases = "";
$helpfulness = 0;
$num_posts = 0;
$show_email = post("show_email");
$notify = post("notify");

$type_options = array(
	'Student' => 'Student',
	'Faculty' => 'Faculty',
	'Other' => 'Other'
);

$show_email_options = array(
	'1' => 'Yes',
	'0' => 'No',
);

$notify_options = array(
	'1' => 'Yes',
	'0' => 'No',
);
	
$mode = get("m");
if ($mode == "register")
{
	$i = 0;
	$errors = array();
	if (!validEmail($email))
	{
		$errors[$i++] = "Valid e-mail required.";
	}
	if (empty($firstname))
	{
		$errors[$i++] = "Firstname required.";
	}
	if (empty($lastname))	
	{
		$errors[$i++] = "Lastname required.";
	}
	if (empty($password1) || empty($password2))
	{
		$errors[$i++] = "Password required.";
	}
	else if ($password1 != $password2)
	{
		$errors[$i++] = "Passwords must match.";
	}
	if (!empty($alt_email) && !validEmail($alt_email))
	{
		$errors[$i++] = "Alternate e-mail not valid.";
	}
	if (!empty($phone) && !validPhone($phone))
	{
		$errors[$i++] = "Phone number not valid.";
	}
	if (!empty($email) && usernameExists($db, $email))
	{
		$errors[$i++] = "This user already exists. Try another e-mail address.";
	}
	
	if (count($errors) > 0)
	{
		if (!defined("TEST"))
			include_once("include/html/register-form.php"); 
	}
	else
	{
		list($salt, $password) = generateHash($password1);
		
		$user_data = array(
			'firstname' => $firstname, 
			'lastname' => $lastname, 
			'email' => $email, 
			'password' => $password, 
			'status' => $status, 
			'hash' => $hash, 
			'salt' => $salt, 
			'type' => $type, 
			'authority' => $authority, 
			'alt_email' => $alt_email, 
			'phone' => $phone, 
			'aliases' => $aliases, 
			'helpfulness' => $helpfulness, 
			'num_posts' => $num_posts, 
			'show_email' => $show_email, 
			'notify' => $notify);
		
		if (addUserData($db, $user_data))
		{
			global $site_title;
			$reset_script = basename(RESET_LINK);
			$login_script = basename(LOGIN_LINK);
			
			$confirm_lnk = current_script(true) . "?m=confirm&h=" . $hash;
			$confirm_lnk2 = current_script(true) . "?m=confirmform";
			$reset_lnk = site_url() . dirname($_SERVER["SCRIPT_NAME"]) . "/" . $reset_script;
			$login_lnk = site_url() . dirname($_SERVER["SCRIPT_NAME"]) . "/" . $login_script;
			$href_reset_lnk = href(site_url() . dirname($_SERVER["SCRIPT_NAME"]) . "/" . $reset_script, "here");
			$href_login_lnk = href(site_url() . dirname($_SERVER["SCRIPT_NAME"]) . "/" . $login_script 
				. "?email=" . $email, "login");
			$email_body = <<<HD
Congratulations $firstname, you have successfully registered at the '$site_title'.
			
To confirm your account, please click on the following link:
			
	$confirm_lnk
	
You may also visit the following page and enter the confirmation code:

	$confirm_lnk2
	Code: $hash
			
Your login credentials are:
Username: $email
Password: $password1

You may use the following link to login to the site:

	$login_lnk
	
Please note that your password is stored on our site in 
encrypted form, and that if you forget it you must use 
the following page to reset it:

	$reset_lnk
	
Thank you.
HD;
			$page_body = <<<HD
			Congratulations $firstname, you have successfully registered at the '$site_title'. 
			Soon, you will receive an email at $email with a confirmation link that you can
			use to confirm your address is correct and begin logging into the site. Please note
			that your email will contain your password in plain text (unencrypted), but it will
			be stored on our server in encrypted form. If you forget your password you will have 
			to request a new one using the link on the login page (or clicking $href_reset_lnk).
			<br/><br/>
			Note that you may $href_login_lnk immediately with the email address and password you've
			provided.
			<br/><br/>
			This information will be included in the email.
HD;

			$register_status = "Success";
			if (!mail($email, "Registration at $site_title", $email_body))
			{
				$page_body = <<<HD
			Registration was successful, but an email could not be sent to you. Please contact
			the administrator of this site for help with the email address you used to register 
			($email) to finalize your registration.
HD;
				$register_status = "Partial Success";
			}
						
			if (!defined("TEST"))
				include_once("include/html/register-status.php");
		}
		else
		{
			$errors[0] = "Registration failed for some unknown reason. Please contact the " . 
				"administrator of this site for help. (Note: A screenshot of this page would be " .
				"helpful)";
			if (!defined("TEST"))
				include_once("include/html/register-form.php"); 
		}
	}
}
else if ($mode == "confirm")
{
	$hash = get("h");
	if (confirmUser($db, $hash))
	{
		$register_status = "Success";
		
		$login_script = basename(LOGIN_LINK);
		$login_lnk = href(site_url() . dirname($_SERVER["SCRIPT_NAME"]) . "/" . $login_script, "login page");
		$page_body = <<<HD
Congratulations, your account has been confirmed. Please proceed to the $login_lnk to continue.
HD;
	}
	else
	{
		$register_status = "Error";
		$page_body = <<<HD
There has been an error in confirming your account. Please contact the site administrator with
your username and the link (or code) you used to reach this page for more assistance.
HD;
	}
	if (!defined("TEST"))
		include_once("include/html/register-status.php");
}
else if ($mode == "confirmform")
{
	if (!defined("TEST"))
		include_once("include/html/register-confirm-form.php");
	else
		$confirmform = true;
}
else
{
	if (!defined("TEST"))
		include_once("include/html/register-form.php"); 
}
?>