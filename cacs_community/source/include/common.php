<?php
/**
 * Common include file with various helper methods. Includes other "common" functionality.
 *
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @package core
 * @allows string $page_title Optionally set the title of the current page.
 */

//Start the session here, so we avoid the "Cannot send session Cookie" errors
session_start();

/**
 * Include some site wide constants.
 */
include_once "constants.php";
/**
 * Include database abstraction class.
 */
include_once ROOT_INCLUDE."dbinfo.php";
/**
 * Include common database querying functions.
 */
include_once ROOT_INCLUDE."data-query.php";

/**
 * Include some functions used for development
 * @todo Remove this inclusion before moving to production site
 */
include_once ROOT_INCLUDE."dev-functions.php";

/**
 * @var dbinfo Database abstraction object.
 */
$db = new dbinfo ();
$db->init ();
if (!$db->connect ()) {
    die ("Couldn't connect to database.");
}

/**
 * Modules currently in use on the site.
 */
$_MODULES = array("forum", "user");
/**
 * @var string The website's name. Usually prominently displayed.
 */
$site_title = "CACS Learning Community";
if (!isset($page_title)) {
    $page_title = $site_title;
}
else {
    $page_title = $site_title . ": " . $page_title;
}
/**
 * @var string The basename of the currently executing script.
 */
$script_name = current_script ();
/**
 * @var string The page designated as "Home".
 */
$home_script = HOME_LINK;
/**
 * @var string The page designated for logging in.
 */
$login_script = LOGIN_LINK;
/**
 * @var string The page designated for logging out.
 */
$logout_script = LOGOUT_LINK;
/**
 * @var string The page designated for registering new users.
 */
$register_script = REGISTER_LINK;
/**
 * @var string The page designated for resetting a user's password.
 */
$reset_script = RESET_LINK;
/**
 * @var string The page designated for search queries.
 */
$search_script = SEARCH_LINK;
/**
 * @var string Contains the authority of the currently logged in user (derived from $_SESSION).
 */
$authority = (isset($_SESSION['authority'])) ? $_SESSION['authority'] : "";

/**
 *
 * @return string The server name or localhost if it cannot be determined.
 */
function serverName() {
    return ((isset($_SERVER["SERVER_NAME"]))? $_SERVER["SERVER_NAME"] : "localhost/");
}

/**
 * Returns the basename or full url of the current executing script
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param boolean $full_url This should be true if you want the full url path to the current page.
 * @return string Returns the basename or full url of the current executing script.
 */
function current_script ($full_url = false) {
    if ($full_url)
        return "http://" . serverName() . $_SERVER["SCRIPT_NAME"];
    else
        return basename ($_SERVER["SCRIPT_NAME"]);
}

/**
 * Get the SERVER_NAME component of this site with http:// prepended. For example "http://google.com"
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @return string the http://-prefixed URL to caller's page.
 */
function site_url() {
    return "http://" . serverName();
}

/**
 * Builds the menu.
 * @author Mark McKelvy and Charles LeDoux
 * @date Feb 11, 2010
 * @param dbinfo $db Database abstraction object.
 * @param string $links An array of additional links to add to the menu.  The key is
 * the display name, the value is the link.  If the key has the same name as one
 * of the default links, it overwrites the default value.
 * @return array An array of two arrays giving the menu links.  The first array is
 * regular navigation links always displayed.  The second array is the links that
 * changed based on whether the user is logged in or not.  Key is display value,
 * value is link. If an array appears inside one of the two main arrays it indicates
 * subitems for a menu.
 */
function menu($db, $links = null) {

    $nav = array("Home" => HOME_LINK, array("Search" => SEARCH_LINK, "User" => USER_SEARCH_LINK, "Forums" => FORUM_SEARCH_LINK), "Forum" => FORUM_LINK);
    $authenticated = array("Logout" => LOGOUT_LINK, "Account" => RESET_LINK."?m=change");
    $guest = array("Login" => LOGIN_LINK, "Register" => REGISTER_LINK);
    // Put passed in links in the proper place
    if($links != null){
       foreach($links as $key => $value){
           if(isset($nav[$key])){
               $nav[$key]=$value;
           }
           else if(isset($guest[$key])){
               $guest[$key]=$value;
           }
           else if(isset($authenticated[$key])){
               $authenticated[$key]=$value;
           }
           else {
               $nav[$key]=$value;
           }
       }
    }

    if (loggedIn($db)) {
        return array($nav, $authenticated);
    }
    else {
        return array($nav, $guest);
    }
    return $nav;
}

