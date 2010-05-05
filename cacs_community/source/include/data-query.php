<?php
/**
 * Common database query functions.
 *
 * @author Mark McKelvy
 * @date Mar 4, 2010
 * @package core
 */

/**
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @param dbinfo $db Database abstraction format.
 * @return array Data to be displayed on user's home page in the form of:
 * [0]:
 * 		array("Some title",
 *	 		array('Title 1', 'Title 2', ...),
 * 			array('r1d1', 'r1d2', ...),
 *			...
 *		)
 *	...
 */
function includeGetRecent($db)
{
	$data = array();
	return $data;
}

/**
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @param dbinfo $db Database abstraction format.
 * @return array Data to be displayed on user's home page (who are moderators) in the form of:
 * [0]:
 * 		array("Some title",
 *	 		array('Title 1', 'Title 2', ...),
 * 			array('r1d1', 'r1d2', ...),
 *			...
 *		)
 *	...
 */
function includeModGetRecent($db)
{
	$data = array();
	return $data;
}


/**
 * Get a list of scripts equal to $search_script_name that are not in the root directory.
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @param string $search_script_name
 * @return array An array that is integer indexed containing for each value an array containing
 * 	at least the following keys:
 * 	'ModuleName'
 * 	'Path'
 */
function getScripts($search_script_name)
{
	$scripts = array();
	$d = dir(ROOT_PATH);
	while (false !== ($entry = $d->read())) 
	{
		if ($entry != ROOT_PATH && $entry != "." && is_dir(ROOT_PATH . $entry) && file_exists(ROOT_PATH . $entry . "/$search_script_name"))
	   		$scripts[] = array(
	   			'ModuleName' => $entry,
	   			'Path' => ROOT_URL . $entry . "/$search_script_name"
	   		);
	}
	$d->close();
	return $scripts;
}

/**
 * Determine if a given module exists by giving the folder name
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @param string $module_name Module name.
 * @return True if found, false if not.
 */
function moduleExists($module_name)
{
	$d = dir(ROOT_PATH);
	while (false !== ($entry = $d->read())) 
	{
		if ($entry != ROOT_PATH && $entry != "." && is_dir(ROOT_PATH . $entry) && $entry == $module_name)
		{
			$d->close();
	   		return true;
		}
	}
	$d->close();
	return false;
}

/**
 * Attempt to login a user, will set session vars for user id
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object
 * @param string $username The username (email) of the user.
 * @param string $password The plaintext password of the user.
 * @return boolean true if successful and false if not.
 */
function login($db, $username, $password) {

    $q = "select id, password, salt, authority, status from user where email = ?";
    $stmt = $db->prepareStmt($q);
    if (usernameExists($db, $username)) {
        if ($stmt->execute(array($username))) {
            $row = $stmt->fetch();
            if($row['status'] != "Banned") {
                list($salt, $hash) = generateHash($password, $row['salt']);
                if ($hash == $row['password']) {
                    $_SESSION['ID'] = $row['id'];
                    $_SESSION['authority'] = $row['authority'];
                    return true;
                }
                return false;   // incorrect password
            }
            return false;	 // banned user
        }
        return false;		 // query failed
    }
    return false;			 // username does not exist
}

/**
 * Log the user out of the system, unset the session variables.
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object, currently not used, but may be used to record information.
 */
function logout($db) {
    unsetSessionVars();
    session_destroy();
}

/**
 * Update the date and time of a user's last login.
 * @author Kevin Suir
 * @param dbinfo $db dbinfo object
 * @param string $p_username The email address of the user
 * @return boolean true if update is successful
 */
function updateLastLogin($db,$p_username) {
    $q="UPDATE user SET last_login = DATETIME('NOW') WHERE email = ?";
    $stmt = $db->prepareStmt($q);
    if($stmt->execute(array($p_username)))
        return true;
    return false;
}

/**
 * Get the last login time of the specified user.
 * @author Mark McKelvy
 * @date Mar 21, 2010
 * @param dbinfo $db Database abstraction object.
 * @param string $p_username The email address of the user
 * @return string The last login of the user or null if query failed.
 */
function getLastLogin($db, $p_username) {
    $q = "SELECT last_login FROM user WHERE email = ?";
    $stmt = $db->prepareStmt($q);
    if ($stmt->execute(array($p_username))) {
        return $stmt->fetchColumn();
    }
    return null;
}

/**
 * Get the last login time of the specified user id.
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @param dbinfo $db Database abstraction object.
 * @param int $id The id of the user
 * @return string The last login of the user or null if query failed.
 */
function getLastLoginByID($db, $id) {
    $q = "SELECT last_login FROM user WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    if ($stmt->execute(array($id))) {
        return $stmt->fetchColumn();
    }
    return null;
}

/**
 * Check a user password before changing it.
 * @author Kevin Suir
 * @param dbinfo $db dbinfo object
 * @param string $username The username (email) of the user.
 * @param string $password The plaintext password of the user.
 * @return boolean true if successful and false if not.
 */
function checkPassword($db, $username, $password) {
    $q = "SELECT id, password, salt, authority, status FROM user WHERE email = ?";
    if (usernameExists($db, $username)) {
        $stmt = $db->prepareStmt($q);
        if ($stmt->execute(array($username))) {
            $row = $stmt->fetch();
            if($row['status'] != "Banned") {
                list($salt, $hash) = generateHash($password, $row['salt']);
                if ($hash == $row['password']) {
                    return true;
                }
                return false;   // incorrect password
            }
            return false;	 // banned user
        }
        return false;		 // query failed
    }
    return false;			 // username does not exist
}

/**
 * Unset any session related variables stored about the user.
 * @author Mark McKelvy
 */
function unsetSessionVars() {
    unset ($_SESSION['ID']);
}

/**
 * Check if visitor is logged in to the system
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object, currently not used, but may be used to record
 * information.  If not provided, defaults to null;
 * @return boolean true if the user is logged in.
 */
function loggedIn ($db = null) {
    return isset ($_SESSION) && isset ($_SESSION['ID']);
}

/**
 * Determine if the given uid exists in the database.
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object
 * @param string $uid user id
 * @return boolean True if uid is found, false otherwise
 */
function uidExists($db, $uid) {
    $q = "SELECT count(*) FROM user WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    if ($stmt->execute(array($uid))) {
        if ($stmt->fetchColumn() == 1) {
            return true;
        }
        return false;
    }
    return false;
}

/**
 * Determine if the given username exists in the database.
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object
 * @param string $username user name
 * @return boolean true if username is found, false otherwise
 */
