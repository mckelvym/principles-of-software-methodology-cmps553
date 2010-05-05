<?php
/**
 * @require string DATABASE_PATH The absolute path to the database folder
 * @package core
 */

/**
 * Database abstraction object for connecting to the database and querying it.
 *
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @package core
 */
class dbinfo {

	/**
	 * @var string Database host.
	 */
	var $host;
	/**
	 *
	 * @var string Database user.
	 */
	var $user;
	/**
	 *
	 * @var string Database password.
	 */
	var $pass;
	/**
	 *
	 * @var string The name of that database.  (File name and path if SQLite)
	 */
	var $dbname;
	/**
	 *
	 * @var PDO Connection to database
	 */
	var $dblink;
	/**
	 *
	 * @var bool Debug mode enabled/disabled
	 */
	var $debug;

	/**
	 * Call this method to initialize the variables
	 *
	 */
	function init () {
		$this->dbname = DATABASE_PATH."db.sq3";
		$this->debug = true;
	}

	/**
	 * Is debug enabled?
	 *
	 */
	function debug () {
		return $this->debug;
	}

	/**
	 * Make a connection to the database. Returns true if successful or false if not
	 *
	 */
	function connect () {
		$success = 1;
		$this->dblink = new PDO("sqlite:".$this->dbname) or ($success = 0);

		//Uncomment the following to set the error handling mode to exception.
		//Useful for debugging
		//$this->dblink->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );

		return $success;
	}

	/**
	 * Close the connection to the database. Usually call this at the end of a script
	 *
	 */
	function close () {
		$this->dblink = null;
	}

	/**
	 * Prepare an SQL statement with variables
	 * "INSERT INTO REGISTRY (name, value) VALUES (?, ?)" or
	 * "INSERT INTO REGISTRY (name, value) VALUES (:name, :value)"
	 *
	 * Use the PDOStatement function execute to execute any bound statements.
	 * http://www.php.net/manual/en/pdostatement.execute.php
	 * @author Charles LeDoux
	 * @param string $p_query The statement to prepare
	 * @return the PDOStatement
	 */
	function prepareStmt($p_query) {
		return $this->dblink->prepare($p_query);
	}

	/**
	 * Prepare an SQL statement such as  "INSERT INTO REGISTRY (name, value) VALUES (?, ?)"
	 * with an array such as array("myname", "myvalue")
	 * @deprecated Use prepareStmt
	 */
	function prepare($p_statement, $p_value_array) {
		for ($i = 0; $i < count($p_value_array); $i++) {
			$pos = strpos($p_statement, '?');
			$p_statement = substr($p_statement, 0, $pos) . $this->escape($p_value_array[$i]) . substr($p_statement, $pos+1);
		}

		return $p_statement;
	}

	/**
	 * Execute a query to the database and return the number of rows affected.
	 * Typically for "INSERT", "DELETE", and "UPDATE" queries.
	 * @deprecated Use PDOStament::execute()
	 */
	function exec ($p_q) {
		$count = $this->dblink->exec($p_q);
		return $count;
	}

	/**
	 * Make a query to the database and return the result. Typically for "UPDATE" queries.
	 * @deprecated PDOStament::execute()
	 */
	function query ($p_q) {
		if ($this->debug) {
			$result = $this->dblink->query($p_q) or die("Bad Query: ".print_r($this->dblink->errorInfo()));
		}
		else {
			$result = $this->dblink->query($p_q);
		}
		return $result;
	}

	/**
	 * Escape a string for entry into the database.
	 *
	 */
	function escape ($p_str) {
		return str_replace("'", "''", $p_str);
	//		return sqlite_escape_string($str);
	}

	/**
	 * Get the link associated with the database. Not usually needed but added here for convenience.
	 *
	 */
	function getLink () {
		return $this->dblink;
	}

	/**
	 * Turns off autocommit mode. While autocommit mode is turned off, changes
	 * made to the database via the PDO object instance are not committed
	 * until you end the transaction by calling PDO::commit().
	 * @author http://www.php.net/manual/en/pdo.begintransaction.php
	 * @return bool TRUE on success or FALSE on failure
	 */
	function beginTransaction() {
		return $this->dblink->beginTransaction();
	}

	/**
	 * Commits a transaction, returning the database connection to
	 * autocommit mode until the next call to PDO::beginTransaction() starts
	 * a new transaction.
	 * @author http://www.php.net/manual/en/pdo.commit.php
	 * @return bool TRUE on success or FALSE on failure
	 */
	function commit() {
		return $this->dblink->commit();
	}
}

?>
