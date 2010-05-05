<?php
/**
 * Defines some site wide constants.
 * @author See individual defines
 * @package core
 */

/**
 * Define url and system "root".
 */
include_once("root.php");

if(!defined("MODULE_NAME")){
	/**
	 * Set the module name to "" if not already set.
	 */
	define("MODULE_NAME", "");
}

/**
 * Set the absolute path to the module's folder
 */
define("MODULE_PATH", ROOT_PATH.MODULE_NAME."/");

/**
 * Set the absolute path the module's URL
 */
 define("MODULE_URL", ROOT_URL.MODULE_NAME."/");

/**
 * Set the absolute path to the module's include folder
 */
define("INCLUDE_PATH", MODULE_PATH."include/");

/**
 * Set the absolute path to the root include folder
 */
define("ROOT_INCLUDE", ROOT_PATH."include/");

/**
 * Set the absolute path to the module's html folder
 */
define("HTML_PATH", INCLUDE_PATH."html/");

/**
 * Set the absolute path to the root html folder
 */
define("ROOT_HTML", ROOT_INCLUDE."html/");

/**
 * Set the path to the module's CSS folder
 */
define("CSS_PATH", ROOT_URL.MODULE_NAME."/include/css/");

/**
 * Set the absolute path to the root CSS folder
 */
define("ROOT_CSS", ROOT_URL."include/css/");

/**
 * Set the absolute path to the header html file.
 */
define("HEADER_PATH", ROOT_HTML."header.php");

/**
 * Set the absolute path the the footer html file.
 */
define("FOOTER_PATH", ROOT_HTML."footer.php");

/**
 * Set the absolute path to the database folder
 */

define("DATABASE_PATH", str_replace("\\","/",ROOT_PATH)."database/");

/**
 * Path the images folder
 */
define("IMAGE_URL", ROOT_URL."images/");

//*****LINK CONSTANTS*****//

/**
 * The absolute path to the homepage
 */
define("HOME_LINK", ROOT_URL."index.php");

/**
 * The absolute path to the logout script
 */
define("LOGOUT_LINK", ROOT_URL."logout.php");

/**
 * The absolute path to the login script
 */
define("LOGIN_LINK", ROOT_URL."login.php");

/**
 * The absolute path to the register script
 */
define("REGISTER_LINK", ROOT_URL."register.php");

/**
 * The absolute path to the reset script
 */
define("RESET_LINK", ROOT_URL."reset.php");

/**
 * The absolute path to the search page
 */
define("SEARCH_LINK", ROOT_URL."search.php");

/**
 * The absolute path to the forum search page
 */
define("FORUM_SEARCH_LINK", ROOT_URL."forum/search.php");

/**
 * The absolute path to the forum search page
 */
define("USER_SEARCH_LINK", ROOT_URL."user/search.php");

/**
 * The absolute path to the forum page
 */
define("FORUM_LINK", ROOT_URL."forum/forum.php");

/**
 * Link to profile pages.
 */
define("PROFILE_LINK", ROOT_URL."user/profile.php");

/**
 * The length of the salt used in password hashing.
 */
define('SALT_LENGTH', 9);
/**
 * The number of days that determines whether an account is "new".
 *
 * It is for statistics for moderator.
 */
define('NEW_ACCOUNT_INTERVAL', 7);
/**
 * The number of that days that determines if an account has logged in "recently".
 *
 * It is for statistics for moderators.
 */
define('RECENT_LOGIN_INTERVAL',3);

/**
 * Define the default image extention.  Handle the fact that IE is retarded
 * and doesn't support .png
 */
if(strpos($_SERVER["HTTP_USER_AGENT"],'MSIE')){
    define('IMAGE_EXT', '.ico');
}
else {
    define('IMAGE_EXT', '.png');
}
/**
 * "Enum" type for sorting order of queries.
 * @author mark
 * @date Mar 11, 2010
 */
class SortOrder {
/**
 * Ascending order
 * @var unknown_type
 */
    const ASC = 0;
    /**
     * Descending order
     * @var unknown_type
     */
    const DESC = 1;
}

?>
