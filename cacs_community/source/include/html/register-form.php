<?php
/**
 * This page is for allowing new users to register to the website. It displays an account registration
 * 	form to the user. 
 * @author Mark McKelvy
 * @date Mar 4, 2010
 * @package registration
 * @require array errors If errors were present when this page submitted a form, then this variable
 * 	is expected to contain strings describing the errors. This variable may be unset.
 * @require string $email If this variable is set, it will be the value of the "email" field of the form.
 * @require string $password1 If this variable is set, it will be the value of the "password1" field of the form.
 * @require string $password2 If this variable is set, it will be the value of the "password2" field of the form.
 * @require string $firstname If this variable is set, it will be the value of the "firstname" field of the form.
 * @require string $lastname If this variable is set, it will be the value of the "lastname" field of the form.
 * @require array $type_options This variable is expected to be set and contain an array of strings
 * 	for the type of user accounts that the user may choose. Currently "Student", "Faculty", or "Other".
 * @require string $type If this variable is set, it will be the default selected value of the 
 * 	"type" dropdown menu of the form.
 * @require string $alt_email If this variable is set, it will be the value of the "alt_email" field of the form.
 * @require string $phone If this variable is set, it will be the value of the "phone" field of the form.
 * @require array $show_email_options This variable is expected to be set and contain an array of strings
 * 	for the different options with respect to showing email address. Currently "Yes" or "No"
 * @require string $show_email If this variable is set, it will be the default selected value of the 
 * 	"show_email" dropdown menu of the form.
 * @require array $notify_options This variable is expected to be set and contain an array of strings
 * 	for the different options with respect to email notification. Currently "Yes" or "No"
 * @require string $notify If this variable is set, it will be the default selected value of the 
 * 	"notify" dropdown menu of the form.
 * @return This will submit form information via POST with the following names:
 * 	- email
 * 	- password
 * 	- password2
 * 	- firstname
 * 	- lastname
 * 	- type
 * 	- alt_email
 * 	- phone
 * 	- show_email
 * 	- notify
 */ 
?>
<?php include_once(HTML_PATH.'header.php'); ?>
<?php if (isset($errors)) { ?>
Errors detected:
<ul>
	<?php foreach ($errors as $error) { ?>
	<li><?=$error?></li>
	<?php } ?>
</ul>
<?php } ?>
<table class="tbl_std">
<thead class="tbl_std">
	<tr class="tbl_std">
		<td  class="tbl_std" colspan=2>Register</td>
	</tr>
</thead>
<tbody class="tbl_std">
<form action="register.php?m=register" method="post" accept-charset="UTF-8">
	<tr class="tbl_std">
		<td  class="tbl_std">
			E-mail (this will be your login ID)*:
		</td>
		<td  class="tbl_std">
			<input name="email" maxlength="100" size="30" id="" type="text" value="<?=$email?>" >
		</td>
	</tr>

	<tr class="tbl_std">
		<td  class="tbl_std">
			Password*:
		</td>
		<td  class="tbl_std">
			<input name="password" maxlength="50" size="30" id="" type="password" value="<?=$password1?>" >
		</td>
	</tr>
	
	<tr class="tbl_std">
		<td  class="tbl_std">
			Password Confirm*:
		</td>
		<td  class="tbl_std">
			<input name="password2" maxlength="50" size="30" id="" type="password" value="<?=$password2?>" >
		</td>
	</tr>
	
	<tr class="tbl_std">
		<td  class="tbl_std">
			First name*:
		</td>
		<td  class="tbl_std">
			<input name="firstname" maxlength="50" size="30" id="" type="text" value="<?=$firstname?>" >
		</td>
	</tr>

	<tr class="tbl_std">
		<td  class="tbl_std">
			Last name*:
		</td>
		<td  class="tbl_std">
			<input name="lastname" maxlength="50" size="30" id="" type="text" value="<?=$lastname?>" >
		</td>
	</tr>
	
	<tr class="tbl_std">
		<td  class="tbl_std">
			Classification:
		</td>
		<td  class="tbl_std">
			<select name="type">
				<?php foreach ($type_options as $key => $val) { ?>
				<option <?=($key == $type)? "selected=yes" : "" ?> value="<?=$key?>"><?=$val?></option>
				<?php } ?>
			</select>
		</td>
	</tr>

	<tr class="tbl_std">
		<td  class="tbl_std">
			Alternate E-mail:
		</td>
		<td  class="tbl_std">
			<input name="alt_email" maxlength="100" size="30" id="" type="text" value="<?=$alt_email?>" >
		</td>
	</tr>
	
	<tr class="tbl_std">
		<td  class="tbl_std">
			Phone #:
		</td>
		<td  class="tbl_std">
			<input name="phone" maxlength="15" size="15" id="" type="text" value="<?=$phone?>" >
		</td>
	</tr>
	
	<tr class="tbl_std">
		<td  class="tbl_std">
			Show e-mail to others:
		</td>
		<td  class="tbl_std">
			<select name="show_email">
				<?php foreach ($show_email_options as $key => $val) { ?>
				<option <?=($key == $show_email)? "selected=yes" : "" ?> value="<?=$key?>"><?=$val?></option>
				<?php } ?>				 
			</select>
		</td>
	</tr>
	
	<tr class="tbl_std">
		<td  class="tbl_std">
			Notify by e-mail of new posts:
		</td>
		<td  class="tbl_std">
			<select name="notify">
				<?php foreach ($notify_options as $key => $val) { ?>
				<option <?=($key == $notify)? "selected=yes" : "" ?> value="<?=$key?>"><?=$val?></option>
				<?php } ?>	
			</select>
		</td>
	</tr>
	
	<tr class="tbl_std">
		<td align=center class="tbl_std" colspan=2>
			<input name="formsubmit"  id="" type="submit" value="Register" >
		</td>
	</tr>
</form>
</tbody>
</table>
<?php include_once(HTML_PATH.'footer.php'); ?>