function usernameExists($db, $username) {
    $q = "SELECT count(*) FROM user WHERE email = ?";
    $stmt = $db->prepareStmt($q);
    if ($stmt->execute(array($username))) {
        if ($stmt->fetchColumn() == 1) {
            return true;
        }
        return false;
    }
    return false;
}

/**
 * Determine if there is a user with the given hash in the user table in the field 'hash'.
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object
 * @param string $p_hash A hash to be searched for in the user table in field 'hash'. This is commonly
 * used for the registration process and the reset password process.
 * @return boolean True if the hash was found.
 */
function hashExists($db, $p_hash) {
    $q = "SELECT count(*) FROM user WHERE hash = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($p_hash));
    if ($stmt->fetchColumn() == 1) {
        return true;
    }
    return false;
}

/**
 * Get username of user id
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object
 * @param string $uid user id
 * @return string The username of user id
 */
function getUsername ($db, $uid) {
    $q = "SELECT email FROM user WHERE id = ?";
    if (uidExists($db, $uid)) {
        $stmt = $db->prepareStmt($q);
        if ($stmt->execute(array($uid))) {
            return $stmt->fetchColumn();
        }
        return null;
    }
    return null;
}

/**
 * Get user id of username or the id of the currently logged in user (if username is null)
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object
 * @param int $username user id
 * @return int The id of the given username or null.
 */
function getUserID($db, $username = null) {
    if ($username != null) {
        $q = "SELECT id FROM user WHERE email = ?";
        $stmt = $db->prepareStmt($q);
        if ($stmt->execute(array($username))) {
            $col = $stmt->fetchColumn();
            return (empty($col))? null : $col;
        }
        return null;
    }
    if (loggedIn($db)) {
        return $_SESSION['ID'];
    }
    return null;
}

/**
 * Set first name of user id
 * @author Mark McKelvy
 * @date March 30, 2010
 * @param dbinfo $db dbinfo object
 * @param int $id user id
 * @param string $name The new first name of the user.
 * @return boolean True if successful, false otherwise.
 */
function setFirstname($db, $id, $name)
{
	if (!uidExists($db, $id) || strlen($name) < 1)
		return false;	
	
	$q = "UPDATE user SET firstname = ? WHERE id = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($name, $id));
	return ($stmt->rowCount() == 1)? true : false;
}

/**
 * Get first name of user id
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object
 * @param string $uid user id
 * @return string The firstname of user id
 */
function getFirstname ($db, $uid) 
{
    $q = "SELECT firstname FROM user WHERE id = ?";
    if (uidExists($db, $uid)) 
    {
        $stmt = $db->prepareStmt($q);
        if ($stmt->execute(array($uid))) 
        {
            return $stmt->fetchColumn();
        }
        return null;
    }
    return null;
}

/**
 * Set last name of user id
 * @author Mark McKelvy
 * @date March 30, 2010
 * @param dbinfo $db dbinfo object
 * @param int $id user id
 * @param string $name The new last name of the user.
 * @return boolean True if successful, false otherwise.
 */
function setLastname($db, $id, $name)
{
	if (!uidExists($db, $id) || strlen($name) < 1)
		return false;	
	
	$q = "UPDATE user SET lastname = ? WHERE id = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($name, $id));
	return ($stmt->rowCount() == 1)? true : false;
}

/**
 * Get last name of user id
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object
 * @param string $uid user id
 * @return string THe lastname of user id
 */
function getLastname ($db, $uid) 
{
    $q = "SELECT lastname FROM user WHERE id = ?";
    if (uidExists($db, $uid))
    {
        $stmt = $db->prepareStmt($q);
        if ($stmt->execute(array($uid))) 
        {
            return $stmt->fetchColumn();
        }
        return null;
    }
    return null;
}

/**
 * Get authority of user id
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object
 * @param string $uid user id
 * @return mixed The authority of the user or null.
 */
function getAuthority ($db, $uid) {
    $q = "SELECT authority FROM user WHERE id = ?";
    if (uidExists($db, $uid)) {
        $stmt = $db->prepareStmt($q);
        if ($stmt->execute(array($uid))) {
            return $stmt->fetchColumn();
        }
        return null;
    }
    return null;
}

/**
 * Determine if the given user is a Moderator or higher.
 * @author Mark McKelvy
 * @param dbinfo $db The database to query
 * @param string $uid The user id to search for.
 * @return boolean True if authority matches moderator.
 */
function isMod ($db = null, $uid = null) {
    
    if($db != null && $uid != null) {
        $auth = getAuthority($db, $uid);
        return $auth == "Moderator" || $auth == "SuperMod";
    }
    else if (loggedIn()){
        return $_SESSION['authority'] == "Moderator" || $_SESSION['authority'] == "SuperMod";
    }
    else {
        return false;
    }

}

/**
 * Determine if the given user is a Super Moderator.
 * @author Mark McKelvy
 * @param dbinfo $db The database to query
 * @param string $uid The user id to search for.
 * @return boolean True if authority matches super moderator.
 */
function isSuperMod($db, $uid) {
    $auth = getAuthority($db, $uid);
    return $auth == "SuperMod";
}

/**
 * http://phpsec.org/articles/2005/password-hashing.html
 * @param $p_plainText
 * @param $p_salt
 * @return unknown_type array containing the salt and hash
 */
function generateHash($p_plainText, $p_salt = null) {
    if ($p_salt === null) {
        $p_salt = substr(md5(uniqid(rand(), true)), 0, SALT_LENGTH);
    }
    else {
        $p_salt = substr($p_salt, 0, SALT_LENGTH);
    }

    return array($p_salt, sha1($p_salt . $p_plainText));
}

/**
 * Query the database and get all the data from the user table
 * @author Charles LeDoux
 * @param $db The database to query
 * @param p_id The id of the user.  Used to retrieve user from db.
 * @return unkown_type an array containing the user's information if successful
 * indexed by column name, false otherwise
 */
function getUserData($db, $p_id) {

    $query="SELECT * FROM user WHERE id=:id;";
    $statement=$db->prepareStmt($query);
    $statement->execute(array(":id" => $p_id));
    return $statement->fetch(PDO::FETCH_ASSOC);
}

/**
 * Insert a new user into the database.
 * @author Mark McKelvy
 * @param dbinfo $db The database to insert the user into
 * @param array $p_user_data An array containing at least the following keys:
 * (firstname, lastname, email, password, status, hash, salt, type, authority, alt_email, phone,
 * aliases, helpfulness, num_posts, show_email, notify)
 * @return int The ID of the newly inserted user or null if unsucessfull.
 */
