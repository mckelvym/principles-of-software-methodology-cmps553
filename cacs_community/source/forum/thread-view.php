<?php
/**
 * Display an entire thread.
 * This is the original question and all comments to this question.
 * Looks for GET or POST variable "thread-id" and treats this as the root thread (question).
 * @author Charles LeDoux
 * @date Mar 14, 2010
 * @require $authority The authority of the logged in user.  Should be the empty
 * string if the user is not logged in.
 * @package forum
 */

//Standard page opening
$site_title="Forum";
/**
 * Include common functionality
 */
include_once 'include/forum-common.php';
?>
<?php
/*
 * DATA SECTION
 */

//Define some variables to avoid variable not set warning
$error = array(); // Fatal page error
$warning = array(); // Non fatal warnings
$users = array(array());
$posts = array(array());
$parent_thread = false; // The top level question;
$user_area = array(); // Links to put in the user area
$admin_area = array(); // Links to put in the admin area

//Get get and post data
$root_id = request("thread-id");
$order_by = request("order-by");
$delete = request("delete");
$edit_id = request("edit-id"); // Id of the thread being edited
$edit_user_id = request("edit-user");
$does_like = request("likes"); // Answer (Boolean) to did they click like
$helpfulness = request("help"); // Helpfulness of thread being rated
$publish = request("published"); // Bool publish / unpublish
$close = request("closed"); //Bool closed / open

/***** If thread is unpublished and user is not a Moderator or higher, redirect to main forum page *****/
if(!isMod() && !isPublished($db, $root_id)) {
    header("Location:forum.php");
}

/***** Check for post deletion ****/
if(!empty($delete) && ($authority == "Moderator" || $authority == "SuperMod")) {
    $num_deleted=forumDeleteContent($db, $delete);
    // Unpublish thread if deleting top level
    if($root_id == $delete) {
        setPublished($db, $root_id, false);
    }
    // TODO Remove debugs
    if($num_deleted > 0) {
        $location = $_SERVER["PHP_SELF"];
        header("Location:$location?thread-id=$root_id");
    }
    else if($num_deleted == 0) {
            $error[] = "Unable to delete post";
        }
        else { //num_deleted How the hell did you get here?
            $error[]="Deleted negative posts. WTF did you do?";
        }

}


/***** Sorting Data *****/
if($order_by != "") {
    sessionSet("thread_sort", $order_by);
}
else {
    $order_type = sessionGet("thread_sort");
    if($order_type == "") {
        $order_type = ListingType::NORMAL;
    }
}

// set sorting options
$sort_options[] = array(ListingType::RATING,"Rating");
$sort_options[] = array(ListingType::REVERSE_NORMAL,"Newest First");
$sort_options[] = array(ListingType::NORMAL,"Oldest First");


//set ordering
$order_direction = SortOrder::DESC;
// handle difference between NORMAL and REVERSE_NORMAL
if($order_by == ListingType::NORMAL) {
    $order_direction= SortOrder::ASC;
}

if($root_id != "") {
//Get top thread
//TODO Error checking on $parent_thread
    $parent_thread = getThread($db,$root_id);

    // Get the entirety of the thread
    // We might consider a more efficient method of doing this, such as paging
    // and only fetching the threads to display on the page
    $thread = getPosts($db, $root_id, $order_by, $order_direction);

}

?>
<?php
/*
 * BUSINESS SECTION
 */

