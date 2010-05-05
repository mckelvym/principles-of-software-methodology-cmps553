<?php
/**
 * Page for replying to a forum thread
 * @author Charles LeDoux
 * @date Mar 15, 2010
 * @package forum
 */

//Standard page opening
$site_title="Reply";
/**
 * Include common functionality
 */
include_once 'include/forum-common.php';
?>
<?php
/*
 * DATA SECTION
 */


$root_id = request("root-id");
$parent_id = request("parent-id");

// Check for title, body, and org information
if(isset($_SESSION["title"])) {
    $title=$_SESSION["title"];
    unset($_SESSION["title"]);
}
else {
    $title = post("title");
}
if(isset($_SESSION["body"])) {
    $body=$_SESSION["body"];
    unset($_SESSION["body"]);
}
else {
    $body = post("body");
}
if(isset($_SESSION["org"])) {
    $title=$_SESSION["org"];
    unset($_SESSION["org"]);
}
else {
    $org = post("for_org");
}

if(!loggedIn()) {
    // Set variables for return
    unset($_GET);
    $_GET['root-id']=$root_id;
    $_GET['parent-id']=$parent_id;
    setReturnToPage();

    // Keep title and org if they exist.
    // I don't want this information in get.
    if($title != ""){
        $_SESSION['title']=$title;
    }
    if($body != ""){
        $_SESSION['body']=$body;
    }
    if($org != ""){
        $_SESSION['org']=$org;
    }
    header("Location: ".ROOT_URL."login.php");
    exit;
}


$user_id = $_SESSION['ID']; //id of the user who's replying
//Page to return to after finished replying
$return_page = "thread-view.php?thread-id=$root_id";

// If the thread is closed or unpublished, redirect to the thread view page.
if(isClosed($db, $root_id) || !isPublished($db, $root_id)) {
    header("Location:$return_page");
}

$isSubmit = isset($_POST["submit"]);

//Initialize variables to avoid annoying variable not set messages
$error = array();
$user = array();
$post = array();

//Get thread data
$thread_grab = getThread($db,$parent_id);

//Parse thread data
$user["Name"]=$thread_grab["firstname"]." ".$thread_grab["lastname"];
unset($thread_grab["firstname"]);
unset($thread_grab["lastname"]);
//Add user data
foreach($user_display as $key=>$value) {
    if(isset($thread_grab[$value])) { $user[$key]=$thread_grab[$value]; }
}
//Add post data
foreach($thread_display as $key=>$value) {
    if(isset($thread_grab[$value])) { $post[$key]=$thread_grab[$value]; }
}
?>
<?php
/*
 * BUSINESS SECTION
 */
if($body != "" && $isSubmit) {
//If title is empty, add RE: to the title of the parent
    if($title=="") {
        $title = "RE:".$thread_grab["title"];
    }

    //Remove the annoying \' characters
    $body = str_replace("\'", "'", $body);
    //Change newlines to <br />
    $body = preg_replace('/\n/', '<br />', $body);

    $post_data = array(
        'AuthorID' => $user_id,
        'RootContentID' => $root_id,
        'ParentContentID' => $parent_id,
        'Title' => $title,
        'Body' => $body,
        'IsPublished' => 1
    );


    $success = addPost($db, $post_data);

    if($success) {
        header("Location:$return_page");
    }
    else {
    //TODO Do something when adding a reply fails
    }
    exit;
}
else if ($body == "" && $isSubmit) {
        $error[] = "Body cannot be empty";
    }
    else if($isSubmit) {
        //TODO Better error checking and reporting here.
            $error[] = "Well hell...  Something unexpected broke.";
        }

?>

<?php
/*
 * PRESENTATION SECTION
 */


// DEBUG
/*
print_var($user);
print_var($post);
*/
/**
 * Display HTML for this page
 */
include_once HTML_PATH."thread-reply.php";
?>