function addUserData($db, $p_user_data) {
    $q = "INSERT INTO user (firstname, lastname, email, password, status, hash, salt, type, " .
        "authority, alt_email, phone, aliases, helpfulness, num_posts, show_email, notify) " .
        "VALUES (:firstname, :lastname, :email, :password, :status, :hash, :salt, :type, " .
        ":authority, :alt_email, :phone, :aliases, :helpfulness, :num_posts, :show_email, :notify)";

    if (!usernameExists($db, $p_user_data['email'])) {
        $stmt = $db->prepareStmt($q);
        $stmt->execute(array(
            ':firstname' => $p_user_data['firstname'],
            ':lastname' => $p_user_data['lastname'],
            ':email' => $p_user_data['email'],
            ':password' => $p_user_data['password'],
            ':status' => $p_user_data['status'],
            ':hash' => $p_user_data['hash'],
            ':salt' => $p_user_data['salt'],
            ':type' => $p_user_data['type'],
            ':authority' => $p_user_data['authority'],
            ':alt_email' => $p_user_data['alt_email'],
            ':phone' => $p_user_data['phone'],
            ':aliases' => $p_user_data['aliases'],
            ':helpfulness' => $p_user_data['helpfulness'],
            ':num_posts' => $p_user_data['num_posts'],
            ':show_email' => $p_user_data['show_email'],
            ':notify' => $p_user_data['notify']
        ));

        if ($stmt->rowCount()) {
            return getUserID($db, $p_user_data['email']);
        }
    }
    return null;
}

/**
 * Updates user table for specified user.
 *
 * Takes the keys of $p_values and uses them as the column names to update.  Any
 * column names not in the user table will be ignored.
 *
 * @author Charles LeDoux
 * @param dbinfo $db The database to update
 * @param int $p_id The id of the user being updated
 * @param array $p_values Associative indexed array.  Keys are column names to be
 * updated, values are the columns new value.
 * @return bool true on success, false on fail
 */
function updateUser($db, $p_id, $p_values) {
//Extract the available column names from the database
    $query="SELECT * FROM user LIMIT 1;";
    $statement=$db->prepareStmt($query);
    $statement->execute();
    $result=$statement->fetch(PDO::FETCH_ASSOC);
    $columns=array_keys($result);
    $statement=null;
    $result=null;

    //Remove any invalid columns from the parameter
    $columns=array_keys($p_values);
    foreach($p_values as $column) {
        if (!in_array($column, $columns)) {
            unset($p_values[$column]);
        }
    }
    $columns=null;

    if(count($p_values)) {
    //Build the update query
        $query="UPDATE user SET";
        foreach($p_values as $column=>$value) {
            $query=$query." $column=:$column,";
        }
        $query=substr($query, 0, strlen($query)-1); //Remove trailing ,
        $query=$query." WHERE id='$p_id';";

        //Prepare the statement and execute the query
        $statement=$db->prepareStmt($query);
        if($statement) {
            return $statement->execute($p_values);
        }
    }
    return false;
}

/**
 * Update user's authority.
 *
 * @author Charles LeDoux
 * @param dbinfo $db database to query
 * @param int $p_id id of the user
 * @param string $p_authority new authority of user.  Must be None, Moderator, SuperMod
 * @return bool success or failure of update
 */
function updateUserAuthority($db, $p_id, $p_authority) {
    $query="UPDATE user SET authority = ? WHERE id = ?;";
    $statement = $db->prepareStmt($query);
    if(uidExists($db, $p_id) && preg_match("/None|Moderator|SuperMod/",$p_authority)) {
        return $statement->execute(array($p_authority, $p_id));
    }
    return false;
}

/**
 * Update user's type.
 *
 * @author Charles LeDoux
 * @param dbinfo $db database to query
 * @param int $p_id id of the user
 * @param string $p_type new type of user.  Must be Student,Faculty,Other
 * @return bool success or failure of update
 */
function updateUserType($db, $p_id, $p_type) {
    $query="UPDATE user SET type=? WHERE id=?;";
    $statement = $db->prepareStmt($query);
    if(uidExists($db, $p_id) && preg_match("/Student|Faculty|Other/", $p_type)) {
        return $statement->execute(array($p_type, $p_id));
    }
    return false;
}

/**
 * Update user's status.
 *
 * @author Charles LeDoux
 * @param dbinfo $db database to query
 * @param int $p_id id of the user
 * @param string $p_status new authority of user.
 * Must be Banned, NeedConfirm, Registered, Approved
 * @return bool success or failure of update
 */
function updateUserStatus($db, $p_id, $p_status) {
    $query="UPDATE user SET status=? WHERE id=?;";
    $statement = $db->prepareStmt($query);
    if(uidExists($db, $p_id) && preg_match("/Banned|NeedConfirm|Registered|Approved/", $p_status)) {
        return $statement->execute(array($p_status, $p_id));
    }
    return false;
}

/**
 * Update user's password.
 * @author Kevin Suir
 * @param dbinfo $db database to query
 * @param string $p_user email of the user
 * @param string $p_salt new salt of user.
 * @param string $p_hash new password hash of user.
 * @return bool success or failure of update
 */
function updateUserPassword($db, $p_user, $p_salt, $p_hash) {
    $query="UPDATE user SET salt=?, password=? WHERE email=?;";
    $statement = $db->prepareStmt($query);
    if(usernameExists($db, $p_user)) {
        return $statement->execute(array($p_salt, $p_hash, $p_user));
    }
    return false;
}

/**
 * Used to find the user with the 'hash' field matching the given hash, and update their
 * status as being registered (no longer needing email confirmation).
 * @author Mark McKelvy
 * @param dbinfo $db dbinfo object
 * @param string $p_hash A hash to be searched for in the user table in field 'hash'. This is used for the
 * registration process.
 * @return boolean True if the user's account was successfully updated.
 */
function confirmUser($db, $p_hash) {
    $q = "UPDATE user SET status = 'Registered', hash = '' WHERE hash = ?";
    if (hashExists($db, $p_hash)) {
        $stmt = $db->prepareStmt($q);
        $stmt->execute(array($p_hash));
        if ($stmt->rowCount()) {
            return true;
        }
    }
    return false;
}

/**
 Store a hash value for the reset password process.
 @author Kevin Suir
 @param dbinfo $db dbinfo object
 @param string $p_email email address
 @param string $p_hash hash value to store
 @return boolean true if query succeeds
 */
