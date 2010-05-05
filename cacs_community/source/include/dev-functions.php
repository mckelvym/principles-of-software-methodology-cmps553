<?php
/**
 * A collection of various functions used to make development easier.
 *
 * @author Charles LeDoux
 * @date March 16, 2010
 * @package development
 */

/**
 * Prints variable information is a human readable format.
 * Uses print_r() surounded with <PRE></PRE> to preserve formatting.
 * @author Charles LeDoux
 * @param mixed $p_var The variable to print
 */
function print_var($p_var) {
    echo "<PRE>";
    print_r($p_var);
    echo "</PRE>";
}

/**
 * Uses function var_dump to display variable surrounded with PRE tags
 * @param mixed $p_var The variable to dump
 */
function dump_var($p_var) {
    echo "<PRE>";
    var_dump($p_var);
    echo "</PRE>";
}

/**
 * Print an encoded html string.
 * Convert html with htmlentities function and echo.
 * @param string $p_var
 */
function print_html($p_var) {
    echo htmlentities($p_var);
}

/**
 * Create the tables and triggers.
 * Will give an error if any of the tables or triggers already exist.
 * Based on the .schema output
 * @param dbinfo $db The database link
 * @return Returns true on success, false on failure
 */
function createDatabase($db) {
    
    $sql_array = getSqlArrayFromFile("db_create.sql");
    return executeSqlArray($db, $sql_array);
}

/**
 * Clear database of any data.
 * Does not delete the tables, just the data in the tables.
 * @param dbinfo $db The database link
 * @param bool $p_file Use an external file or generate data from sqlite.
 * Defaults to generating needed sql statements.
 * @param string $p_path If $p_file, the path to the sql file.  Will default to
 * db_delete.sql in the directory specified by getSqlArrayFromFile()
 * @return Returns true on success, false on failure
 */
function clearDatabase($db, $p_file = false, $p_name="", $p_path = "") {

    if(empty($p_name)){
        $p_name="db_delete.sql";
    }
    if($p_file) { // If using a file
        $sql_array = getSqlArrayFromFile($p_name, $p_path);
    } else { // Generate sql automatically.  Note this is sqlite specific.
        $sql_array = getSqlArrayFromQuery($db, "DELETE FROM", "table");
    //print_r($sql_array);
    }

    return executeSqlArray($db, $sql_array);
}

/**
 * Drop all tables in database.
 * Does not drop triggers.
 * @param dbinfo $db The database link
 * @param bool $p_file Use an external file or generate data from sqlite.
 * Defaults to generating needed sql statements.
 * @param string $p_path If $p_file, the path to the sql file.  Will default to
 * db_drop_tables.sql in the directory specified by getSqlArrayFromFile()
 * @return Returns true on success, false on failure
 */
function dropDatabaseTables($db, $p_file=false, $p_name="", $p_path="") {

    if(empty($p_name)){
        $p_name="db_drop_tables.sql";
    }
    if($p_file) { // If using a file
        $sql_array = getSqlArrayFromFile($p_name, $p_path);
    } else { // Generate sql automatically.  Note this is sqlite specific.
        $sql_array = getSqlArrayFromQuery($db, "DROP TABLE IF EXISTS", "table");
    }

    return executeSqlArray($db, $sql_array);
}

/**
 * Drop all triggers in database.
 * Does not drop tables.
 * @param dbinfo $db The database link
 * @param bool $p_file Use an external file or generate data from sqlite.
 * Defaults to generating needed sql statements.
 * @param string $p_path If $p_file, the path to the sql file.  Will default to
 * db_drop_triggers.sql in the directory specified by getSqlArrayFromFile()
 * @return Returns true on success, false on failure
 */
function dropDatabaseTriggers($db, $p_file=false, $p_name="", $p_path="") {
    if(empty($p_name)){
        $p_name="db_drop_triggers.sql";
    }
    if($p_file) { // If using a file
        $sql_array = getSqlArrayFromFile($p_name, $p_path);
    } else { // Generate sql automatically.  Note this is sqlite specific.
        $sql_array = getSqlArrayFromQuery($db, "DROP TRIGGER IF EXISTS", "trigger");
    }

    return executeSqlArray($db, $sql_array);
}

/**
 * Drop all tables and triggers.
 * @param dbinfo $db The database link
 * @return Returns true on success, false on failure
 */
function dropDatabase($db) {
    if(dropDatabaseTriggers($db)) {
        return dropDatabaseTables($db);
    }
    return false;
}

/**
 * Load database from sql dump file.
 * Will give errors if any tables still exist.
 * @param dbinfo $db The database link
 * @param bool $p_file Use an external file or generate data from sqlite.
 * Defaults to generating needed sql statements.
 * @param string $p_path If $p_file, the path to the sql file.  Will default to
 * db_dump.sql in the directory specified by getSqlArrayFromFile()
 * @return Returns true on success, false on failure
 */
function unDumpDatabase($db, $path="") {

    $sql_array = getSqlArrayFromFile("db_dump.sql");
    return executeSqlArray($db, $sql_array);

}

/**
 * Insert data in dp_populate.sql.
 * @param dbinfo $db The database link
 * @param bool $p_file Use an external file or generate data from sqlite.
 * Defaults to generating needed sql statements.
 * @param string $p_path If $p_file, the path to the sql file.  Will default to
 * db_populate.sql in the directory specified by getSqlArrayFromFile()
 * @return Returns true on success, false on failure
 */
