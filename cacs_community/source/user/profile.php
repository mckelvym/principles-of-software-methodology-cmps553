<?
/**
 * Page to display user profiles.
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @package user
 */

//Standard page opening
$page_title = "User Profile";
// Declare some variables
$error = array();
$message = "";

include_once('include/user-common.php');

// Declare some variables to

//Get the search query if it exists
$user = get('id');

if (empty($user))
    redirect(HOME_LINK);

//Get full script path
$script_path = current_script(true);

if (!uidExists($db, $user)) {
    $error[] = "User does not exist.";
    $valid = false;
}
else {
    $valid = true;
    $user_data = getUserData($db, $user);
}

/* Get display information */
$user_display=array();
$ignore=array("First Name", "Last Name"); // Items to not add to display array in loop
// If the user doesn't want their email displayed and the current user is not a
// mod or higher, add email to ignore list
if(!$user_data['show_email'] && !isMod()){
    $ignore[]="Email";
}
// Combine the first and last name
if(isset($user_data['firstname']) && isset($user_data['lastname'])){
    $user_display["Name"] = $user_data['firstname']." ".$user_data['lastname'];
}
// Add all wanted and available data to display array
foreach($modify_user_display as $display => $database_key){
    if(!in_array($display, $ignore)){
       if(isset($user_data[$database_key])){
        $user_display[$display]=$user_data[$database_key];
       }
       else{
           $warning[]="Could not set \"$display\" in modify-user.php";
       }
    }
}



/**
 * Display HTML.
 */
include_once HTML_PATH.'modify-user.php';
?>