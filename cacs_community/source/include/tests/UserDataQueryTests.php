<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for getting various forms of user data and adding new user data.
 * @author mark
 * @date Mar 12, 2010
 *
 */
class UserDataQueryTests extends PHPUnit_Framework_TestCase
{
	public function setUp()
	{

	}
	
	public function tearDown()
	{
	
	}
	
	public function testBasicGetUserFunctions()
	{
		global $db;
		
		$user = "user@gmail.com";
		$this->assertTrue(usernameExists($db, $user));		
		$id = getUserID($db, $user);
		$this->assertNotNull($id);		
		$this->assertTrue(uidExists($db, $id));		
		$this->assertEquals($user, getUsername($db, $id));		
		$this->assertEquals("User", getFirstname($db, $id));
		$this->assertEquals("Gmail", getLastname($db, $id));
		$this->assertEquals("None", getAuthority($db, $id));
		$this->assertFalse(isMod($db, $id));
		$this->assertFalse(isSuperMod($db, $id));		
		
		
		$user = "admin@gmail.com";
		$this->assertTrue(usernameExists($db, $user));		
		$id = getUserID($db, $user);
		$this->assertNotNull($id);		
		$this->assertTrue(uidExists($db, $id));		
		$this->assertEquals($user, getUsername($db, $id));		
		$this->assertEquals("Admin", getFirstname($db, $id));
		$this->assertEquals("GMail", getLastname($db, $id));
		$this->assertEquals("SuperMod", getAuthority($db, $id));
		$this->assertTrue(isMod($db, $id));
		$this->assertTrue(isSuperMod($db, $id));
		
		$user = "admin1@gmail.com";
		$this->assertFalse(usernameExists($db, $user));		
		$id = getUserID($db, $user);
		$this->assertNull($id);		
		$id = -1;
		$this->assertFalse(uidExists($db, $id));		
		$this->assertNull(getUsername($db, $id));		
		$this->assertNull(getFirstname($db, $id));
		$this->assertNull(getLastname($db, $id));
		$this->assertNull(getAuthority($db, $id));
		$this->assertFalse(isMod($db, $id));
		$this->assertFalse(isSuperMod($db, $id));		
	}
	
	public function testUserData()
	{
		global $db;
		$user_data = array(
			'firstname' => "firstname", 
			'lastname' => "lastname", 
			'email' => "email", 
			'password' => "password", 
			'status' => "status", 
			'hash' => "hash", 
			'salt' => "salt", 
			'type' => "type", 
			'authority' => "authority", 
			'alt_email' => "alt_email", 
			'phone' => "phone", 
			'aliases' => "aliases", 
			'helpfulness' => "helpfulness", 
			'num_posts' => "num_posts", 
			'show_email' => "show_email", 
			'notify' => "notify");
		
		$id = addUserData($db, $user_data);
		
		$this->assertNotNull($id);
		$fetch_data = getUserData($db, $id);
		
		foreach ($user_data as $key => $val)
		{
			$this->assertEquals($val, $fetch_data[$key]);
		}
		
		$q = "DELETE FROM user where id = $id";
		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute());
	}
	
	public function testConfirmUser()
	{
		global $db;
		
		$q = "UPDATE user SET hash = '5' WHERE id = 1";
		$stmt = $db->prepareStmt($q);
		$stmt->execute();
		$this->assertEquals(1, $stmt->rowCount());
		
		$this->assertTrue(confirmUser($db, "5"));
		$this->assertFalse(confirmUser($db, "4"));
		
	}
}

?>