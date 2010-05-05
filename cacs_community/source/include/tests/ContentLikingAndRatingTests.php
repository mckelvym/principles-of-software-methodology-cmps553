<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for liking, disliking content and changing the helpfulness rating of it.
 * @author mark
 * @date Mar 12, 2010
 */
class ContentLikingAndRatingTests extends PHPUnit_Framework_TestCase
{
	public function setUp()
	{

	}
	
	public function tearDown()
	{
	
	}
	
	public function testGetNumLikes()
	{
		global $db;

		$this->assertEquals(4, getNumberOfLikes($db, 2));
		$this->assertEquals(5, getNumberOfLikes($db, 5));
		$this->assertEquals(0, getNumberOfLikes($db, 9));		
	}
	
	public function testContentLikingFunctions()
	{
		global $db;
		$q = "DELETE FROM user_likes_content WHERE user_id = 1 AND content_id = 1";
		$stmt = $db->prepareStmt($q);
		$stmt->execute();
		
		$this->assertEquals(0, doesUserLikeContent($db, 1, 1));
		$this->assertTrue(userLikesContent($db, 1, 1, true));
		$this->assertEquals(1, doesUserLikeContent($db, 1, 1));
		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute());
		$this->assertTrue(userLikesContent($db, 1, 1, false));
		$this->assertEquals(-1, doesUserLikeContent($db, 1, 1));
		$this->assertTrue(userLikesContent($db, 1, 1, true));
		$this->assertEquals(1, doesUserLikeContent($db, 1, 1));
		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute());
	}
	
	public function testContentRatingFunctions()
	{
		global $db;
		$q = "UPDATE content SET helpfulness = 0 WHERE id = 1";
		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute());
		
		$this->assertTrue(!hasUserRatedContent($db, 1, 1));
		$this->assertTrue(rateContent($db, 1, 1, 5));
		$this->assertEquals(5, getContentRating($db, 1));
		$this->assertTrue(hasUserRatedContent($db, 1, 1));
		
		$q = "DELETE FROM user_rates_content WHERE user_id = 1 AND content_id = 1";
		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute());
		
		$this->assertTrue(!hasUserRatedContent($db, 1, 1));
		$this->assertTrue(rateContent($db, 1, 1, 5));
		$this->assertEquals(10, getContentRating($db, 1));
		$this->assertTrue(hasUserRatedContent($db, 1, 1));
		
		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute());
		
		$this->assertTrue(!hasUserRatedContent($db, 1, 1));
		$this->assertTrue(rateContent($db, 1, 1, -5));
		$this->assertEquals(5, getContentRating($db, 1));	
		$this->assertTrue(hasUserRatedContent($db, 1, 1));

		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute());		
	}
}

?>