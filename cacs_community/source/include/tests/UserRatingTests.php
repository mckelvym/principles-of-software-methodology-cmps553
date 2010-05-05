<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for rating other users.
 * @author mark
 * @date Mar 12, 2010
 */
class UserRatingTests extends PHPUnit_Framework_TestCase
{
	public function setUp()
	{

	}
	
	public function tearDown()
	{
	
	}
	
	public function testUserRatingFunctions()
	{
		global $db;
		
		$this->assertTrue(uidExists($db, 1) && uidExists($db, 2));
		
		$q = "UPDATE user SET helpfulness = 0 WHERE id = 1";
		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute());
		
		$this->assertTrue(!hasUserRatedUser($db, 2, 1));
		$this->assertTrue(rateUser($db, 2, 1, 5));
		$this->assertEquals(5, getUserRating($db, 1));
		$this->assertTrue(hasUserRatedUser($db, 2, 1));
		
		$q = "DELETE FROM user_rates_user WHERE rater_id = 2 AND rated_id = 1";
		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute());
		
		$this->assertTrue(!hasUserRatedUser($db, 2, 1));
		$this->assertTrue(rateUser($db, 2, 1, 5));
		$this->assertEquals(10, getUserRating($db, 1));
		$this->assertTrue(hasUserRatedUser($db, 2, 1));
		
		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute());
		
		$this->assertTrue(!hasUserRatedUser($db, 2, 1));
		$this->assertTrue(rateUser($db, 2, 1, -5));
		$this->assertEquals(5, getUserRating($db, 1));	
		$this->assertTrue(hasUserRatedUser($db, 2, 1));

		$stmt = $db->prepareStmt($q);
		$this->assertTrue($stmt->execute());		
	}
}

?>