if($parent_thread) {

    $category_array = getThreadCategory($db, $parent_thread["id"]);
    //set breadcrumbs trail
    //Add all threads link
    $breadcrumbs[] = array("link" => "forum.php?cat-id=0", "display" => "All Categories");
    //Add category
    foreach($category_array as $category) {
        $category_id = $category["id"];
        $category_name = $category["name"];
        $breadcrumbs[] = array("link" => "forum.php?cat-id=$category_id", "display" => $category_name);
    }


    //////Build seperate list of user and post data//////
    //Add poster of initial post
    $users[0]["Name"]=$parent_thread["firstname"]." ".$parent_thread["lastname"];
    $users[0]["user_id"]=$parent_thread["user_id"];
    //List of values to not include in loop add
    $exclude=array("firstname", "lastname");
    foreach($user_display as $key=>$value) {
        if(isset($parent_thread[$value]) && !in_array($value, $exclude)) {
            $users[0][$key] = $parent_thread[$value];
        }
        else {
            $warning[]="Could not set \"$key\" for top user";
        }
    }
    //Add initial post
    $posts[0]["id"]=$parent_thread["id"];
    //$posts[0]["Likes"]=getNumberOfLikes($db, $parent_thread["id"]);
    foreach($thread_display as $key =>$value) {
        if(isset($parent_thread[$value])) {
            $posts[0][$key] = $parent_thread[$value];
        }
        else {
            $warning[]="Could not set \"$key\" for top thread";
        }
    }
    if(count($thread)) { //Account for when there are no replies
        $i=1;
        foreach($thread as $single_thread) {
            $users[$i]["Name"]=$single_thread["firstname"]." ".$single_thread["lastname"];
            $users[$i]["user_id"]=$single_thread["user_id"];
            $posts[$i]["id"]=$single_thread["id"];
            //$posts[$i]["Likes"]=getNumberOfLikes($db,$single_thread["id"]);
            $posts[$i]["nesting"]=$single_thread["nest_level"];
            //List of values to not include during loop
            $exclude=array("firstname", "lastname", "id", "nest_level");
            foreach($user_display as $key=>$value) {
                if(isset($single_thread[$value]) && !in_array($value, $exclude)) {
                    $users[$i][$key] = $single_thread[$value];
                }
                else {
                    $id = $posts[$i]["id"];
                    $warning[]="Could not set \"$key\" for thread $id";
                }
            }
            foreach($thread_display as $key=>$value) {
                if(isset($single_thread[$value])) {
                    $posts[$i][$key] = $single_thread[$value];
                }
                else {
                    $id = $posts[$i]["id"];
                    $warning[]="Could not set \"$key\" for thread $id";
                }
            }
            $i++;
        }
    }

    /* Edit thread properties.  Helpfulness, closed, etc. */
    if(loggedIn() && $edit_id != "") {
        /* Rate content's helpfulness */
        //TODO Test rating user once user_id is returned into user data
        if(!empty($helpfulness) && !hasUserRatedContent($db, $_SESSION["ID"], $edit_id)) {
            if(!empty($edit_user_id)) {
                if(!rateBoth($db, $edit_user_id, $edit_id, $helpfulness, $_SESSION["ID"])) {
                    $warning[]="Unable to Rate Content Helpfulness";
                }
            }
            else {
                if(!rateContent($db, $_SESSION["ID"], $edit_id, $helpfulness)) {
                    $warning[]="Unable to Rate Content Helpfulness";
                }
            }
        }

        /* Like / Dislike content */
        if($does_like!="") {
            if(!userLikesContent($db,$_SESSION["ID"], $edit_id, $does_like)) {
                $warning[]="Unable to Like/Dislike Content";
            }
        }

        /* Moderator functions */
        if($authority == "Moderator" || $authority == "SuperMod") {
            if($publish != "") {
                $publish = (int)$publish;  // Data in post is string
                setForumContentPublished($db, $edit_id, $publish);
            }
            if($close != "") {
                $close=(int)$close;
                setClosed($db, $edit_id, $close);
            }
        }
        // Reload the page
        if(isset($order_by)) {
            header("Location:$script_name?thread-id=$root_id&order-by=$order_by");
        }
        else {
            header("Location:$script_name?root-id=$root_id");
        }
    }

}
else {
    $error[] = "Could not find parent thread";
}
?>

<?php
/*
 * PRESENTATION SECTION
 */

/*
 * Error checking.
 * Add any error checking cases here.
 */
if(count($users) != count($posts)) {
    $error[] = "User post mismatch";
}
if(empty($users) || empty($posts)) {
    $error[] = "Empty user or posts";
}

if(!defined("TEST")) {
    if(empty($error)) {

    /* Increase the page view number */
        if(loggedIn()) {
            userReadContent($db, $_SESSION["ID"], $root_id);
        }
        else {
            userReadContent($db, -1, $root_id);
        }

        /**
         * Display HTML for this page
         */
        include_once HTML_PATH."thread-view.php";

    }
    else {
    //TODO Remove debugging output and add user level error handling
        foreach($error as $message) {
            print "Fatal Errors on $script_path";
            print "<br /><br /><PRE>$message</PRE>";
        }
    }
}
?>