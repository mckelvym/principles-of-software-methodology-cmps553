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
class UserReadTests extends PHPUnit_Framework_TestCase
{
	public function setUp()
	{
		global $db;
		
		$qs = array(
			"DELETE FROM read WHERE user_id = 1 OR user_id = 2 OR content_id = 1 OR content_id = 2"
		);

		foreach ($qs as $q)
		{
			$stmt = $db->prepareStmt($q);
			$this->assertTrue($stmt->execute());
		}
	}
	
	public function tearDown()
	{
		global $db;
		
		$qs = array(
			"DELETE FROM read WHERE user_id = 1 OR user_id = 2 OR content_id = 1 OR content_id = 2"
		);

		foreach ($qs as $q)
		{
			$stmt = $db->prepareStmt($q);
			$this->assertTrue($stmt->execute());
		}
	}
	
	public function testUserReadFunctions()
	{
		global $db;
		
		$this->assertTrue(uidExists($db, 1) && uidExists($db, 2));
		$this->assertTrue(contentIDExists($db, 1) && contentIDExists($db, 2));
		
		$this->assertEquals(0, count(getReadHistoryForUser($db, 1)));
		$this->assertEquals(0, count(getReadHistoryForUser($db, 2)));
		
		$readers = getUniqueReadersOfContent($db, 1);
		$this->assertEquals(0, count($readers));
			
		$readers = getUniqueReadersOfContent($db, 2);
		$this->assertEquals(0, count($readers));
		
		$this->assertTrue(userReadContent($db, 1, 2));
		$this->assertTrue(userReadContent($db, 1, 1));
		$this->assertTrue(userReadContent($db, 2, 1));
		
		$readers = getUniqueReadersOfContent($db, 1);
		$this->assertEquals(2, count($readers));
		$this->assertEquals(1, $readers[0]['UserID']);
		$this->assertEquals(2, $readers[1]['UserID']);
		
		$readers = getUniqueReadersOfContent($db, 2);
		$this->assertEquals(1, count($readers));
		$this->assertEquals(1, $readers[0]['UserID']);
		
		$history = getReadHistoryForUser($db, 1);
		$this->assertEquals(2, count($history));
		foreach ($history as $hist)
			$this->assertTrue($hist['ContentID'] == 1 || $hist['ContentID'] == 2);
		
		$history = getReadHistoryForUser($db, 2);
		$this->assertEquals(1, count($history));
		$this->assertEquals(1, $history[0]['ContentID']);		
		
		
		$this->assertTrue(userReadContent($db, 2, 1));		
		$readers = getUniqueReadersOfContent($db, 1);
		$this->assertEquals(2, count($readers));
		$this->assertEquals(1, $readers[0]['UserID']);
		$this->assertEquals(2, $readers[1]['UserID']);		
	}
}

?>