function setHash($db,$p_email,$p_hash) {
    $q = "UPDATE user SET hash=? WHERE email=?";
    $stmt = $db->prepareStmt($q);
    if(usernameExists($db, $p_email)) {
        $stmt->execute(array($p_hash, $p_email));
        if($stmt->rowCount()) {
            return true;
        }
    }
    return false;
}

/**
 Store a hash value for the reset password process.
 @author Kevin Suir
 @param dbinfo $db dbinfo object
 @param string $p_hash hash value to store
 @return string email address of user
 */
function getUserByHash($db,$p_hash) {
    $q = "SELECT email FROM user WHERE hash=?";
    if (hashExists($db, $p_hash)) {
        $stmt = $db->prepareStmt($q);
        if ($stmt->execute(array($p_hash))) {
            return $stmt->fetchColumn();
        }
    }
    return null;
}

/**
 * @author Kyle Nunez
 * @param $db dbinfo object
 * @return 2D array containing some information about each user that was created in the last NEW_ACCOUNT_INTERVAL days.
 *
 */
function lastCreatedUsers($db) {
    $q = "Select id, firstname, lastname, creation_date FROM user where creation_date > date('now','-".NEW_ACCOUNT_INTERVAL." day')";
    $statement = $db->prepareStmt($q);
    $statement-> execute();
    return $statement -> fetchAll();
}

/**
 * @author Kyle Nunez
 * @param $db dbinfo object
 * @param $p_status account's state:  "Banned", "Need Confirm", "Registered", or "Approved"
 * @return 2D array containing some informatiion about each user with certian state
 *
 */
function usersWithStatus($db,$p_status) {
    $q = "Select id, firstname, lastname, creation_date FROM user where status = ?";
    $statement = $db->prepareStmt($q);
    $statement-> execute(array($p_status));
    return $statement -> fetchAll();
}
/**
 * @author Kyle Nunez
 * @param $db dbinfo object
 * @return 2D array containing some informatiion about each user that has logged in recently.
 *
 */
function recentUsersLoggedIn($db) {
    $q = "Select id, firstname, lastname, creation_date FROM user where last_login > date('now','-".RECENT_LOGIN_INTERVAL." day')";
    $statement = $db->prepareStmt($q);
    $statement-> execute();
    return $statement -> fetchAll();
}

/**
 * Get the type of the given content id.
 * @author Mark McKelvy
 * @date Mar 12, 2010
 * @param dbinfo $db database abstraction object
 * @param int $content_id The ID of the content to retrieve the type for.
 */
function getContentType($db, $content_id) {
    $q = "SELECT type FROM content WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($content_id));
    return $stmt->fetchColumn();
}

/**
 * Determine if the given content id exists in the database.
 * @author Mark McKelvy
 * @date Mar. 20, 2010
 * @param dbinfo $db dbinfo object
 * @param id $id content id
 * @return boolean True if uid is found, false otherwise
 */
function contentIDExists($db, $id) {
    $q = "SELECT count(*) FROM content WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    if ($stmt->execute(array($id))) {
        if ($stmt->fetchColumn() == 1) {
            return true;
        }
        return false;
    }
    return false;
}

/**
 * Set a specific content node to be published.
 * @author Mark McKelvy
 * @date Mar. 27, 2010
 * @param dbinfo $db dbinfo object
 * @param id $id content id
 * @param boolean $is_published Flag whether the content should be published or not.
 * @return boolean True if successful, false otherwise.
 */
function setPublished($db, $content_id, $is_published) 
{
    if (!contentIDExists($db, $content_id))
        return false;
    $q = "UPDATE content SET published = ? WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array(
        ($is_published)? 1 : 0,
        $content_id
    ));
    if ($stmt->rowCount() == 1)
        return true;
    return false;
}

/**
 * Determine if a specific content node is published.
 * @author Mark McKelvy
 * @date Mar. 27, 2010
 * @param dbinfo $db dbinfo object
 * @param id $id content id
 * @return boolean True if published, false otherwise.
 */
function isPublished($db, $content_id) 
{
    $q = "SELECT published FROM content where id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($content_id));
    return ($stmt->fetchColumn() == 1)? true : false;
}

/**
 * Allows a user to like or dislike content. If entry does not exist, a new entry is inserted into
 * the database, otherwise the current entry is updated.
 * @author Mark McKelvy
 * @date Mar 23, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user liking the content.
 * @param int $content_id The id of the content to be liked
 * @param boolean $likes True if the user likes the content, false if the user dislikes the content.
 * @return boolean True if successful, false otherwise.
 */
function userLikesContent($db, $user_id, $content_id, $likes) 
{
    if (!uidExists($db, $user_id))
        return false;
    if (!contentIDExists($db, $content_id))
        return false;
    if (doesUserLikeContent($db, $user_id, $content_id) == 0) 
    {	// Entry is not currently in the database.
        $q = "INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (?, ?, ?)";
        $stmt = $db->prepareStmt($q);
        $stmt->execute(array(
            $user_id,
            $content_id,
            ($likes)? 1 : 0
        ));
        return ($stmt->rowCount() == 1);
    }
    else 
    {	// Entry is in the database and needs to be updated.
        $q = "UPDATE user_likes_content SET likes = ? WHERE user_id = ? AND content_id = ?";
        $stmt = $db->prepareStmt($q);
        $stmt->execute(array(
            ($likes)? 1 : 0,
            $user_id,
            $content_id
        ));
        return ($stmt->rowCount() == 1);
    }
}

/**
 * Determine whether the user likes, dislikes, or has no opinion on content.
 * @author Mark McKelvy
 * @date Mar 23, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user liking content.
 * @param int $content_id The id of the content to be liked.
 * @return int 1 if the user likes the content, -1 if the user dislikes the content, 0 if there is no
 * 	entry.
 */
function doesUserLikeContent($db, $user_id, $content_id) 
{
    $q = "SELECT likes FROM user_likes_content WHERE user_id = ? AND content_id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($user_id, $content_id));
    $likes = $stmt->fetchColumn();
    if ($likes == "")
        return 0;
    if ($likes == 0)
        return -1;
    return 1;
}

/**
 * Get the number of likes for a specific content id.
 * @author Mark McKelvy
 * @date Mar 26, 2010
 * @param dbinfo $db database abstraction object
 * @param int $content_id The id of the content to retrieve "likes" information for.
 * @return int A count of the number of likes the specified content id has.
 */