/**
 * Builds up a list of navigation links for the user.
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param dbinfo $db Database abstraction object.
 * @param string $home_lnk Link to the user's home page.
 * @param string $logout_lnk Link to logout.
 * @param string $login_lnk Link to login.
 * @param string $register_lnk Link to register.
 * @return array An array containing in the first index a string representing the title of the
 * 	navigation area, and in the second index an array containing hyperlinks.
 * @deprecated Use menu.
 */
function navigation($db, $home_lnk = HOME_LINK, $logout_lnk = LOGOUT_LINK,
    $login_lnk = LOGIN_LINK, $register_lnk = REGISTER_LINK, $reset_lnk = RESET_LINK,
    $search_lnk = SEARCH_LINK) {
    $title = "";
    $nav = array();

    $nav[] = href($home_lnk, "Home");
    if (loggedIn($db)) {
        $id = getUserID($db);
        if (isSuperMod ($db, $id))
            $title = "SuperMod Panel";
        else if (isMod ($db, $id))
                $title = "Moderator Panel";
            else
                $title = "User Panel";
    }
    else {
        $title = "Guest Panel";
        $nav[] = href ($login_lnk, "Login");
        $nav[] = href ($register_lnk, "Register");
    }
    $nav[] = href($search_lnk, "Search");
    $search_scripts = getScripts("search.php");
    foreach ($search_scripts as $s) {
        $nav[] = href($s['Path'], " - " . ucfirst($s['ModuleName']));
    }
    $nav[] = href(FORUM_LINK, "Forum");

    //Logout link if logged in.  Should always be at the bottom.
    if(loggedin($db)) {
        $nav[] = href($logout_lnk, "Logout");
    }
    return array($title, $nav);
}

/**
 * http://www.linuxjournal.com/article/9585?page=0,3
 *
 * Validate an email address.
 *
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $email Provided email address (raw input)
 * @return boolean Returns true if the email address has the email address format and the domain
 * 	exists.
 */
function validEmail($email) {
    $isValid = true;
    $atIndex = strrpos($email, "@");
    if (is_bool($atIndex) && !$atIndex) {
        $isValid = false;
    }
    else {
        $domain = substr($email, $atIndex+1);
        $local = substr($email, 0, $atIndex);
        $localLen = strlen($local);
        $domainLen = strlen($domain);
        if ($localLen < 1 || $localLen > 64) {
        // local part length exceeded
            $isValid = false;
        }
        else if ($domainLen < 1 || $domainLen > 255) {
            // domain part length exceeded
                $isValid = false;
            }
            else if ($local[0] == '.' || $local[$localLen-1] == '.') {
                // local part starts or ends with '.'
                    $isValid = false;
                }
                else if (preg_match('/\\.\\./', $local)) {
                    // local part has two consecutive dots
                        $isValid = false;
                    }
                    else if (!preg_match('/^[A-Za-z0-9\\-\\.]+$/', $domain)) {
                        // character not valid in domain part
                            $isValid = false;
                        }
                        else if (preg_match('/\\.\\./', $domain)) {
                            // domain part has two consecutive dots
                                $isValid = false;
                            }
                            else if
                                (!preg_match('/^(\\\\.|[A-Za-z0-9!#%&`_=\\/$\'*+?^{}|~.-])+$/',
                                str_replace("\\\\","",$local))) {
                                // character not valid in local part unless
                                // local part is quoted
                                    if (!preg_match('/^"(\\\\"|[^"])+"$/',
                                    str_replace("\\\\","",$local))) {
                                        $isValid = false;
                                    }
                                }
        if ($isValid && !(checkdnsrr($domain,"MX") || checkdnsrr($domain,"A"))) {
        // domain not found in DNS
            $isValid = false;
        }
    }
    return $isValid;
}

/**
 * http://snipplr.com/view/7044/php-regex-telephone-number-validation/
 *
 * Validate a phone number.
 *
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_number Phone number to validate.
 * @return boolean True if validation succeeded.
 */
function validPhone($p_number) {
    if (preg_match('/^\(?[0-9]{3}\)?|[0-9]{3}[-. ]? [0-9]{3}[-. ]?[0-9]{4}$/', $p_number)) {
        return true;
    }
    else {
        return false;
    }
}

/**
 * Get from the GET variable
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_key Index to retrieve from.
 * @return string The value at specified index in $_GET.
 */
function get ($p_key) {
    if (isset ($_GET[$p_key]))
        $val = $_GET[$p_key];
    else
        $val = "";
    return $val;
}

