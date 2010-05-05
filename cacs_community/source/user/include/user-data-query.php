<?php
/**
 * Common database query functions for the user module.
 *
 * @author Mark McKelvy
 * @date Mar 30, 2010
 * @package user
 */

/**
 * Search parameters that should be bitwise ORed
 */
define('SEARCH_FIRST' , 1);
define('SEARCH_LAST' , SEARCH_FIRST <<2);
define('SEARCH_EMAIL' , SEARCH_FIRST <<3);
define('SEARCH_ALL' , SEARCH_FIRST | SEARCH_LAST | SEARCH_EMAIL);

/**
 * Search for users in the database, used for search box.
 * @author Mark McKelvy
 * @date Apr 13, 2010
 * @param dbinfo $db Database abstraction object
 * @param string $search The string to search for.
 * @param bits $search_parameters Bitwise OR of search preferences. Defined at top of this file.
 * @return array An array that is integer indexed and for each value is an array containing at least
 * 	the following keys:
 * 	'firstname'
 *  'lastname'
 *  'email'
 *  'type'
 *  'authority'
 *  'phone'
 *  'aliases'
 *  'helpfulness'
 *  'num_posts'
 *  'last_login'
 * 	'creation_date'
 */
function userSearch($db, $search, $search_parameters)
{
	if ($search_parameters == 0)
		return array();
		
	$data = searchUser($db, $search, $search_parameters);
	foreach ($data as $rowid => $row)
	{
		foreach ($row as $colid => $col)
		{
			if (is_numeric($colid))
				unset($data[$rowid][$colid]);
		}
		
		$id = $data[$rowid]['id'];
		$show_email = $data[$rowid]['show_email'];
		
		if (!$show_email)
			$data[$rowid]['email'] = "Not shown.";
			
		$data[$rowid]['firstname'] = href(PROFILE_LINK . "?id=" . $id, $data[$rowid]['firstname']);
		
		unset($data[$rowid]['id']);
		unset($data[$rowid]['password']);
		unset($data[$rowid]['status']);
		unset($data[$rowid]['hash']);
		unset($data[$rowid]['salt']);
		unset($data[$rowid]['alt_email']);
		unset($data[$rowid]['show_email']);
		unset($data[$rowid]['notify']);
	}
	
	return $data;
}

/**
 * Get the list of search options to display to the user.
 * @author Mark McKelvy
 * @date Apr 13, 2010
 * @return array An array of search options, integer indexed, where each value is a search option
 * 	and an array containing at least the following keys:
 * 	'GetVar'	-- get variable to use
 * 	'Value'		-- the value to submit
 * 	'Display'	-- the text to display to the user
 * 	'Selected'	-- is this option selected?
 * 	'Param'		-- bitwise search parameter corresponding to this option (will be bitwise ORed)
 */
function userGetSearchOptions()
{
	$search_opts = array();
	$search_opts[] = array(
		'GetVar' => 'userFN',
		'Value' => 1,
		'Display' => "Firstname",
		'Selected' => 1,
		'Param' => SEARCH_FIRST
	);
	$search_opts[] = array(
		'GetVar' => 'userLN',
		'Value' => 1,
		'Display' => "Lastname",
		'Selected' => 1,
		'Param' => SEARCH_LAST
	);
	$search_opts[] = array(
		'GetVar' => 'userE',
		'Value' => 1,
		'Display' => "Email",
		'Selected' => 1,
		'Param' => SEARCH_EMAIL
	);
	
	return $search_opts;
}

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
function userGetRecent($db)
{
	$data = array();
	
	// Recently created user accounts
	$new_users = lastCreatedUsers($db);
	$recent_data = array("New users");
	$recent_data[] = array("Name", "Created on");
	foreach ($new_users as $user)
	{
		$recent_data[] = array(
			href(PROFILE_LINK . "?id=" . $user['id'], $user['firstname'] . " " . $user['lastname']),
			$user['creation_date']
		);
	}
	if (count($new_users) != 0)
	{
		$data[] = $recent_data;
	}	
	
	// Recently logged in users
	$recent_users = recentUsersLoggedIn($db);
	$recent_data = array("Recently logged in users");
	$recent_data[] = array("Name", "Last login");
	
	foreach ($recent_users as $user)
	{
		$recent_data[] = array(
			href(PROFILE_LINK . "?id=" . $user['id'], $user['firstname'] . " " . $user['lastname']),
			getLastLoginByID($db, $user['id'])
		);
	}
	if (count($recent_users) != 0)
		$data[] = $recent_data;
	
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
function userModGetRecent($db)
{
	$data = array();
	
	// Users needing email confirmation
	$new_users = usersWithStatus($db, "NeedConfirm");
	$recent_data = array("Users needing email confirmation");
	$recent_data[] = array("Name", "Created on");
	
	foreach ($new_users as $user)
	{
		$recent_data[] = array(
			href(PROFILE_LINK . "?id=" . $user['id'], $user['firstname'] . " " . $user['lastname']),
			$user['creation_date']
		);
	}
	if (count($new_users) != 0)
		$data[] = $recent_data;
	
	// Recently logged in users
	$new_users = usersWithStatus($db, "Registered");
	$recent_data = array("Users needing moderator approval");
	$recent_data[] = array("Name", "Created on");
	
	foreach ($new_users as $user)
	{
		$recent_data[] = array(
			href(PROFILE_LINK . "?id=" . $user['id'], $user['firstname'] . " " . $user['lastname']),
			$user['creation_date']
		);
	}
	if (count($new_users) != 0)
		$data[] = $recent_data;
	
	return $data;
}

/**
 * Search the user table in the database by name and email.
 *
 * @author Charles LeDoux
 * @param dbinfo $db
 * @param string $p_search
 * @param bits $search_parameters Bitwise OR of search preferences. Defined at top of this file.
 * @return array The returned results from the search.  Each item in the array is
 * an array of the values in the columns indexed by number and column name
 */
function searchUser($db, $p_search, $search_parameters = SEARCH_ALL) 
{
	if (empty($p_search))
		return array();
 	$like_clauses = "";
 	$tokens = explode(" ", $p_search);
 	foreach ($tokens as $key => $token)
 		$tokens[$key] = "%$token%";
 	$token_count = count($tokens);
    $num_clauses = 0;

    if (($search_parameters & SEARCH_FIRST) === SEARCH_FIRST) 
    {
        if (!empty($like_clauses))
            $like_clauses = $like_clauses . " OR\n ";
        $like_clauses = $like_clauses . makeLikeClauses("firstname", $token_count);
        $num_clauses++;
    }
    if (($search_parameters & SEARCH_LAST) === SEARCH_LAST) 
    {
        if (!empty($like_clauses))
            $like_clauses = $like_clauses . " OR\n ";
        $like_clauses = $like_clauses . makeLikeClauses("lastname", $token_count);
        $num_clauses++;
    }
    if (($search_parameters & SEARCH_EMAIL) === SEARCH_EMAIL) 
    {
        if (!empty($like_clauses))
            $like_clauses = $like_clauses . " OR\n ";
        $like_clauses = $like_clauses . makeLikeClauses("email", $token_count);
        $num_clauses++;
    }
    
    $query = "SELECT * FROM user WHERE $like_clauses";
    $statement = $db->prepareStmt($query);
    $bind_array = array();
    for ($i = 0; $i < $num_clauses; $i++)
    	foreach ($tokens as $token)
    		$bind_array[] = $token;
    $statement->execute($bind_array);
    return $statement->fetchAll();
}

?>