function getNumberOfLikes($db, $content_id) 
{
    $q = "SELECT
		count(*)
		FROM content, user_likes_content 
		WHERE 
		content.id = content_id AND 
		user_likes_content.likes = 1 AND
		content.id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($content_id));
    return $stmt->fetchColumn();
}

/**
 * Change the helpfulness of a specific content node by the given amount.
 * @author Mark McKelvy
 * @date Mar 23, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user rating the content.
 * @param int $content_id The id of the content to rated.
 * @param int $delta_helpfulness Amount to increase (or decrease) the helpfulness rating by.
 * @return boolean True if successful, false otherwise.
 */
function rateContent($db, $user_id, $content_id, $delta_helpfulness) 
{
    if (!uidExists($db, $user_id) || 
    	!contentIDExists($db, $content_id) || 
    	hasUserRatedContent($db, $user_id, $content_id)) 
        return false;
    $rating = getContentRating($db, $content_id);
    $q = "UPDATE content SET helpfulness = ? WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array(
        $rating + $delta_helpfulness,
        $content_id
    ));
    if ($stmt->rowCount() != 1)
    	return false;
    
    $q = "INSERT INTO user_rates_content (user_id, content_id) VALUES (?, ?)";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($user_id, $content_id));
    return ($stmt->rowCount() == 1)? true : false;
}

/**
 * Check if user with id $p_uid has given content with $p_cid a helpfulness rating.
 * @author Mark McKelvy
 * @date Mar 29, 2010
 * @param dbinfo $db The database link
 * @param int $p_uid The user id
 * @param int $p_cid The content id
 * @return bool True if user has rated content
 */
function hasUserRatedContent($db, $p_uid, $p_cid)
{
	$q = "SELECT count(*) FROM user_rates_content WHERE user_id = ? AND content_id = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($p_uid, $p_cid));
	
    return ($stmt->fetchColumn() == 1)? true : false;
}

/**
 * Get the helpfulness rating of a given content id.
 * @author Mark McKelvy
 * @date Mar 23, 2010
 * @param dbinfo $db database abstraction object
 * @param int $content_id The id of the content to fetch the rating form.
 * @return int The helpfulness rating of the given content if it exists or null.
 */
function getContentRating($db, $content_id) 
{
    if (!contentIDExists($db, $content_id))
        return null;
    $q = "SELECT helpfulness FROM content WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    if (!$stmt->execute(array($content_id)))
        return null;
    $rating = $stmt->fetchColumn();
    if (!empty($rating))
        return $rating;
    return 0;
}

/**
 * Allows a user to subscribe or unsubscribe to content.
 * @author Mark McKelvy
 * @date Mar 27, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user subscribing the content.
 * @param int $content_id The id of the content to be subscribed to.
 * @param boolean $subscribe True if the user wishes to subscribe, false if the user wishes to unsubscribe.
 * @return boolean If $subscribe is true, then returns true if the user is subscribed to the content.
 *	If $subscribe is false, then returns true if the user is unsubscribed to the content. Returns
 *	false otherwise.
 */
function userSubscribesContent($db, $user_id, $content_id, $subscribe) 
{
    if (!uidExists($db, $user_id) || !contentIDExists($db, $content_id))
        return false;

    if (	($subscribe && isUserSubscribedToContent($db, $user_id, $content_id)) ||
        (!$subscribe && !isUserSubscribedToContent($db, $user_id, $content_id))	)
        return true;


    if ($subscribe) 
    {	// Entry is not currently in the database.
        $q = "INSERT INTO user_subscribes_content (user_id, content_id) VALUES (?, ?)";
        $stmt = $db->prepareStmt($q);
        $stmt->execute(array(
            $user_id,
            $content_id
        ));
        return ($stmt->rowCount() == 1);
    }
    else 
    {	// Entry is in the database and needs to be deleted.
        $q = "DELETE FROM user_subscribes_content WHERE user_id = ? AND content_id = ?";
        $stmt = $db->prepareStmt($q);
        $stmt->execute(array(
            $user_id,
            $content_id
        ));
        return ($stmt->rowCount() == 1);
    }
}

/**
 * Determine if the specified user is subscribed to the given content id.
 * @author Mark McKelvy
 * @date Mar 27, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user.
 * @param int $content_id The id of the content to determine if subscribed to.
 * @return boolean True if the user is subscribed, false otherwise.
 */
function isUserSubscribedToContent($db, $user_id, $content_id) 
{
    if (!uidExists($db, $user_id) || !contentIDExists($db, $content_id))
        return false;

    $q = "SELECT count(*) FROM user_subscribes_content WHERE user_id = ? AND content_id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($user_id, $content_id));
    return ($stmt->fetchColumn() == 1)? true : false;
}

/**
 * Get the list of content ids that a user is subscribed to.
 * @author Mark McKelvy
 * @date Mar 27, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user to retrieve subscriptions for.
 * @return array An array that is integer indexed containing for each value an array with at least
 * 	the following keys:
 * 	'ContentID'		-- id of the content subscribed to
 * 	'Title'			-- title of the content subscribed to
 */
function getUsersContentSubscriptions($db, $user_id) 
{
    if (!uidExists($db, $user_id))
        return array();
    $q = "SELECT 
    content_id as ContentID,
    title as Title
	FROM user_subscribes_content, content
	WHERE
	user_id = ? AND
	content_id = content.id
	ORDER BY content_id";
    $stmt = $db->prepareStmt($q);
    if (!$stmt->execute(array($user_id)))
        return array();
    return $stmt->fetchAll();
}

/**
 * Get the list of users who are subscribed to a specific content.
 * @author Mark McKelvy
 * @date Mar 27, 2010
 * @param int $content_id The id of the content to retrieve user subscriptions for.
 * @returnAn array that is integer indexed containing for each value an array with at least
 * 	the following keys:
 * 	'UserID'		-- id of the user subscribed to this content
 */
function getContentSubscribers($db, $content_id) 
{
    if (!contentIDExists($db, $content_id))
        return array();
    $q = "SELECT user_id as UserID
	FROM user_subscribes_content
	WHERE
	content_id = ?
	ORDER BY user_id";
    $stmt = $db->prepareStmt($q);
    if (!$stmt->execute(array($content_id)))
        return array();
    return $stmt->fetchAll();
}

