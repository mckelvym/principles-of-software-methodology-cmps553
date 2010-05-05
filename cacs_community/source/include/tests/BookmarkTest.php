<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for bookmarks.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 */
class BookmarkTest extends PHPUnit_Framework_TestCase
{
	public function testBookmarking()
	{
		global $db;
		
		$this->assertTrue(uidExists($db, 1) && contentIDExists($db, 1));
		
		$this->assertFalse(hasUserBookmarkedContent($db, 1, 1));
		$this->assertTrue(userBookmarksContent($db, 1, 1, true));
		
		$this->assertTrue(hasUserBookmarkedContent($db, 1, 1));
		$this->assertTrue(userBookmarksContent($db, 1, 1, true));
		$this->assertTrue(hasUserBookmarkedContent($db, 1, 1));
		
		$this->assertTrue(userBookmarksContent($db, 1, 1, false));
		$this->assertFalse(hasUserBookmarkedContent($db, 1, 1));		
	}
}

?>