<?php
/**
 * Presentation layer for forgotten password functionality of reset page. Shows form with email
 * address input.
 * @author Kevin Suir
 * @date March 1, 2010
 * @package core
 * @requires string $page_body If non-empty, this is the success message after sending an 
 * email to the user.
 * @allows array errors If errors were present when this page submitted a form, then this variable
 * 	is expected to contain strings describing the errors.
 * @allows string $email If this variable is set, it will be the value of the "email" field of the form.
 */
?>
<?php 
/**
 * Include header file.
 */
include_once('header.php'); 
?>
<?php if (isset($page_body)) { ?>
  <?=$page_body?>
  <br /><a href="login.php">Return to login page</a>
<?php } else { ?>
  <?php if (!empty($errors)) { ?>
  Errors detected:
  <ul>
	<?php foreach ($errors as $error) { ?>
	<li><?=$error?></li>
	<?php } ?>
  </ul>
  <?php } ?>
  <form action="reset.php?m=forgot&confirm=true" method="post" accept-charset="UTF-8">
  <table class="tbl_std">
  <thead>
	<tr>
	  <td colspan="2">Reset password</td>
	</tr>
  </thead>
  <tbody>
	<tr>
	  <td>Email:</td>
	  <td>
		<input type="text" name="email" maxlength="100" size="30" 
		  value="<?=(isset($email))? $email : '' ?>" />
	  </td>
	</tr>
	<tr>
	  <td colspan="2" align="center">
		<input type="submit" name="submit" value="Reset password" />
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