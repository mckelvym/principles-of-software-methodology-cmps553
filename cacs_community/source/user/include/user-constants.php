<?php
/**
 * Predefined constants for user module
 * @author See individual defines
 * @package user
 */

/**
 * Define the url "root"
 */
if (!defined("ROOT_URL")) {
    $doc_root = dirname($_SERVER["PHP_SELF"]);
    define("ROOT_URL", substr($doc_root, 0, strpos($doc_root, "cacs_community")) . "cacs_community/source/");
}

/**
 * Define the system "root"
 */
if (!defined("ROOT_PATH")) {
    $doc_root = substr(getcwd(), 0, strpos(getcwd(), "cacs_community")) . "cacs_community/source/";
    define("ROOT_PATH", $doc_root);
}

/**
 * Set root constants
 */
include_once ROOT_PATH."/include/root.php";
/**
 * Define the module name constant
 */
define("MODULE_NAME", "user");


/**
 * Fields to display for a user on the user modify page.
 * Key is the display, value is the database key.
 */
$modify_user_display = array(
"First Name" => "firstname",
"Last Name" => "lastname",
"Email" => "email",
"Status" => "status",
"Type" => "type",
"Authority" => "authority",
"Alternate Email" => "alt_email",
"Phone" => "phone",
"Aliases" => "aliases",
"Helpfulness" => "helpfulness",
"Number of Posts" => "num_posts",
"Last Login" => "last_login",
"Creation Date" => "creation_date");


/**
 * Fields to display for a user on the user search page.
 * Key is the display, value is the database key.
 */
$search_user_display = array(
"First Name" => "firstname",
"Last Name" => "lastname",
"Email" => "email",
"Status" => "status",
"Type" => "type",
"Authority" => "authority",
"Alternate Email" => "alt_email",
"Phone" => "phone",
"Aliases" => "aliases",
"Helpfulness" => "helpfulness",
"Number of Posts" => "num_posts",
"Last Login" => "last_login",
"Creation Date" => "creation_date");

?>
