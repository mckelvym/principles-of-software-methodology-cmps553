<?php
/**
 * @author Charles LeDoux
 * @package development
 */

/**
 * Include common functions
 */
include_once "../../include/common.php";

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test cases for functions in dev-functions.php
 * @author Charles LeDoux
 * @package development
 */
class DevFunctionsTest extends PHPUnit_Framework_TestCase
{
    /**
     * Restore database, close and reopen link before every test.
     * This avoids some rather nasty database schema has changed errors.
     * @global dbinfo $db The global database link
     */
    public function setUp(){
        global $db;
        restoreDatabase($db);
        $db->close();
        $db->connect();
    }

    /**
     * See if executeSqlArray will do run the SQL.
     * Assumes some data in content table.
     * @global db_info $db global database link
     */
    public function testExecuteSqlArray(){
        global $db;
        $this->assertTrue(executeSqlArray($db, array("SELECT * FROM content")));
//        $this->assertFalse(executeSqlArray($db, array("THIS IS NOT VALID SQL")));
    }

    /**
     * Test if getSqlArrayFromFile returns a non empty array when explicitly
     * giving the file location.
     * Assumes db_populate.sql is created with content.
     * @global db_info $db global database link
     */
    public function testGetSqlArrayFromFile(){
        global $db;
        $result = getSqlArrayFromFile(DATABASE_PATH."db_populate.sql", "");
        $this->assertTrue(is_array($result) && !empty($result));
    }

    /**
     * Test if getSqlArrayFromFile uses the default file passed in as expected.
     * Assumes db_populate.sql is created with content.
     * @global db_info $db global database link
     */
    public function testGetSqlArrayFromDefaultFile(){
        $result = getSqlArrayFromFile("", "db_populate.sql");
        $this->assertTrue(is_array($result) && !empty($result));
    }

    /**
     * Test if getSqlArrayFromQuery returns a non-empty array.
     * No validation on the SQL is done in the test.  All validation should occur
     * in the function.
     * @global db_info $db global database link
     */
    public function testGetSqlArrayFromQuery(){
        global $db;
        $result = getSqlArrayFromQuery($db, "DELETE FROM", "table");
        $this->assertTrue(is_array($result) && !empty($result));
    }

    /**
     * Test if can clear the data from the database.
     * @global db_info $db global database link
     */
    public function testEmptyDatabase(){
        global $db;
        $this->assertTrue(clearDatabase($db), "Clear database failed");
        $this->assertFalse(uidExists($db, 1), "User 1 still exists");
        $this->assertFalse(contentIDExists($db, 1), "Content 1 still exists");
    }

    /**
     * Test if populateDatabase() works.
     *
     * Clear the database of any data, then use populateDatabase and check for
     * data in user table.
     *
     * Assumes populateDatabase has a valid default setting.
     *
     * Note that if this test passes, then specifing a file will also work,
     * assuming the file is valid.
     *
     * @depends testEmptyDatabase
     * @global db_info $db global database link
     */
   public function testPopulateDatabase(){
        global $db;
        clearDatabase($db);
        $this->assertTrue(populateDatabase($db));
        $stmt=$db->prepareStmt("SELECT id FROM user");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_NUM);
        $this->assertTrue(count($result) > 0, "No users found after instert.  Check privledges.");
    }

    /**
     * Test if clearDatabase() works when specifing an input file.
     *
     * Assumes a default file is specified in clearDatabase().  If the default file
     * works, specifying a file will also work, assuming the file is valid.
     *
     * @global db_info $db global database link
     */
    public function testClearDatabaseWithFile(){
        global $db;
        $this->assertTrue(clearDatabase($db, true)); // If works with built in file, will work with all files
        $stmt=$db->prepareStmt("SELECT id FROM user");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_NUM);
        $this->assertTrue(count($result) == 0, "User found after delete.  Make sure file accurate.");
    }

    /**
     * Test getSqlArrayFromFile() when specifying an invalid path.
     *
     * All these database functions use this function to when accessing a file,
     * so there is no need to test every file individually.
     *
     * @global db_info $db global database link
     */
    public function testGetSqlArrayFromBadFile(){
        global $db;
        $this->assertFalse(getSqlArrayFromFile("asdklfjhaskdfh","db_create.sql"));
    }

    /**
     * Test dropping all tables and triggers in database.
     *
     * This tests functions dropDatabase, dropDatabaseTables, and dropDatabaseTriggers
     * 
     * @global db_info $db global database link
     */
    public function testDropDatabase(){
        global $db;

        $this->assertTrue(dropDatabase($db));
        $stmt=$db->prepareStmt("SELECT name FROM sqlite_master WHERE type = 'table'");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_NUM);
        $this->assertTrue(count($result) == 0, "Not all tables dropped");
        $stmt=$db->prepareStmt("SELECT name FROM sqlite_master WHERE type = 'trigger'");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_NUM);
        $this->assertTrue(count($result) == 0, "Not all triggers dropped");
    }

    /**
     * Test unDumpDatabase function.
     *
     * Relies on proper functioning of dropDatabase.
     *
     * If this function is working correctly, then createDatabase has no reason
     * not to work.  The only difference between them is that createDatabase doesn't
     * have the information to insert into the database.  (And they have different
     * files, but generate_sql.sh has been verified to work as expected on ubuntu linux.)
     *
     * @depends testDropDatabase
     * @global db_info $db global database link
     */
    public function testUnDumpDatabase(){
        global $db;
        // Destroy the database
        $this->assertTrue(dropDatabase($db));
        $stmt=$db->prepareStmt("SELECT * FROM sqlite_master");
        $stmt->execute();
        $result=$stmt->fetchAll();
        $this->assertTrue(count($result) == 0);
        // Rebuild the database.  We have the technology!
        $this->assertTrue(unDumpDatabase($db));
        $db->close();
        $db->connect();
        $stmt=$db->prepareStmt("SELECT * FROM sqlite_master");
        $stmt->execute();
        $result=$stmt->fetchAll();
        $this->assertTrue(count($result) > 0);
    }

    /**
     * Test running an external sql file.
     *
     * Empties the database, loads data into the database from an external sql
     * file, then checks if the data it loaded is indeed in the database.
     *
     * Success of this test means reading and executing external sql files in
     * the database/tests directory is working correctly.  It does not guarantee
     * anything about the correctness of the sql files.
     *
     * @depends testEmptyDatabase
     * @global dbinfo $db The global database link
     */
    public function testSetTestDatabase(){
        global $db;
        clearDatabase($db);
        setTestDatabase($db, "DevFunctionsTest.sql");
        $stmt=$db->prepareStmt("SELECT * FROM authored WHERE user_id=1 AND content_id=2");
        $stmt->execute();
        $this->assertTrue(count($stmt->fetchAll(PDO::FETCH_NUM)) == 1);
    }
    
}
?>
