<?php
/**
 * Start a new thread - logic layer.
 * @author Kevin Suir
 * @date Mar 14, 2010
 * @package forum
 * @allows $cat_id The category id of the new post.
 * @allows $title The title of the new post.
 * @allows $tags The tags associated to the new post.
 * @allows $body The body of the new post.
 * @post $cat_id
 * @post title
 * @post $tags
 * @post $body
 */

//Standard page opening
$site_title="New Thread";
/**
 * Include common functionality
 */
include_once 'include/forum-common.php';

if (!loggedIn($db))
{
	redirect(LOGIN_LINK."?return=".ROOT_URL."forum/thread-start.php");
}

$cat_id = get("cat_id");
if(empty($cat_id)) {
	$cat_id = 0;
}

if(isset($_POST['cancel']))
{
	redirect(FORUM_LINK."?cat=$cat_id");
}

$mode = get("m");
$title = "";
$tags = "";
$body = "";

if ($mode == "submit") {
	$errors = array();
	 
	$cat_id = post("cat_id");
	$title = post("title");
	$tags = post("tags");
	$body = post("body");
	$is_pub = 1;
	$auth_id = getUserID($db);
	
	if(empty($cat_id)) {
		$errors[] = "Must choose a category.";
	}
	if(empty($title)) {
		$errors[] = "Post title cannot be empty";
	}
	if(empty($tags)) {
		$tags = "";
	}
	if(empty($body)) {
		$errors[] = "Post body cannot be empty";
	}
	/*if(empty($is_pub)) {
		$is_pub = 1;
	}*/

	if(count($errors) == 0) {
		$post_data = array();
		$post_data['CategoryID'] = $cat_id;
		$post_data['AuthorID'] = $auth_id;
		$post_data['Title'] = $title;
		$post_data['Tags'] = $tags;
		$post_data['Body'] = $body;
		$post_data['IsPublished'] = $is_pub;
		
		$content_id = forumAddThread($db,$post_data);
		if($content_id > 0) {
			//redirect(RO0T_URL."forum/thread-view.php?thread-id=".$content_id);
			$msg = "Your thread has been successfully posted.<br />"
				."<a href='thread-view.php?thread-id="
				.$content_id."'>View thread</a>";
		} else {
			$errors[] = "The submit process failed for some unknown reason. Please contact the " . 
			  "administrator of this site for help. (Note: A screenshot of this page would be " .
			  "helpful.)";
		}
	}
}

// get categories
$categories = forumGetCategories($db);

/**
 * Include presentation layer
 */
include_once HTML_PATH.'thread-start.php';
?>