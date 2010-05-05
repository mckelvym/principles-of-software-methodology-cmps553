<?php
/**
 * Page for user to change password, or ask for a forgotten password to be reset.
 * @author Kevin Suir
 * @date March 1, 2010
 * @package core
 * @require dbinfo $db dbinfo object, initialized.
 * @require string $home_script Link to the home page.
 * @require string $login_script Link to login page.
 * @require string $site_title The name of this website.
 * @post email The email address submitted by the user.
 * @post old_password The old password submitted by the user.
 * @post new_password1 The new password submitted by the user.
 * @post new_password2 The new password confirmation submitted by the user.
 * @get m The mode the page should act in. "change" signifies a user wishes to change an old password.
 * "forgot" signifies a user needs a forgotten password to be reset.
 * @get h A hash representing the email address of the user. If valid, then the change request is coming
 * from an email sent to a user requesting a forgotten password reset.
 * @get confirm If true then the form has been submitted and needs to be processed. Otherwise this is 
 * the first page load.
 */
 
$page_title = "Reset Password";

/**
 * Include common functionality
 */
include_once ("include/common.php");

$mode = get("m");
if ($mode == "change") {
  $i = 0;
  $errors = array();
  $email = "";
  $old_password = "";
  $form_action = "reset.php?m=change&confirm=true";
  $email_hash = get("h");
  if(!empty($email_hash)) {
	$form_action = $form_action . "&h=" . $email_hash;
	$email = getUserByHash($db,$email_hash);
	if(empty($email)) {
	  $errors[$i++] = "Invalid hash.";
	}
  } else {
	if(getUserID($db)!=null) 
	  $email = getUsername($db,getUserID($db));
	$old_password = post("old_password");
  }
  
  $new_password1 = post("new_password1");
  $new_password2 = post("new_password2"); 
  
  $confirm = get("confirm");
  if ($confirm == "true") {
	if(empty($email_hash)) {
	  if (empty($old_password)) {
		$errors[$i++] = "Old password required.";
	  }
	  if (!checkPassword($db,$email,$old_password)) {
		$errors[$i++] = "Old password incorrect.";
	  }
	}
	if (empty($new_password1) || empty($new_password2)) {
	  $errors[$i++] = "New password required.";
	}
	else if ($new_password1 != $new_password2) {
	  $errors[$i++] = "Passwords must match.";
	}
	
	if (count($errors) == 0) {
	  list($salt, $password) = generateHash($new_password1);
	  
	  if(updateUserPassword($db,$email,$salt,$password)) {
		$msg = "Your password has been successfully changed.";
		setHash($db,$email,"");
	  }
	  else {
		$errors[0] = "The reset process failed for some unknown reason. Please contact the " . 
		  "administrator of this site for help. (Note: A screenshot of this page would be " .
		  "helpful.)";
	  }
	}
  }
	
	/**
	 * Include presentation layer.
	 */
  include_once("include/html/reset-change.php");
}
else if ($mode == "forgot") {  
  $email = post("email");
  
  $confirm = get("confirm");
  if ($confirm == "true") {
	$errors = array();
	if (!validEmail($email)) {
	  $errors[0] = "Valid e-mail required.";
	}
	else if(!usernameExists($db,$email)) {
	  $errors[0] = "Invalid e-mail address: User not registered.";
	}
	else {
	  list($confirm_salt, $hash) = generateHash($email);
	  if(setHash($db,$email,$hash)) {
		$change_lnk = current_script(true) . "?m=change&h=" . $hash;
		$login_lnk = site_url() . dirname($_SERVER["SCRIPT_NAME"]) . "/" . $login_script;
		$email_body = <<<HD
		A request has been made to reset the password associated with this e-mail address.
			
		To change your password, please click on the following link:
			  
		  $change_lnk

		You may use the following link to login to the site:

		  $login_lnk
		  
		Please note that your password is stored on our site in 
		encrypted form. If you did not request this change, please contact the administrator
		of the site.
		  
		Thank you.
HD;
		$page_body = <<<HD
		Your request has been successfully processed. You will receive an email shortly 
		with instructions on how to change your password.
HD;

		if (!mail($email, "Password change for $site_title", $email_body)) {
		  $page_body = <<<HD
		  Your request was successful, but an email could not be sent to you. Please contact
		  the administrator of this site for help, using the email address you registered with.
HD;
		}
	  }
	  else
	  {
		$page_body = <<<HD
		  There was an error in the process of resetting your password. Please contact
		  the administrator of this site for help, using the email address you registered with.
HD;
	  }
	}   
  }
	/**
	 * Include presentation layer.
	 */
  include_once("include/html/reset-forgot.php");
} 
else {
	/**
	 * Include presentation layer.
	 */
  include_once("include/html/reset-forgot.php");
}
?>
