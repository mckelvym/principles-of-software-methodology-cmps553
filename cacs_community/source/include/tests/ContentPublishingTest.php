<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for making content published and testing the published flag.
 * @author Mark McKelvy
 * @date Mar 27, 2010
 */
class ContentPublishingTest extends PHPUnit_Framework_TestCase
{
	public function testPublishing()
	{
		global $db;
		
		$this->assertTrue(setPublished($db, 1, false));
		$this->assertFalse(isPublished($db, 1));
		$this->assertTrue(setPublished($db, 1, true));
		$this->assertTrue(isPublished($db, 1));	
	}
}

?>