function populateDatabase($db, $p_path="") {

    $sql_array = getSqlArrayFromFile("db_populate.sql");
    return executeSqlArray($db, $sql_array);
}

/**
 * Set up the test database.
 * Looks in the path /source/database/tests/ for the file $p_file and
 * executes it against the site's database.
 * This does not reset the database before running the sql file.
 * @param string $p_file The name of the sql file to run
 * @return Returns true on success, false on failure
 */
function setTestDatabase($db, $p_file) {

    $sql_array = getSqlArrayFromFile("tests/".$p_file);
    return executeSqlArray($db, $sql_array);
}

/**
 * Execute many sql statements stored in a .sql file.
 *
 * @param dbinfo $db The database link
 * @param string $p_path absolute path to the sql file
 * @return bool true on success, false otherwise
 */
function executeBatchSql($db, $p_path){
    $sql_array = getSqlArrayFromFile($p_path);
    return executeSqlArray($db, $sql_array);
    
}

/**
 * Backs up the current database to database_backup.sq3.
 * This is akin to copying the file and does not generate the sql.
 * @return Returns true on success, false on failure
 */
function backupDatabase() {
    $success = system("sqlite3 ".DATABASE_PATH."db.sq3 ".'"'.".backup ".DATABASE_PATH."database_backup.sq3".'"');
    return $success != false;
}

/**
 * Restore the database from database_backup.sq3.
 *
 * Must create the backup with backupDatabase before restoring, else will be
 * restoring to an old database.
 * @return Returns true on success, false on failure
 */
function restoreDatabase() {
// Only execute if backup exists
    if(file_exists(DATABASE_PATH."database_backup.sq3")) {
        $success = system("sqlite3 ".DATABASE_PATH."db.sq3 ".'"'.".restore ".DATABASE_PATH."database_backup.sq3".'"');
        return $success != false;
    }
    else {
        return false;
    }
}

/**
 * Execute an array of sql statements one at a time on the database.
 * 
 * Not very useful for SELECT statements.  Very useful for insert statements.
 *
 * @param dbinfo $db Database link
 * @param array $sql_array Array of sql statements to execute.
 * @return bool true on success, false otherwise
 */
function executeSqlArray($db, $sql_array) {
    if($sql_array) {
    // Execute sql file
        $db->beginTransaction();
        foreach($sql_array as $sql) {
            $stmt = $db->prepareStmt($sql);
            //var_dump($stmt);
            if($stmt) {
                $stmt->execute();
            }
            else {
                $db->commit();
                return false;
            }
        }
    }
    else {
        return false;
    }
    return $db->commit();

}

/**
 * Derive an array of sql statements from a file.
 *
 * There is no validation done on the file to ensure the sql is correct.  It is
 * assumed that it is.
 *
 * @param string $p_path Absolute path to the sql file.  Will default to
 * DATABASE_PATH if left as empty string.
 * @param string $p_name Name of the .sql file.
 * @param string $p_path Optional absolute path to the .sql file.  Defaults to
 * DATABASE_PATH
 * @param bool $quick Indicates whether or not to do quick processing of the file.
 * Do not use this unless you fully understand what can happen.  Quick processing
 * doesn't handle line breaks very well, and doesn't give much in the way of speed.
 * @return <type>
 */
function getSqlArrayFromFile($p_name, $p_path="", $quick=false) {
    if(empty($p_path)) { // Set default file if none specified
        $p_path = DATABASE_PATH;
    }
    $p_path.=$p_name;
    if(file_exists($p_path)) { // Make sure file exists to avoid errors
        if($quick){
            return file($p_path);
        }
        $file = file_get_contents($p_path);
        //Remove BEGIN and END if it exists.
        $file = preg_replace("/^BEGIN TRANSACTION;/", "", $file);
        $file = preg_replace("/COMMIT;$/", "", $file);
        $file = explode(";", $file);
        $trigger=false;
        $temp = "";
        foreach($file as $sql){
            $sql.=";"; // This was removed during explode
            if(preg_match("/CREATE TRIGGER.*\nBEGIN/",$sql)) { // Triggers have to be handled specially
                $temp.=$sql;
                $trigger=true;
             }
            else if($trigger && preg_match("/END;/", $sql)){
                $temp.=$sql;
                $final[] = $temp;
                $temp = "";
                $trigger = false;
            }
            else if($trigger){
                $temp.=$sql;
            }
            else{
                $final[] = $sql;
            }

        }
        return $final;
    }
    else { return false; }

}

/**
 * Build a set of sql queries based on the values of $p_action and $p_type.
 *
 * The query used is "SELECT :action  || name || ';' FROM sqlite_master WHERE type = :type"
 *
 * Examples of :action include "DELETE FROM " and "DROP IF EXISTS "
 *
 * Examples of :type include "table" and "trigger"
 *
 * @param dbinfo $db Database link
 * @param string $p_action The action for the queries being built
 * @param string $p_type The type for the queries being built
 * @return array An array of sql statements
 */
function getSqlArrayFromQuery($db, $p_action, $p_type) {
    $p_action.=" "; // Ensure trailing space on action

    $stmt = $db->prepareStmt("SELECT ?  || name || ';' FROM sqlite_master WHERE type = ?");
    if($stmt) {
        $result = $stmt->execute(array($p_action,$p_type));
        $result = $stmt->fetchAll(PDO::FETCH_NUM);
        foreach($result as $sql) {
            $sql_array[]=$sql[0];
        }
        return $sql_array;
    }
    else { return false; }

}
?>
