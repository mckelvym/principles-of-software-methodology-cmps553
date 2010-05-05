<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for login function.
 * @author mark
 * @date Mar 12, 2010
 *
 */
class LoginDataQueryTest extends PHPUnit_Framework_TestCase
{
	public function setUp()
	{

	}
	
	public function tearDown()
	{
	
	}
	
	public function testLogin()
	{
		global $db;
		
		$this->assertTrue(login($db, "user@gmail.com", "user"));
		$this->assertTrue(login($db, "admin@gmail.com", "admin"));
		$this->assertFalse(login($db, "admin@gmail.com", "adm1n"));
		$this->assertFalse(login($db, "admin1@gmail.com", "admin"));		
	}	
	
	public function testLastLoginDate()
	{
		global $db;
		
		$stmt = $db->prepareStmt("select DATETIME('NOW');");
		$stmt->execute();
		$date1 = strtotime($stmt->fetchColumn());
		
		$this->assertTrue(updateLastLogin($db, "user@gmail.com"));
		$lastlogin = strtotime(getLastLogin($db, "user@gmail.com"));
		
		$stmt = $db->prepareStmt("select DATETIME('NOW');");
		$stmt->execute();
		$date2 = strtotime($stmt->fetchColumn());
		
		$this->assertTrue($date1 <= $lastlogin && $lastlogin <= $date2);		
	}
}

?>