/**
 * Allows a user to bookmark or unbookmark content.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user bookmarking the content.
 * @param int $content_id The id of the content to be bookmarked.
 * @param boolean $bookmark True if the user wishes to bookmark, false if the user wishes to unbookmark.
 * @return boolean If $bookmark is true, then returns true if the content is now bookmarked
 *	If $bookmark is false, then returns true if the content is now unbookmarked. Returns
 *	false otherwise.
 */
function userBookmarksContent($db, $user_id, $content_id, $bookmark) 
{
    if (!uidExists($db, $user_id) || !contentIDExists($db, $content_id))
        return false;

    if (	($bookmark && hasUserBookmarkedContent($db, $user_id, $content_id)) ||
        (!$bookmark && !hasUserBookmarkedContent($db, $user_id, $content_id))	)
        return true;


    if ($bookmark) 
    {	// Entry is not currently in the database.
        $q = "INSERT INTO bookmarked (user_id, content_id) VALUES (?, ?)";
        $stmt = $db->prepareStmt($q);
        $stmt->execute(array(
            $user_id,
            $content_id
        ));
        return ($stmt->rowCount() == 1);
    }
    else 
    {	// Entry is in the database and needs to be deleted.
        $q = "DELETE FROM bookmarked WHERE user_id = ? AND content_id = ?";
        $stmt = $db->prepareStmt($q);
        $stmt->execute(array(
            $user_id,
            $content_id
        ));
        return ($stmt->rowCount() == 1);
    }
}

/**
 * Get the list of content ids that a user has bookmarked.
 * TODO unit test
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user to retrieve bookmarks for.
 * @return array An array that is integer indexed containing for each value an array with at least
 * 	the following keys:
 * 	'ContentID'		-- id of the content bookmarked to
 * 	'Title'			-- title of the content bookmarked
 * 	'Type'			-- the type of content that is bookmarked
 */
function getUsersBookmarkedContent($db, $user_id) 
{
    if (!uidExists($db, $user_id))
        return array();
    $q = "SELECT 
    content_id as ContentID,
    title as Title,
    type as Type
	FROM bookmarked, content
	WHERE
	user_id = ? AND
	content_id = content.id
	ORDER BY content_id";
    $stmt = $db->prepareStmt($q);
    if (!$stmt->execute(array($user_id)))
        return array();
    return $stmt->fetchAll();
}

/**
 * Determine if the specified user has bookmarked the given content id.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user.
 * @param int $content_id The id of the content to determine if has bookmarked.
 * @return boolean True if the user has bookmarked content, false otherwise.
 */
function hasUserBookmarkedContent($db, $user_id, $content_id) 
{
    if (!uidExists($db, $user_id) || !contentIDExists($db, $content_id))
        return false;

    $q = "SELECT count(*) FROM bookmarked WHERE user_id = ? AND content_id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($user_id, $content_id));
    return ($stmt->fetchColumn() == 1)? true : false;
}

/**
 * Allows a user to have read content.
 * @author Mark McKelvy
 * @date Mar 29, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user reading the content or 0 if user is not logged in.
 * @param int $content_id The id of the content to be read.
 * @return boolean True if successful, false otherwise.
 */
function userReadContent($db, $user_id, $content_id)
{
	if ($user_id != 0 && !uidExists($db, $user_id))
		return false;
	if (!contentIDExists($db, $content_id))
		return false;
	$q = "INSERT INTO read (user_id, content_id) VALUES (?, ?)";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($user_id, $content_id));
	
	return ($stmt->rowCount() == 1)? true : false;	
}

/**
 * Get a list of read history for a user.
 * @author Mark McKelvy
 * @date Mar 29, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id User to retrieve read history.
 * @param SortOrder $order The sorting order of the results, by date.
 * @return array An array that is integer indexed and for each value contains an array with at least
 * 	the following keys:
 * 	'ContentID' 		-- id of the content that was read
 * 	'Date'				-- date (timestamp) that the content was read.
 * 	'Type'				-- type of content read
 * 	'Title'				-- title of content read
 */
function getReadHistoryForUser($db, $user_id, $order = SortOrder::ASC)
{
	if (!uidExists($db, $user_id))
		return array();
		
	$order_by = "";

    if ($order == SortOrder::ASC) 
    {
		$order_by = "asc";
    }
    else if ($order == SortOrder::DESC) 
    {
		$order_by = "desc";
    }
        
    $q = "SELECT content_id as ContentID, read_date as Date, type as Type, title as Title
    FROM read, content
    WHERE 
    user_id = ? AND
    content_id = content.id
    ORDER BY read_date $order_by";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($user_id));
    return $stmt->fetchAll();
}

/**
 * Get a list of every user id that has read this content.
 * @author Mark McKelvy
 * @date Mar 29, 2010
 * @param dbinfo $db database abstraction object
 * @param int $content_id Id of the content to get readers for.
 * @return array An array that is integer indexed and for each value contains an array with at least
 * 	the following keys:
 * 	'UserID'			-- id of a user who has read this content at least once.
 */
function getUniqueReadersOfContent($db, $content_id)
{
	if (!contentIDExists($db, $content_id))
		return array();
		
	$q = "SELECT DISTINCT user_id as UserID
	FROM read
	WHERE content_id = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($content_id));
	return $stmt->fetchAll();
}

/**
 * Change the helpfulness of a user.
 * @author Mark McKelvy
 * @date Mar 29, 2010
 * @param dbinfo $db database abstraction object
 * @param int $rater_id The id of the user rating the content.
 * @param int $rated_id The id of the content to rated.
 * @param int $delta_helpfulness Amount to increase (or decrease) the helpfulness rating by.
 * @return boolean True if successful, false otherwise.
 */
function rateUser($db, $rater_id, $rated_id, $delta_helpfulness) {
    if (!uidExists($db, $rater_id) || 
    	!uidExists($db, $rated_id) || 
    	$rater_id == $rated_id ||
    	hasUserRatedUser($db, $rater_id, $rated_id)) 
        return false;
    $rating = getUserRating($db, $rated_id);
    $q = "UPDATE user SET helpfulness = ? WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array(
        $rating + $delta_helpfulness,
        $rated_id
    ));
    if ($stmt->rowCount() != 1)
    	return false;
    
    $q = "INSERT INTO user_rates_user (rater_id, rated_id) VALUES (?, ?)";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($rater_id, $rated_id));
    return ($stmt->rowCount() == 1)? true : false;
}

/**
 * Check if a user has already rated another user
 * @author Mark McKelvy
 * @date Mar 29, 2010
 * @param dbinfo $db The database link
 * @param int $rater_id The user id
 * @param int $rated_id The content id
 * @return bool True if rater has rated 'rated'.
 */
