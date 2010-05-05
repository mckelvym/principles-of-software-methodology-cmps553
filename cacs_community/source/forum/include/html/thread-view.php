<?
/**
 * Html for viewing a thread in the forum
 * @author Charles LeDoux
 * @date Mar 14, 2010
 * @require $users Array of the users who posted in the order they posted.
 *		  Must have keys "First Name" and "Last Name"
 * @require $root_id The id of the thread current viewing.  Used when replying
 * to a thread.
 * @require $db The database object
 * @allows $posts Array of the posts after the parent
 * @package forum
 * @todo Test if displaying user's name as a link is working once the user id is
 * being returned
 */
?>


<?php
/**
 * Site's header
 */
include_once HEADER_PATH;
/**
 * Include some script specific functions
 */
include_once INCLUDE_PATH."thread-view-inc.php";
?>
<!-- Page specific css file -->
<link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>thread-view.css" />

<!-- Display Breadcrumbs. -->
<ul class="breadcrumbs">
    <li><a href="<?=HOME_LINK?>">Home</a></li>
    <?php foreach($breadcrumbs as $crumb) { ?>
    <li>&#187;&nbsp;<a href="<?=$crumb["link"]?>"><?=$crumb["display"]?></a></li>
    <?php } ?>
</ul>

<!-- Beginning of first thread -->
<div class="thread" id="top">
    <?
    $parent_id = $posts[0]["id"];
    $poster_id = $users[0]["user_id"];
    unset($posts[0]["id"]);
    if($authority == "Moderator" || $authority == "SuperMod") {
        displayAdminArea($db,$parent_id);
    }
    ?>

    <?php displayUserInfo($users[0]); ?>

    <div class="body">
        <h2 id="title">
            <?=$posts[0]["Title"];?>
        </h2>
        <p id="body">
            <?=$posts[0]["Body"]?>
        </p>
        <?  //Allow for looping later
        unset($posts[0]["Title"]);
        unset($posts[0]["Body"]);
        ?>
    </div>


    <?php displayUserArea($db, $parent_id, $poster_id); ?>



    <div class="post-info">
        <ul>
            <?php
            //Build list for display based on keys passed in
            foreach($posts[0] as $key=>$value) { ?>
            <li>
                    <? //Add whitelist of labels to display
                    $labels = array("Rating", "Organization", "Created");
                    if(in_array($key, $labels)) {
                        echo $key.": ";
                    }?>
                    <?=$value?>
            </li>
            <? } ?>
        </ul>
    </div>
</div>



<div class="sort-form">
    <form action="thread-view.php" method="post">
        <input type="hidden" name="thread-id" value="<?=$root_id?>" />
        Sort by:
        <select id="sort" name="order-by">
            <?php foreach($sort_options as $option) { ?>
            <option value="<?=$option[0]?>"
                        <?php if($option[0] == $order_by) { ?> selected="selected" <?php } ?>
                    ><?=$option[1]?></option>
                    <?php } ?>
        </select>
        <input type="submit" id="submitSort" value="Submit" />
    </form>
</div>






<?php
if(count($users)>1) { //count($user) == count($posts)
//Skip the first row as it's the parent
    for($i=1; $i<count($users); $i++) { ?>
        <?	$nesting = $posts[$i]["nesting"];
        $parent_id = $posts[$i]["id"];
        $poster_id = $users[$i]["user_id"];
        $reset_posts[$i]["nesting"]=$posts[$i]["nesting"];
        unset($posts[$i]["nesting"]);
        unset($posts[$i]["id"]);?>

        <?php if(isMod() || isPublished($db, $parent_id)) { // Only display if published unless is a mod?>

<div class="thread" <?=($nesting > 0)? 'id="indent"':""  ?>>
                <? if($authority == "Moderator" || $authority == "SuperMod") {
                    displayAdminArea($db,$parent_id);
                } ?>

                <?php displayUserInfo($users[$i]); ?>

    <div class="body">
        <h3 id="title">
                        <?=isset($posts[$i]["Title"])? $posts[$i]["Title"] : "RE:"?>
        </h3>
        <p id="body">
                        <?=$posts[$i]["Body"]?>
        </p>
                    <?
                    //Allow for looping later
                    unset($posts[$i]["Title"]);
                    unset($posts[$i]["Body"]);
                    ?>
    </div>




                <?php
                // Only display reply link if this is the last nested post
                if($i+1 < count($posts) && $nesting != 0 && $posts[$i+1]["nesting"] != 0) {
                    displayUserArea($db, $parent_id, $poster_id, false);
                }
                else {
                    displayUserArea($db, $parent_id, $poster_id);
                }
                ?>






    <div class="post-info">
        <ul>
                        <?php
                        //Build list for display based on keys passed in
                        foreach($posts[$i] as $key=>$value) { ?>
            <li>
                                <? //Add whitelist of labels to display
                                $labels = array("Rating", "Organization", "Created");
                                if(in_array($key, $labels)) {
                                    echo $key.": ";
                                }?>
                                <?=$value?>
            </li>
                        <? } ?>
        </ul>
    </div>
</div>
        <?php }
    }
}?>

<?
// Display the reply form if thread not closed
if(!isClosed($db,$root_id)) {
    $parent_id = $root_id;
    // Check for title, body, and org information
    if(isset($_SESSION["title"])) {
        $title=$_SESSION["title"];
        unset($_SESSION["title"]);
    }
    else {
        $title = "";
    }
    if(isset($_SESSION["body"])) {
        $body=$_SESSION["body"];
        unset($_SESSION["body"]);
    }
    else {
        $body = "";
    }
    $reply_only = true;
    include_once("include/html/thread-reply.php");
}
?>

<?php
/**
 * Site's footer
 */
include_once FOOTER_PATH;
?>