/**
 * Get from the GET variable and escape value
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_key Index to retrieve from.
 * @return string The value at specified index in $_GET passed through the escape() function.
 */
function getE ($p_key) {
    return escape(get($p_key));
}

/**
 * Get from the POST variable
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_key Index to retrieve from.
 * @return string The value at specified index in $_POST.
 */
function post ($p_key) {
    if (isset ($_POST[$p_key]))
        $val = $_POST[$p_key];
    else
        $val = "";
    return $val;
}

/**
 * Get from the POST variable and escape value
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_key Index to retrieve from.
 * @return string The value at specified index in $_POST passed through the escape() function.
 */
function postE ($p_key) {
    return escape(post($p_key));
}

/**
 * Get from the REQUEST variable
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_key Index to retrieve from.
 * @return string The value at specified index in $_REQUEST.
 */
function request ($p_key) {
    if (isset ($_REQUEST[$p_key]))
        $val = $_REQUEST[$p_key];
    else
        $val = "";
    return $val;
}

/**
 * Get from the REQUEST variable and escape value
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_key Index to retrieve from.
 * @return string The value at specified index in $_REQUEST passed through the escape() function.
 */
function requestE ($p_key) {
    return escape(request($p_key));
}

/**
 * For setting custom session variables.
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_key Key to use.
 * @param string $p_val Value to set.
 */
function sessionSet ($p_key, $p_val) {
    $p_key = "session_$p_key";
    $_SESSION[$p_key] = $p_val;
}

/**
 * For getting custom session variables.
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_key Key to use.
 * @return string The value at the index specified by key.
 */
function sessionGet ($p_key) {
    $p_key = "session_$p_key";
    if (isset($_SESSION[$p_key]))
        return $_SESSION[$p_key];
    else
        return null;
}

/**
 * Unset custom session variable.
 * @param string $p_key Key to unset
 */
function sessionUnset($p_key) {
    $p_key = "session_$p_key";
    unset($_SESSION[$p_key]);
}

function unsetReturnToPage() {
    sessionUnset('RETURN');
}

function setReturnToPage() {
    $return = $_SERVER["PHP_SELF"];
    $get_string = "";
    foreach($_GET as $key => $val) {
        if($key != 'return') {
            if (empty($get_string))
                $get_string = "?";
            else
                $get_string = $get_string . "&";
            $get_string = $get_string . $key . "=" . $val;
        }
    }
    sessionSet("RETURN", $return . $get_string);
}

function getReturnToPage() {
    return sessionGet("RETURN");
}

/**
 * Redirect user to another page.
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_url URL to redirect to.
 */
function redirect ($p_url) {
    header ("Location: $p_url");
}

/**
 * An echo with a <br/> at the end.
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_str The string to echo.
 */
function cout ($p_str) {
    echo "$p_str"."<br/>\n";
}

/**
 * Required the user to login if not logged in, makes them go to the login page.
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param dbinfo $db Database abstraction object.
 * @param string $login_lnk Link to the login page.
 */
function requireLogin($db, $login_lnk = "login.php") {
    if (!loggedIn ($db))
        redirect ($login_lnk);
}

/**
 * Create a hypertext link.
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @param string $p_url URL to link to.
 * @param string $p_text Display text.
 * @return string The hyperlink containing the href=$p_url and display text.
 */
function href ($p_url, $p_text) {
    return "<a href=\"$p_url\">$p_text</a>";
}


/**
 * Get a specified number of space delimited words from a string.
 *
 * @author http://us3.php.net/explode
 * @param string $string String to get words from
 * @param int $length Number of words to get. Defaults to 5.
 * @param string $p_tail String to tack onto the end.  Defaults to ...
 * @return string The specified number of words or the string if the number of
 * words in the string is less than the specified length
 */
function getWords($p_string, $p_length = 5, $p_tail = "...") {
    $words = explode(' ', $p_string);
    if (count($words) > $p_length)
        return implode(' ', array_slice($words, 0, $p_length)) . $p_tail;
    else
        return $p_string;
}

/**
 * Returns a string of 'like' clauses for use in a query.
 * @param string $field the field name for 'like'
 * @param int $count how many clauses to make
 */
function makeLikeClauses($field, $count) {
    $clauses = "";
    for ($i = 0; $i < $count; $i++) {
        if (!empty($clauses))
            $clauses = $clauses . " OR\n ";
        $clauses = $clauses . $field . " like ?";
    }
    return $clauses;
}

?>