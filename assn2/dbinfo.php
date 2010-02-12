<?php
/**
 * @author 		Mark McKelvy
 * Date:		Feb-11-2009
 * Description:	Database wrapper class for making database queries.
 */

class dbinfo
{
	var $host; // database host
	var $user; // database user
	var $pass; // database password
	var $dbname; // database name
	var $dblink; // connection link
	var $debug; // debug mode enabled

	// Call this function to start the session
	// and initialize the variables
	function init ()
	{
		session_start ();
		$this->dbname = "mydb";
		$this->debug = true;
	}

	// Is debug enabled
	function debug ()
	{
		return $this->debug;
	}

	// Make a connection to the database
	// returns true if successful or false if not
	function connect ()
	{
		$success = 1;
		$this->dblink = new PDO("sqlite:".$this->dbname) or ($success = 0); 
		
		return $success;
	}

	// Close the connection to the database
	// usually call this at the end of a script
	function close ()
	{
		$this->dblink = null;
	}

	// Execute a query to the database and return the number of rows affected
	function exec ($q)
	{
		$count = $this->dblink->exec($q);
		return $count;
	}
	
	// Make a query to the database and return the result
	function query ($q)
	{
		if ($this->debug)
		{
			$result = $this->dblink->query($q) or die("Bad Query: ".print_r($this->dblink->errorInfo()));
		}	
		else
		{
			$result = $this->dblink->query($q);
		}
		return $result;
	}
	
	// escape a string for entry into the database
	function escape ($str)
	{
		return str_replace("'", "''", $str);
//		return sqlite_escape_string($str);
	}

	// Get the link associated with the database
	// not usually needed but added here for convenience
	function get_link ()
	{
		return $this->dblink;
	}

	// Attempt to login a user
	// Will return true if successful and false if not.
	// Additionally, will setup session vars for username
	// and admin or not
//	function login ($username, $password)
//	{
//		$result = $this->query ("select username, realname, is_admin from user
//where username = '$username' and password = '$password'");
//		if (mysql_num_rows ($result) == 0)
//		{
//			unset ($_SESSION['Username']);
//			unset ($_SESSION['Realname']);
//			unset ($_SESSION['Admin']);
//			mysql_free_result ($result);
//			return false;
//		}
//		else
//		{
//			$row = mysql_fetch_assoc ($result);
//			$_SESSION['Username'] = $row['username'];
//			$_SESSION['Admin'] = $row['is_admin'];
//			$_SESSION['Realname'] = $row['realname'];
//			mysql_free_result ($result);
//			$this->save_activity ("Logged In");
//			return true;
//		}
//	}

	// Logout and save activity
//	function logout ($is_delete = false)
//	{
//		if (!$is_delete)
//			$this->save_activity ("Logged Out");
//		unset ($_SESSION['Username']);
//		unset ($_SESSION['Realname']);
//		unset ($_SESSION['Admin']);
//		session_destroy ();
//		if (!$is_delete)
//			header ("Location: index.php");
//  	}


	// Check if visitor is logged in
//	function logged_in ()
//	{
//		return isset ($_SESSION) && isset ($_SESSION['Username']);
//	}

	// Get logged in in name of user
	function name ()
	{
		return $_SESSION['Name'];
	}

	// See if a user exists in the system
//	function user_exists ($username)
//	{
//		$result = $this->query ("select username from user where username = '$username'");
//		if (mysql_num_rows ($result) == 0)
//		{
//			mysql_free_result ($result);
//			return false;
//		}
//		else
//		{
//			mysql_free_result ($result);
//			return true;
//		}
//	}
}

?>
