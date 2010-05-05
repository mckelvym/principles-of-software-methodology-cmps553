<?php
/**
 * Presentation layer for login page. Shows login form.
 * @author Kevin Suir
 * @date March 1, 2010
 * @package core
 * @requires string $reset_script Link to reset password page.
 * @allows string $email If this variable is set, it will be the value of the "email" field of the form.
 * @allows string $password If this variable is set, it will be the value of the "password" field of the form.
 * @allows string $msg Invalid login message.
 */
?>
<?php 
/**
 * Include header file.
 */
include_once('header.php'); 
?>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" accept-charset="UTF-8">
  <table class="tbl_std">
  <thead>
	<tr>
	  <td colspan="2">Login to the community</td>
	</tr>
  </thead>
  <tbody>
	<tr>
	  <td>E-mail:</td>
	  <td>
		<input type="text" name="email" maxlength="100" size="30" 
		  value="<?=$email?>" />
	  </td>
	</tr>
	<tr>
	  <td>Password:</td>
	  <td>
		<input type="password" name="password" maxlength="50" size="30" 
		  value="<?=$password?>" />
	  </td>
	</tr>
	<tr>
	  <td colspan="2" align="center">
		<input type="submit" name="submit" value="Login" />
	  </td>
	</tr>
	<?php if(!empty($msg)) { ?>
	<tr>
	  <td colspan="2" style="color:Red;"><?=$msg?></td>
	</tr>
	<?php } ?>
  </tbody>
  </table>
  <input type="hidden" name="return" value="<?=$return?>" />
</form>
<br /><br />
<div style="text-align: center;margin: 0 auto 0 -120px;">
  <a href="<?=$reset_script.'?m=forgot'?>">Forgot your password?</a>
  | <a href="<?=$register_script?>">Register</a>
</div>
<?php 
/**
 * Include footer file.
 */
include_once('footer.php'); 
?>