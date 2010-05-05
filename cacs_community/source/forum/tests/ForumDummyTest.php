<?php
/**
 * @todo Finish documentation
 * @package development
 */


/**
 * Include common functions
 */
include_once INCLUDE_PATH.'forum-common.php';
		

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

class ForumDummyTest extends PHPUnit_Framework_TestCase
{
	protected $db;
	protected $post;
	
	public function setUp()
	{
		global $db;
		$this->db = $db;		
	}
	
	public function testDummy()
	{
		$db = $this->db;
		// Add any setup to $_GET, $_POST, and other expected input.
//				ob_start();
//		include(MODULE_PATH.'forum.php');
//				ob_end_clean();
//		$this->assertEquals("Forum", $site_title);	
		// Add other asserts for expected output variables...
	}
	
	public function tearDown()
	{
		
	}	
}
?>