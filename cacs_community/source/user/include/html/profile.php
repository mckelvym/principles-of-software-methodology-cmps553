<?
/**
 * HTML for user profile page
 * Date: Apr 5, 2010
 * @author Mark McKelvy
 * @require string $error If set, this variable's value will be displayed instead of anything else.
 * @require array $user_data Array containing user data with at least the following keys
 * 	'firstname'
 * 	'lastname'
 * 	'show_email'
 * 	'email'
 * 	'type'
 * 	'status'
 * 	'authority'
 * 	'helpfulness'
 * 	'num_posts'
 * 	'last_login'
 * 	'creation_date'
 */
?>

<?php include HEADER_PATH ?>

<?php if (isset($error)) { ?>
	<h1>Error</h1>
	<p><?=$error?></p>
<?php } else { ?>
<table class="tbl_std" rules="all">
	<thead>
		<tr>
			<th colspan=2><b><?=$user_data['firstname']." ".$user_data['lastname']?></b></th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>Email:</td>
			<td><?=($user_data['show_email'])? $user_data['email'] : "Not shown"?></td>
		</tr>
		<tr>
			<td>Type:</td>
			<td>
				<?=$user_data['type']?>
			</td>
		</tr>
		<tr>
			<td>Status:</td>
			<td>
				<?=$user_data['status']?>
			</td>
		</tr>
		<tr>
			<td>Authority:</td>
			<td>
				<?=$user_data['authority']?>
			</td>
		</tr>
		<tr>
			<td>Helpfulness:</td>
			<td>
				<?=$user_data['helpfulness']?>
			</td>
		</tr>
		<tr>
			<td>Posts:</td>
			<td>
				<?=$user_data['num_posts']?>
			</td>
		</tr>
		<tr>
			<td>Last Login:</td>
			<td>
				<?=$user_data['last_login']?>
			</td>
		</tr>
		<tr>
			<td>Date Registered:</td>
			<td>
				<?=$user_data['creation_date']?>
			</td>
		</tr>
	</tbody>
</table>
<?php } ?>

<?php include FOOTER_PATH ?>