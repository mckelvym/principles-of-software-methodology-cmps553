<?php
/**
 * @author Mark McKelvy
 * @date March 24, 2010
 * @package testing
 */
define("TEST", 1);
		
/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test register.php
 * @package testing
 */
class RegistrationTest extends PHPUnit_Framework_TestCase 
{
	public function setUp()
	{
		include_once INCLUDE_PATH."common.php";
		unset($_SESSION);
		unset($_POST);
		unset($_GET);
	}
	
	public function testDefaultView() 
	{
		global $db;
		include ROOT_PATH."register.php";
		
		$this->assertEquals("Register", $page_title);
		$this->assertFalse(isset($errors));
		$this->assertTrue(empty($email));
		$this->assertTrue(empty($password1));
		$this->assertTrue(empty($password2));
		$this->assertTrue(empty($firstname));
		$this->assertTrue(empty($lastname));
		$this->assertEquals(3, count($type_options));
		$this->assertTrue(empty($type));
		$this->assertTrue(empty($alt_email));
		$this->assertTrue(empty($phone));
		$this->assertEquals(2, count($show_email_options));
		$this->assertTrue(empty($show_email));
		$this->assertEquals(2, count($notify_options));
		$this->assertTrue(empty($notify));
	}
	
	
	/**
	 * @dataProvider provideBadRegister
	 */
	public function testBadRegister($get_data, $post_data)
	{
		$this->setupGET($get_data);
		$this->setupPOST($post_data);
		global $db;
		

		include ROOT_PATH."register.php";
		
		$this->assertTrue(isset($errors));
		$this->assertEquals(1, count($errors));		
	}
	
	/**
	 * @dataProvider provideGoodRegister
	 */
	public function testGoodRegister($get_data, $post_data)
	{
		$this->setupGET($get_data);
		$this->setupPOST($post_data);
		global $db;		
		
		include ROOT_PATH."register.php";
		
		$this->assertTrue(isset($errors));
		$this->assertEquals(0, count($errors));
		$this->assertTrue(isset($hash));
		$this->assertTrue(isset($register_status));
		$this->assertTrue($register_status = "Success" || $register_status = "Partial Success");		
		$this->removeReg($db, $email);	
	}
	
	public function testConfirmForm()
	{
		$this->setupGET(array('m' => "confirmform"));
		global $db;		
		
		include ROOT_PATH."register.php";
		$this->assertFalse(isset($errors));
		$this->assertTrue($confirmform);
	}
	
	// TODO testBadConfirmHash
	// TODO testGoodConfirmHash
	
	public function removeReg($db, $email)
	{
		$q = "DELETE FROM user WHERE email = ?";
		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute(array($email)));
	}
	
	public function setupGET($GET_data)
	{
		foreach ($GET_data as $key => $val)
		{
			$_GET[$key] = $val;
		}
	}
	
	public function setupPOST($POST_data)
	{
		foreach ($POST_data as $key => $val)
		{
			$_POST[$key] = $val;
		}
	}
	
	public function provideGoodRegister()
	{
		$register = array(							
			'm' => 'register'
		);
		
		return array(
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'Firstname',
					'lastname' => 'Lastname',
					'email' => 'email@gmail.com',	
					'password' => 'password',
					'password2' => 'password',
					'type' => 'Student',
					'alt_email' => 'alt@gmail.com',
					'phone' => '333-337-3337',
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'Firstname',
					'lastname' => 'Lastname',
					'email' => 'email@gmail.com',	
					'password' => 'password',
					'password2' => 'password',
					'type' => 'Other',
					'alt_email' => 'alt@gmail.com',
					'phone' => '333-337-3337',
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'Firstname',
					'lastname' => 'Lastname',
					'email' => 'email@gmail.com',	
					'password' => 'password',
					'password2' => 'password',
					'type' => 'Student',
					'alt_email' => '',
					'phone' => '333-337-3337',
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'Firstname',
					'lastname' => 'Lastname',
					'email' => 'email@gmail.com',	
					'password' => 'password',
					'password2' => 'password',
					'type' => 'Student',
					'alt_email' => 'alt@gmail.com',
					'phone' => '',
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'Firstname',
					'lastname' => 'Lastname',
					'email' => 'email@gmail.com',	
					'password' => 'password',
					'password2' => 'password',
					'type' => 'Faculty',
					'alt_email' => 'alt@gmail.com',
					'phone' => '333-337-3337',
					'show_email' => 0,
					'notify' => 0
				)
			)
		);
	}
	
	public function provideBadRegister()
	{
		$register = array(							
			'm' => 'register'
		);
		
		return array(
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'Firstname',
					'lastname' => 'Lastname',
					'email' => 'email',			// bad email
					'password' => 'password',
					'password2' => 'password',
					'type' => 'Student',
					'alt_email' => 'alt@gmail.com',
					'phone' => '333-337-3337',
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'Firstname',
					'lastname' => 'Lastname',
					'email' => 'email@gmail.com',
					'password' => 'password',
					'password2' => 'password',
					'type' => 'Student',
					'alt_email' => 'alt',		// bad alt email
					'phone' => '333-337-3337',
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => '',			// missing firstname
					'lastname' => 'Lastname',
					'email' => 'email@gmail.com',
					'password' => 'password',
					'password2' => 'password',
					'type' => 'Student',
					'alt_email' => '',		
					'phone' => '333-337-3337',
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'F',			
					'lastname' => '',			// missing lastname
					'email' => 'email@gmail.com',
					'password' => 'password',
					'password2' => 'password',
					'type' => 'Student',
					'alt_email' => '',		
					'phone' => '333-337-3337',
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'F',			
					'lastname' => 'L',			
					'email' => 'user@gmail.com',// existing user
					'password' => 'password',
					'password2' => 'password',
					'type' => 'Student',
					'alt_email' => '',		
					'phone' => '333-337-3337',
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'F',			
					'lastname' => 'L',			
					'email' => 'email@gmail.com',
					'password' => '',			// empty password
					'password2' => '',
					'type' => 'Student',
					'alt_email' => '',		
					'phone' => '333-337-3337',
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'F',			
					'lastname' => 'L',			
					'email' => 'email@gmail.com',
					'password' => 'p',			// unmatching passwords
					'password2' => '',
					'type' => 'Student',
					'alt_email' => '',		
					'phone' => '333-337-3337',
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'F',			
					'lastname' => 'L',			
					'email' => 'email@gmail.com',
					'password' => 'p',			
					'password2' => 'p',
					'type' => 'Student',		
					'alt_email' => '',		
					'phone' => 'f',				// bad phone
					'show_email' => 1,
					'notify' => 1
				)
			),
			array(	
				$register,						// GET VARS
				array(							// POST VARS
					'firstname' => 'F',			
					'lastname' => 'L',			
					'email' => 'email@gmail.com',
					'password' => 'p',			
					'password2' => 'p',
					'type' => 'Student',		
					'alt_email' => '',		
					'phone' => '57-5301',		// bad phone
					'show_email' => 1,
					'notify' => 1
				)
			)
		);
	}	
}
?>
