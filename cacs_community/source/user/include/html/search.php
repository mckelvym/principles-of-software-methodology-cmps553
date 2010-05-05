<?
/**
 * HTML for user search page
 * Date: Feb 27, 2010
 * @author Charles LeDoux
 * @require string $site_path The url of the script
 * @require string $script_name The name of the currently executing script
 * @require array $user_data Array containing arrays with user data
 * @require string $authority Authority of currently logged in user
 * @require string $search String searched for
 */
?>

<?php include HEADER_PATH ?>

<table class="tbl_std" id="search">
    <thead>
        <tr>
            <th colspan="3">User Search</th>
        </tr>
    </thead>
    <tbody>
        <form action="<?=$script_name?>" method="GET">
        <tr>
            <td>
                    <input type="text" size="20" name="search" value="<?=$search?>"/>
            </td>
            <td>
                    <input type="checkbox" checked="checked" name="first" value="checked" />
                    First Name
                    <br />
                    <input type="checkbox" checked="checked" name="last" value="checked" />
                    Last Name
                    <br />
                    <input type="checkbox" checked="checked" name="email" value="checked" />
                    Email
                    <br />
            </td>
            <td>
                    <input type="submit" value="Search" />
            </td>
        </tr>
        </form>
    </tbody>
</table>

<table class="tbl_std" id="search">
    <? if($user_data) { ?>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Type</th>
            <th>Status</th>
            <th>Authority</th>
            <th>Helpfulness</th>
            <th>Posts</th>
            <th>Last Login</th>
            <th>Date Registered</th>
        </tr>
    </thead>
    <tbody>
            <? foreach($user_data as $user) { ?>
    <form action="<?=MODULE_URL?>modify-user.php" method="POST">
        <input type="hidden" name="caller" value="<?=$script_path?>">
        <tr>
            <td>
                <a href=<?=PROFILE_LINK."?id=".$user['id']?>>
                    <b><?=$user['firstname']." ".$user['lastname']?></b>
                </a>
            </td>
            <td>
                        <?=($user['show_email'])? $user['email'] : "Not shown"?>
            </td>
            <td>
                <!-- Allow this option to be changed if the user has proper privledges -->
                        <?if($authority=='Moderator' || $authority=='SuperMod') {?>
                <select name="type">
                    <option <?if($user['type']=="Student") {?>selected="selected"<?}?> >
						Student
                    </option>
                    <option <?if($user['type']=="Faculty") {?>selected="selected"<?}?> >
						Faculty
                    </option>
                    <option <?if($user['type']=="Other") {?>selected="selected"<?}?> >
						Other
                    </option>
                </select>
                        <?} else { ?>
                            <?=$user['type']?>
                        <? } ?>
            </td>
            <td>
                <!-- Allow this option to be changed if the user has proper privledges -->
                        <?if($authority=='Moderator' || $authority=='SuperMod') {?>
                <select name="status">
                    <option <?if($user['status']=="Banned") {?>selected="selected"<?}?> >
						Banned
                    </option>
                    <option <?if($user['status']=="NeedConfirm") {?>selected="selected"<?}?> >
						Email Unconfirmed
                    </option>
                    <option <?if($user['status']=="Registered") {?>selected="selected"<?}?> >
						Need Mod Approval
                    </option>
                    <option <?if($user['status']=="Approved") {?>selected="selected"<?}?> >
						Approved
                    </option>
                </select>
                        <?} else { ?>
                            <?=$user['status']?>
                        <? } ?>
            </td>
            <td>
                <!-- Allow this option to be changed if the user has proper privledges -->
                        <?if($authority=='SuperMod') {?>
                <select name="authority">
                    <option <?if($user['authority']=="None") {?>selected="selected"<?}?> >
						None
                    </option>
                    <option <?if($user['authority']=="Moderator") {?>selected="selected"<?}?> >
						Moderator
                    </option>
                    <option <?if($user['authority']=="SuperMod") {?>selected="selected"<?}?> >
						SuperMod
                    </option>
                </select>
                        <?} else { ?>
                            <?=$user['authority']?>
                        <? } ?>
            </td>
            <td><?=$user['helpfulness']?></td>
            <td><?=$user['num_posts']?></td>
            <td><?=$user['last_login']?></td>
            <td><?=$user['creation_date']?></td>
                    <?if($authority == 'Moderator' || $authority == 'SuperMod') {?>
            <td>
                <input type="hidden" name="user" value="<?=$user['id']?>">
                <input type="submit" value="Save">
            </td>
                    <? } ?>
        </tr>
    </form>
</tbody>
    <? } } else if ($search != "") { ?>
<tr><td colspan="3">No results found</td></tr>
    <? } ?>
</table>


<?php include FOOTER_PATH ?>