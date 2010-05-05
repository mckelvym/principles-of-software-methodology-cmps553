<?php
/**
 * Some functions and other includes for the view-thread.php script.
 *
 * None of these functions were intended to be used outside of the view-thread
 * script and were coded as such.
 *
 * @author Charles LeDoux
 */


/**
 * Display the needed html for the admin area of the links
 * @author Charles LeDoux
 * @param dbinfo $db Database link
 * @param int $p_id The thread current displaying information for
 * @global $root_id Id of the top level question
 */
function displayAdminArea($db, $p_id) {
    global $root_id; // Id of the top level question

    ?>
<div class="admin-area">
    <ul>
            <?php

            // Only allow this script to be ran if user is a mod or better
            if(!isMod()) {
                return;
            }


            /***** Display Published *****/
            if(isPublished($db, $p_id)) {
                ?>
        <li>
            <a href="<?=$_SERVER["PHP_SELF"]?>?edit-id=<?=$p_id?>&thread-id=<?=$root_id?>&published=0">
                Unpublish
            </a>
        </li>
            <?php
            }
            else { // Not published
                ?>
        <li>
            <a href="<?=$_SERVER["PHP_SELF"]?>?edit-id=<?=$p_id?>&thread-id=<?=$root_id?>&published=1">
                Publish
            </a>
        </li>
            <?php
            }
            /***** Display Closed *****/
            if(isClosed($db,$p_id)) {
                ?>
        <li>
            <a href="<?=$_SERVER["PHP_SELF"]?>?edit-id=<?=$p_id?>&thread-id=<?=$root_id?>&closed=0">
                Open
            </a>
        </li>
            <?php
            }
            else // Not closed
            {
                ?>
        <li>
            <a href="<?=$_SERVER["PHP_SELF"]?>?edit-id=<?=$p_id?>&thread-id=<?=$root_id?>&closed=1">
                Close
            </a>
        </li>
            <?php
            }

            /***** Display Delete *****/
            ?>
        <li>
            <a href="<?=$_SERVER["PHP_SELF"]?>?delete=<?=$p_id?>&thread-id=<?=$root_id?>">
                Delete
            </a>
        </li>
    </ul>
</div>
<?php
}

/**
 * Display the user area for a post.
 *
 * Displays links for helpfulness, liking, disliking, and replying.
 * 
 * @global int $root_id The id of the top level post
 * @param dbinfo $db The database link
 * @param int $p_id Id of the current post
 * @param bool $display_reply Indicate whether the reply link should be displayed.
 * Defaults to true
 */
function displayUserArea($db, $p_id, $p_user, $display_reply=true) {
    global $root_id;

?>
<div class="user-area">
<ul>
<?php

if(loggedIn()){

    /***** Display Rating *****/
    if(!hasUserRatedContent($db, $_SESSION["ID"], $p_id)) {
    ?>
    <li><a href="<?=$_SERVER["PHP_SELF"]?>?thread-id=<?=$root_id?>&help=1&edit-id=<?=$p_id?>&edit-user=<?=$p_user?>">
            <img src="<?=IMAGE_URL."thumb-up".IMAGE_EXT?>" alt="Rate Positive"/>
        </a></li>
    <li><a href="<?=$_SERVER["PHP_SELF"]?>?thread-id=<?=$root_id?>&help=-1&edit-id=<?=$p_id?>&edit-user=<?=$p_user?>">
            <img src="<?=IMAGE_URL."thumb-down".IMAGE_EXT?>" alt="Rate Negative"/>
        </a></li>
    <?php
    }

}
?>
<?php if(!isClosed($db, $p_id) && $display_reply){  ?>
<li>
<a href="thread-reply.php?root-id=<?=$root_id?>&parent-id=<?=$p_id?>">
Reply
</a>
</li>
<?php } ?>
</ul>
</div>

<?php
}

/**
 * Generate the html for the user's information.
 * 
 * @param array $users User information to display
 */
function displayUserInfo(&$users){
?>
    <div class="user-info">
        <!-- Unordered list of user data.  Format specified by css -->
        <ul>
            <?php
            //Display the name as a link.
            if(isset($users['user_id'])){
                if(isset($users['Name'])){?>
                    <li>
                        <a href="<?=PROFILE_LINK."?id=".$users['user_id']?>"><?=$users['Name']?></a>
                    </li>
            <?php
                    unset($users['Name']);
                }
            unset($users['user_id']);
            }

            //Build list for display based on keys passed in
            $labels = array("Rating", "Posts");
            foreach($users as $key=>$value) { ?>
            <li>
                    <? //Add whitelist of labels to display
                    if(in_array($key, $labels)) {
                        echo $key.": ";
                    }?>
                    <?=$value?>
            </li>
            <? } unset($labels);?>
        </ul>
    </div>
<?php
}

/**
 * Display liked / disliked.
 * @deprecated Kept just in case of rollback later
 */
function displayLike(){
    /***** Display Like and Dislike *****/
    $x = doesUserLikeContent($db, $_SESSION["ID"], $p_id);
    ?> <li> <?php
    if($x == 1){
     ?>Liked! </li> <?php
    }
    else {
    ?> <a href="<?=$_SERVER["PHP_SELF"]?>?thread-id=<?=$root_id?>&edit-id=<?=$p_id?>&likes=1">Like</a></li> <?php
    }
    ?> <li> <?php
    if($x == -1){
    ?>Disliked! </li><?php
    }
    else {
    ?> <a href="<?=$_SERVER["PHP_SELF"]?>?thread-id=<?=$root_id?>&edit-id=<?=$p_id?>&likes=0">Dislike</a></li> <?php
    }
}
?>
