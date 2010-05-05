<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for user account related functions.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 */
class UserAccountTests extends PHPUnit_Framework_TestCase
{
	public function setUp()
	{
		global $db;
		$id = 1;
		
		$this->assertTrue(uidExists($db, $id));
	}
	
	public function tearDown()
	{
		global $db;		
	}
	
	public function testNameChange()
	{
		global $db;
		$id = 1;
		
		$fname = getFirstname($db, $id);
		$lname = getLastname($db, $id);
		
		$this->assertTrue(setFirstname($db, $id, $fname.$lname));
		$this->assertEquals($fname.$lname, getFirstname($db, $id));
		$this->assertTrue(setFirstname($db, $id, $fname));
		$this->assertEquals($fname, getFirstname($db, $id));
		
		$this->assertTrue(setLastname($db, $id, $fname.$lname));
		$this->assertEquals($fname.$lname, getLastname($db, $id));
		$this->assertTrue(setLastname($db, $id, $fname));
		$this->assertEquals($fname, getLastname($db, $id));
		
		$this->assertFalse(setFirstname($db, 0, $fname));
		$this->assertFalse(setLastname($db, 0, $lname));
		
		$this->assertFalse(setFirstname($db, $id, ""));
		$this->assertFalse(setLastname($db, $id, ""));		
	}
}
?>