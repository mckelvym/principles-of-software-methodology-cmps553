<?php
/**
 * This page is for displaying a form to the user allowing them to input their confirmation code 
 * 	(hash) so that their user statas may be updated. On form submit, this page redirects to the 
 * 	register.php page.
 * @author Mark McKelvy
 * @date Mar 4, 2010
 * @package registration
 * @require string $register_status This is the heading text to display to the user, such as "Error"
 * 	or "Success"
 * @require string $page_body This is the body text to the display to the user such as further 
 * 	instructions on what will happen.
 * @return This will submit form information via GET with the following names:
 * 	- h This is the hash the user has submitted.
 * 	- m This is the mode that the registration page should use.
 */ 
?>
<?php include_once('header.php'); ?>
<table class=tbl_std>
<thead class=tbl_std>
	<tr class=tbl_std>
		<td  class=tbl_std colspan=2>Confirm Registration</td>
	</tr>
</thead>
<tbody class=tbl_std>
<form action="register.php?m=confirm" method="get" accept-charset="UTF-8">
	<tr class=tbl_std>
		<td  class=tbl_std>
			Confirmation Code*:
		</td>
		<td  class=tbl_std>
			<input name="h" maxlength="40" size="40" id="" type="text" value="" >
			<input name="m" type="hidden" value="confirm" >
		</td>
	</tr>

	<tr class=tbl_std>
		<td align=center class=tbl_std colspan=2>
			<input name="formsubmit"  id="" type="submit" value="Confirm" >
		</td>
	</tr>
</form>
</tbody>
</table>
<?php include_once('footer.php'); ?>