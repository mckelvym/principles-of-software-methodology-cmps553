<?php
/**
 * Page to modify user's account
 *
 * @author Charles LeDoux
 * @date Feb 26, 2010
 * @package core
 * @require $_POST['user'] must be a valid user id
 */

//Standard page opening
$site_title="Modify User";
/**
 * Include common functionality
 */
include_once 'include/user-common.php';
?>

<?php
/*
 * DATA SECTION
 */
//Initialize variable to hold values to update
$user_update=array();

//Grab data from $_POST
$caller = post("caller");
$user = request("user"); // User to modify
$new_authority = post('authority');
$new_type = post('type');
$new_status = post('status');
if($new_status == "Email Unconfirmed") {
    $new_status = "NeedConfirm";
}
else if($new_status == "Need Mod Approval") {
        $new_status = "Registered";
    }

//Check if user id is even a number
$valid = preg_match("/\d+/", $user);

//Get the data from the database
if($valid) {
    $user_data = getUserData($db,$user);
    $valid = ($user_data) ? true:false; //I don't want to copy the value of $user_data
}
?>

<?php
/*
 * BUSINESS SECTION
 */
//Get values to update
if($new_type != "" && $new_type != $user_data['type']) {
    $user_update['type']=$new_type;
    $user_data['type']=$new_type;
}
if($new_status != "" && $new_status != $user_data['status']) {
    $user_update['status']=$new_status;
    $user_data['status']=$new_status;
}
if($new_authority != "" && $new_authority != $user_data['authority']) {
    $user_update['authority']=$new_authority;
    $user_data['authority']=$new_authority;
}
if(count($user_update)) {
    $wasUpdated = updateUser($db, $user_data['id'], $user_update);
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
?>

<?php
/*
 * PRESENTATION SECTION
 */

/**
 * Display HTML for this page
 */
include_once HTML_PATH.'modify-user.php';
?>