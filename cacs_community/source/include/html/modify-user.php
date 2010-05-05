<?
/**
 * Html for page to modify user's account.
 * @author Charles LeDoux
 * @date Feb 26, 2010
 * @require boolean $valid boolean value indicating if the user is valid
 * @require array $user_data array containing the current data for the user modifying.
 * @require boolean $update_success indicates if there was a successful update
 * @require boolean $update_fail indicates if there was a failed update
 * @require string $script_name the name of the currently executing script
 * @require string $authority the authority of the current user
 * @require string $message any messages to display.  Empty string if none.
 * @allows string $caller Script this page was called from.  Will redirect back
 * to it after update.
 * @allows bool $wasUpdated If this variable is set, indicates success or failure
 * of user update
 * @package user
 */
?>


<?php 
/**
 * Site's header
 */
include_once 'header.php';

if($valid) {
?>

<!--Display Javascript alert messages on update -->
<? if(isset($wasUpdated)){
   if($wasUpdated) { ?>
}
<script type="text/javascript">
	alert("Update succeeded");
	<? if($caller != ""){ ?>
	window.location = "<?=$caller?>";
	<? } ?>
</script>
<? } else { ?>
<script type="text/javascript">
	alert("Update failed");
</script>
<? } }?>

<form action="<?=$script_name?>" method="POST">
<table class="tbl_std" rules="all">
	<thead>
		<tr>
			<th><b><?=$user_data['firstname']." ".$user_data['lastname']?></b></th>
			<!-- TODO Add link to user's profile -->
			<th><a href="index.php">Profile</a></th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>Email:</td>
			<td><?=$user_data['email']?></td>
		</tr>
		<tr>
			<td>Type:</td>
			<td>
			<!-- Allow this option to be changed if the user has proper privledges -->
			<?if($authority=='Moderator' || $authority=='SuperMod'){?>
					<select name="type">
						<option <?if($user_data['type']=="Student"){?>selected="selected"<?}?> >
							Student
						</option>
						<option <?if($user_data['type']=="Faculty"){?>selected="selected"<?}?> >
							Faculty
						</option>
						<option <?if($user_data['type']=="Other"){?>selected="selected"<?}?> >
							Other
						</option>
					</select>
			<?} else { ?>
				<?=$user_data['type']?>
			<? } ?>
			</td>
		</tr>
		<tr>
			<td>Status:</td>
			<td>
			<!-- Allow this option to be changed if the user has proper privledges -->
			<?if($authority=='Moderator' || $authority=='SuperMod'){?>
					<select name="status">
						<option <?if($user_data['status']=="Banned"){?>selected="selected"<?}?> >
							Banned
						</option>
						<option <?if($user_data['status']=="NeedConfirm"){?>selected="selected"<?}?> >
							Email Unconfirmed
						</option>
						<option <?if($user_data['status']=="Registered"){?>selected="selected"<?}?> >
							Need Mod Approval
						</option>
						<option <?if($user_data['status']=="Approved"){?>selected="selected"<?}?> >
							Approved
						</option>
					</select>
			<?} else { ?>
				<?=$user_data['status']?>
			<? } ?>
			</td>
		</tr>
		<tr>
			<td>Authority:</td>
			<td>
			<!-- Allow this option to be changed if the user has proper privledges -->
			<?if($authority=='SuperMod'){?>
					<select name="authority">
						<option <?if($user_data['authority']=="None"){?>selected="selected"<?}?> >
							None
						</option>
						<option <?if($user_data['authority']=="Moderator"){?>selected="selected"<?}?> >
							Moderator
						</option>
						<option <?if($user_data['authority']=="SuperMod"){?>selected="selected"<?}?> >
							SuperMod
						</option>
					</select>
			<?} else { ?>
			<?=$user_data['authority']?>
			<? } ?>
			</td>
		</tr>
		<tr>
			<td>Helpfulness:</td>
			<td><?=$user_data['helpfulness']?></td>
		</tr>
		<tr>
			<td>Posts:</td>
			<td><?=$user_data['num_posts']?></td>
		</tr>
		<tr>
			<td>Last Login:</td>
			<td><?=$user_data['last_login']?></td>
		</tr>
		<tr>
			<td>Date Registered:</td>
			<td><?=$user_data['creation_date']?></td>
		</tr>
		<?if($authority=='Moderator' || $authority=='SuperMod'){?>
		<tr>
			<td><input type="hidden" name="user" value="<?=$user?>" /></td>
			<td><input type="submit" name="submit" value="Save" /></td>
		</tr>
		<? } ?>
		<!-- Display any messages -->
		<? if(isset($message) && is_array($message) && !empty($message)) { ?>
			<?foreach($message as $single_message) { ?>
				<tr>
					<td colspan="2"><b><?=$single_message?></b></td>
				</tr>
			<? } ?>
		<? } ?>
	</tbody>
</table>
</form>

<?php
}
else { ?>
<table class="tbl_std" rules="all">
	<thead><tr><th>Error</th></tr></thead>
	<tbody><tr><td>User not found</td></tr></tbody>
</table>

<?php
}

/**
 * Site's footer
 */
include_once 'footer.php' ?>