function hasUserRatedUser($db, $rater_id, $rated_id){
	$q = "SELECT count(*) FROM user_rates_user WHERE rater_id = ? AND rated_id = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($rater_id, $rated_id));
	
    return ($stmt->fetchColumn() == 1)? true : false;
}

/**
 * Get the helpfulness rating of a given user.
 * @author Mark McKelvy
 * @date Mar 29, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user to fetch the rating from.
 * @return int The helpfulness rating of the given user if it exists or null.
 */
function getUserRating($db, $user_id) {
    if (!uidExists($db, $user_id))
        return null;
    $q = "SELECT helpfulness FROM user WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    if (!$stmt->execute(array($user_id)))
        return null;
    $rating = $stmt->fetchColumn();
    if (!empty($rating))
        return $rating;
    return 0;
}

/**
 * Used to determine if the given category name already exists in the database.
 * @author Mark McKelvy
 * @date Mar 12, 2010
 * @param dbinfo $db database abstraction object
 * @param string $name The name of the category.
 * @return boolean True if the category name is found, false otherwise.
 */
function categoryExists($db, $name) 
{
    $q = "SELECT count(*) FROM category WHERE name = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($name));
    if ($stmt->fetchColumn() >= 1) 
    {
        return true;
    }
    return false;
}

/**
 * Used to determine if the given category id already exists in the database.
 * @author Mark McKelvy
 * @date Mar 12, 2010
 * @param dbinfo $db database abstraction object
 * @param int $id The id of the category.
 * @return boolean True if the category id is found, false otherwise.
 */
function categoryIdExists($db, $id) 
{
    $q = "SELECT count(*) FROM category WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($id));
    if ($stmt->fetchColumn() == 1) 
    {
        return true;
    }
    return false;
}

/**
 * Used to retrieve the category name from the given id.
 * @author Mark McKelvy
 * @date Mar 12, 2010
 * @param dbinfo $db database abstraction object
 * @param  int $id The id of the category.
 * @return string The name of the category associated with the given id or null.
 */
function getCategoryName($db, $category_id) 
{
    if (!categoryIdExists($db, $category_id)) 
    {
        return null;
    }

    $q = "SELECT name FROM category WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($category_id));

    return $stmt->fetchColumn();
}

/**
 * Used to retrieve the category id for the given category name. Note, this assumes that multiple
 * categories of the same name will not be in the database.
 * @author Mark McKelvy
 * @date Mar 12, 2010
 * @param dbinfo $db database abstraction object
 * @param string $category_name The name of the category.
 * @return int The lowest id of the category associated with the given name or null.
 */
function getCategoryId($db, $category_name) 
{
    if (!categoryExists($db, $category_name)) 
    {
        return null;
    }

    $q = "SELECT id FROM category WHERE name = ? ORDER BY id";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($category_name));

    return $stmt->fetchColumn();
}

/**
 * Used to add a new category to the database by the given name and optional parent category id.
 * @author Mark McKelvy
 * @date Mar 12, 2010
 * @param dbinfo $db database abstraction object
 * @param string $name The name of the new category.
 * @param int $parent_id If specified, the id of the parent category that this is the child of.
 * @return boolean True if successful, false otherwise.
 */
function addCategory($db, $name, $parent_id = null) 
{
    if (categoryExists($db, $name)) 
    {
        return false;
    }

    if ($parent_id == null) 
    {
        $q = "INSERT INTO category (name) VALUES (?)";
        $stmt = $db->prepareStmt($q);
        if ($stmt->execute(array($name))) 
        {
            return true;
        }
        else 
        {
            return false;
        }
    }
    else if (categoryIdExists($db, $parent_id)) 
    {
		$q = "INSERT INTO category (name, parent_id) VALUES (?, ?)";
		$stmt = $db->prepareStmt($q);
        if ($stmt->execute(array($name, $parent_id))) 
			return true;
		else
			return false;
	}
	else
		return false;
}

/**
 * Used to determine if the given category has children associated with it.
 * @author Mark McKelvy
 * @date Mar 12, 2010
 * @param dbinfo $db database abstraction object
 * @param int $category_id The category id to use.
 * @return boolean True if any categories have their parent id as the specified category id.
 */
function categoryHasChildren($db, $category_id) 
{
    $q = "SELECT COUNT(*) FROM category WHERE parent_id = ?";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($category_id));
    if ($stmt->fetchColumn() >= 1) 
    {
        return true;
    }
    return false;
}

/**
 * Used to remove a category by the given name. Removes the category of the lowest id matching
 * the given name.
 * @author Mark McKelvy
 * @date Mar 12, 2010
 * @param dbinfo $db database abstraction object
 * @param string $name Name of the category to remove.
 * @return boolean True if the specified category was removed, false otherwise.
 */
function removeCategoryByName($db, $name) 
{
	$id = getCategoryId($db, $name);
    return removeCategoryById($db, $id);
}

/**
 * Used to remove a category by the given category id.
 * @author Mark McKelvy
 * @date Mar 12, 2010
 * @param dbinfo $db database abstraction object
 * @param int $id The id of the category to remove.
 * @return boolean True if the specified category was removed, false otherwise.
 */
function removeCategoryById($db, $id) 
{
    if (categoryHasChildren($db, $id)) 
    {
        return false;
    }

    $q = "DELETE FROM category WHERE id = ?";
    $stmt = $db->prepareStmt($q);
    if ($stmt->execute(array($id))) 
    {
        return true;
    }
    return false;
}

/**
 * Used to rename a category.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param int $id The id of the category to rename.
 * @param string $new_name The new name of the category
 * @return boolean True if successful, false otherwise.
 */
function renameCategory($db, $id, $new_name)
{
	$q = "UPDATE category SET name = ? WHERE id = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($new_name, $id));
	return ($stmt->rowCount() == 1)? true : false;
}


/**
 * Get the categories that a specific content is listed in.
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @param dbinfo $db Database abstraction object.
 * @param int $content_id The content that you wish to find categories for.
 * @return array An array that is integer indexed and for each value contains an array with at least
 * the following keys:
 * 	'CategoryID',
 * 	'CategoryName'
 */
function getCategoriesOfContent($db, $content_id)
{
	$q = "SELECT 
		id as CategoryID, 
		name as CategoryName 
		FROM category, content_category
		WHERE 
		content_category.content_id = ? AND
		content_category.category_id = category.id";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($content_id));
	return $stmt->fetchAll();	
}

