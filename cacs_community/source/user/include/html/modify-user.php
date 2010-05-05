<?
/**
 * Html for page to modify user's account.
 * @author Charles LeDoux
 * @date Feb 26, 2010
 * @require boolean $valid boolean value indicating if the user is valid
 * @require array $user_display array containing the current data for the user modifying.
 * @require string $message any messages to display.  Empty string if none.
 * @require int $user Id of the user currently viewing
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
include_once HEADER_PATH;

if($valid) {
    ?>

<!--Display Javascript alert messages on update -->
    <? if(isset($wasUpdated) && $wasUpdated) { ?>
<script type="text/javascript">
    alert("Update succeeded");
        <? if(isset($caller) && $caller != "") { ?>
                window.location = "<?=$caller?>";
        <? } ?>
</script>
    <? } elseif(isset($wasUpdated) && !$wasUpdated) { ?>
<script type="text/javascript">
    alert("Update failed");
</script>
    <? } ?>

<form action="<?=$_SERVER["PHP_SELF"]?>" method="POST">
    <table class="tbl_std" rules="all">
        <thead>
            <tr>
                <th colspan="2">
                    <a href="<?=PROFILE_LINK."?id=".$user?>">
                        <?=$user_display['Name']?></a></th>
                    <? unset($user_display['Name']) // Allow for simply looping?>

            </tr>
        </thead>
        <tbody>
            <!-- Display all editable data first -->

            <tr>
                <td>Type</td>
                <td>
                        <? if(isMod()) { // Only allow edit if have proper authority ?>
                    <select name="type">
                        <option <?if($user_display['Type']=="Student") {?>selected="selected"<?}?> >
                            Student
                        </option>
                        <option <?if($user_display['Type']=="Faculty") {?>selected="selected"<?}?> >
                            Faculty
                        </option>
                        <option <?if($user_display['Type']=="Other") {?>selected="selected"<?}?> >
                            Other
                        </option>
                    </select>
                        <?} else { ?>
                            <?=$user_display['Type']?>
                        <? }
                        unset($user_display['Type']);
                        ?>
                </td>
            </tr>
            <tr>
                <td>Status</td>
                <td>
                        <? if(isMod()) { // Only allow edit if have proper authority ?>
                    <select name="status">
                        <option <?if($user_display['Status']=="Banned") {?>selected="selected"<?}?> >
                            Banned
                        </option>
                        <option <?if($user_display['Status']=="NeedConfirm") {?>selected="selected"<?}?> >
                            Email Unconfirmed
                        </option>
                        <option <?if($user_display['Status']=="Registered") {?>selected="selected"<?}?> >
                            Need Mod Approval
                        </option>
                        <option <?if($user_display['Status']=="Approved") {?>selected="selected"<?}?> >
                            Approved
                        </option>
                    </select>
                        <?} else { ?>
                            <?=$user_display['Status']?>
                        <? }
                        unset($user_display['Status']);
                        ?>
                </td>
            </tr>
            <tr>
                <td>Authority</td>
                <td>
                        <? if(isMod()) { // Only allow edit if have proper authority ?>
                    <select name="authority">
                        <option <?if($user_display['Authority']=="None") {?>selected="selected"<?}?> >
							None
                        </option>
                        <option <?if($user_display['Authority']=="Moderator") {?>selected="selected"<?}?> >
							Moderator
                        </option>
                        <option <?if($user_display['Authority']=="SuperMod") {?>selected="selected"<?}?> >
							SuperMod
                        </option>
                    </select>
                        <?} else { ?>
                            <?=$user_display['Authority']?>
                        <?
                        }
                        unset($user_display['Authority']);
                        ?>
                </td>
            </tr>
            <? foreach($user_display as $display => $value) { ?>
            <tr>
                <td><?=$display?></td>
                <td><?=$value?></td>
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
            
    <? if(isMod()) { // Only allow submitting for if have proper permissions?>
<tr>
    <td><input type="hidden" name="user" value="<?=$user?>" /></td>
    <td><input type="submit" name="submit" value="Save" /></td>
</tr>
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
?>
<?php
}

/**
 * Site's footer
 */
include_once FOOTER_PATH ?>