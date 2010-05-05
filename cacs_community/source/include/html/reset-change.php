<?php
/**
 * Presentation layer for change password functionality of reset page. Shows form with old
 * password, new password, and new password confirmation.
 * @author Kevin Suir
 * @date March 1, 2010
 * @package core
 * @requires string $login_script Link to login page.
 * @requires string $form_action Action that form should perform on submit. Set by business logic.
 * @requires string $email_hash The hash appended to a "change forgotten password" email link.
 * Set by business logic. If empty, old password must be input by user.
 * @allows string $msg Success confirmation message.
 * @allows array errors If errors were present when this page submitted a form, then this variable
 * 	is expected to contain strings describing the errors.
 * @allows string $email If this variable is set, it will be the value of the "email" field of the form.
 * @allows string $old_password If this variable is set, it will be the value of the "old_password" 
 * field of the form. May be empty if user is resetting forgotten password.
 * @allows string $new_password1 If this variable is set, it will be the value of the "new_password1" 
 * field of the form. 
 * @allows string $new_password2 If this variable is set, it will be the value of the "new_password2" 
 * field of the form. This is used to confirm the new password.
 */
?>
<?php 
/**
 * Include header file.
 */
include_once('header.php'); 
?>
<?php if (isset($msg)) { ?>
  <?=$msg?>
  <br /><a href="<?=$login_script?>">Login</a>
<?php } else { ?>
  <?php if (!empty($errors)) { ?>
  Errors detected:
  <ul>
	<?php foreach ($errors as $error) { ?>
	<li><?=$error?></li>
	<?php } ?>
  </ul>
  <?php } ?>
  <form action="<?=$form_action?>" method="post" accept-charset="UTF-8">
  <table class="tbl_std">
  <thead>
	<tr>
	  <td colspan="2">Change password</td>
	</tr>
  </thead>
  <tbody>
	<tr>
	  <td>Email:</td>
	  <td><?=$email?></td>
	</tr>
	<?php if(empty($email_hash)) { ?>
	<tr>
	  <td>Old Password:</td>
	  <td>
		  <input type="password" name="old_password" maxlength="50" size="30" 
			value="<?=$old_password?>" /></td>
	</tr>
	<?php } ?>
	<tr>
	  <td>New Password:</td>
	  <td>
		  <input type="password" name="new_password1" maxlength="50" size="30" 
			value="<?=$new_password1?>" /></td>
	</tr>
	<tr>
	  <td>Confirm New Password:</td>
	  <td>
		  <input type="password" name="new_password2" maxlength="50" size="30" 
			value="<?=$new_password2?>" /></td>
	</tr>
	<tr>
	  <td colspan="2" align="center">
		<input type="submit" name="submit" value="Change password" />
	  </td>
	</tr>
  </tbody>
  </table>  
  </form>
<?php } ?>
<?php 
/**
 * Include footer file.
 */
include_once('footer.php'); 
?>