/**
 * Test if a course exists in the database.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param string $crs_id The id of the course
 * @return boolean True if it exists.
 */
function courseExists($db, $crs_id)
{
	$q = "SELECT count(*) FROM courses WHERE id = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($crs_id));
	return ($stmt->fetchColumn() == 1)? true : false;
}

/**
 * Add a new course to the database
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param string $crs_id The id of the course.
 * @param string $crs_name The name of the course.
 * @return boolean True if it was added.
 */
function addCourse($db, $crs_id, $crs_name)
{
	if (courseExists($db, $crs_id) || strlen($crs_name) < 1)
		return false;
	$q = "INSERT INTO courses (id, name) VALUES (?, ?)";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($crs_id, $crs_name));
	return ($stmt->rowCount() == 1)? true : false;
}

/**
 * Remove a course from the database.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param string $crs_id The id of the course.
 * @return boolean True if it was removed.
 */
function removeCourse($db, $crs_id)
{
	if (!courseExists($db, $crs_id))
		return false;
		
	$q = "DELETE FROM courses WHERE id = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($crs_id));
	return ($stmt->rowCount() == 1)? true : false;
}

/**
 * Get the name of a specific course
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param string $crs_id The id of the course.
 * @return string The name of the course if it exists or the empty string.
 */
function getCourseName($db, $crs_id)
{
	if (!courseExists($db, $crs_id))
		return "";
		
	$q = "SELECT name FROM courses WHERE id = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($crs_id));
	return $stmt->fetchColumn();
}

/**
 * Change the name of a specific course.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param string $crs_id The id of the course.
 * @param string $new_crs_name New course name for the given course.
 * @return boolean True if the name was changed.
 */
function renameCourse($db, $crs_id, $new_crs_name)
{
	if (!courseExists($db, $crs_id) || strlen($new_crs_name) < 1)
		return false;
	$q = "UPDATE courses SET name = ? WHERE id = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($new_crs_name, $crs_id));
	return ($stmt->rowCount() == 1)? true : false;
}

/**
 * Get a listing of all the courses in the system.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @return array An array that is integer indexed and for each value contains an array with the
 * following keys:
 * 	'CourseID'
 * 	'CourseName'
 */
function getCourses($db)
{
	$q = "SELECT id as CourseID, name as CourseName FROM courses ORDER BY id";
	$stmt = $db->prepareStmt($q);
	$stmt->execute();
	return $stmt->fetchAll();
}

/**
 * Test if an organization exists in the database.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param string $org_name The name of the organization
 * @return boolean True if it exists.
 */
function organizationExists($db, $org_name)
{
	$q = "SELECT count(*) FROM organization WHERE name = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($org_name));
	return ($stmt->fetchColumn() == 1)? true : false;
}

/**
 * Add a new organization to the database
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param string $org_data An array with at least the following keys:
 * 	'Name'		-- name of the organization
 * 	'Desc'		-- description of the organization
 * 	'Tags'		-- tags for the organization
 * @return boolean True if it was added.
 */
function addOrganization($db, $org_data)
{
	if (!isset($org_data['Name']) || !isset($org_data['Desc']) || !isset($org_data['Tags']))
		return false;
		
	$org_name = $org_data['Name'];
	$org_desc = $org_data['Desc'];
	$org_tags = $org_data['Tags'];
	
	if (organizationExists($db, $org_name) || strlen($org_name) < 1)
		return false;
	$q = "INSERT INTO organization (name, description, tags) VALUES (?, ?, ?)";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($org_name, $org_desc, $org_tags));
	return ($stmt->rowCount() == 1)? true : false;
}

/**
 * Remove an organization from the database.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param string $org_name The name of the organization.
 * @return boolean True if it was removed.
 */
function removeOrganization($db, $org_name)
{
	if (!organizationExists($db, $org_name))
		return false;
		
	$q = "DELETE FROM organization WHERE name = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($org_name));
	return ($stmt->rowCount() == 1)? true : false;
}

/**
 * Get the information for a specific organization
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param string $org_name The name of the organization.
 * @return array An array with at least
 * 	the following keys (or null if it doesn't exist):
 * 	'Desc'		-- description of the organization
 * 	'Tags'		-- tags for the organization
 */
function getOrganizationInfo($db, $org_name)
{
	if (!organizationExists($db, $org_name))
		return null;
	$q = "SELECT description as Desc, tags as Tags FROM organization WHERE name = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($org_name));
	return $stmt->fetch();
}

/**
 * Set the information for a specific organization
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @param string $org_name The name of the organization.
 * @param array $org_data An array with at least the following keys:
 * 	'Desc'		-- description of the organization
 * 	'Tags'		-- tags for the organization
 * @return boolean True if successful, false otherwise.
 */
function setOrganizationInfo($db, $org_name, $org_data)
{
	if (!organizationExists($db, $org_name) ||
		!isset($org_data['Desc']) ||
		!isset($org_data['Tags']))
		return false;
	$q = "UPDATE organization SET description = ?, tags = ? WHERE name = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($org_data['Desc'], $org_data['Tags'], $org_name));
	return ($stmt->rowCount() == 1)? true : false;
}

/**
 * Get a listing of all the organizations in the system.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @param dbinfo $db database abstraction object
 * @return array An array that is integer indexed and for each value contains an array with at least
 * the following keys:
 * 	'Name'		-- name of the organization
 * 	'Desc'		-- description of the organization
 * 	'Tags'		-- tags for the organization
 */
function getOrganizations($db)
{
	$q = "SELECT name as Name, description as Desc, tags as Tags FROM organization ORDER BY name";
	$stmt = $db->prepareStmt($q);
	$stmt->execute();
	return $stmt->fetchAll();
}

/**
 * Rate both content and user.
 * Calls rateContent() and rateUser().
 * No need to test this function as it will work if the functions it calls work
 * properly
 * @author Charles LeDoux
 * @param dbinfo $db The database link
 * @param int $user_id The id of the user to rated.
 * @param int $content_id The id of the content to rated.
 * @param int $delta_helpfulness Amount to increase (or decrease) the helpfulness rating by.
 * @param int $rater_id The id of the user rating the content.
 * @return boolean True if successful, false otherwise.
 */
function rateBoth($db, $user_id, $content_id, $delta_helpfulness, $rater_id = -1){
    if(rateContent($db, $rater_id, $content_id, $delta_helpfulness)){
        return rateUser($db, $rater_id, $user_id, $delta_helpfulness);
    }
}

?>
