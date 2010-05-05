<?php
/**
 * Predefined constants for user module
 * @author See individual defines
 * @package forum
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
define("MODULE_NAME", "forum");


/**
 * Define the data that will be displayed about the user in an array.
 * First and Last name must always be first.  It will be assumed this is
 * true in scripts.
 * Key is the display name, value is the key from database fetch
 */
$user_display = array("First Name" => "firstname",
    "Last Name" => "lastname",
    "Email" => "email",
    "Authority" => "authority",
    "Rating" => "user_helpfulness",
    "Posts" => "num_posts");

/**
 * Define the data that will be displayed for forum threads.
 * Key is the display name, value is the key from database fetch.
 * Must always start with "Title" then "Body"
 */
$thread_display = array("Title" => "title",
    "Body" => "body",
    "Rating" => "content_helpfulness",
    "Organization" => "for_org",
    "Created" => "create_date");


?>
