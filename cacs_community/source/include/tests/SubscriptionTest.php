<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for content subscriptions.
 * @author Mark McKelvy
 * @date Mar 27, 2010
 */
class SubscriptionTest extends PHPUnit_Framework_TestCase
{
	public function testSubscribing()
	{
		global $db;
		
		$this->assertFalse(isUserSubscribedToContent($db, 1, 1));
		$this->assertTrue(userSubscribesContent($db, 1, 1, true));
		
		$this->assertTrue(isUserSubscribedToContent($db, 1, 1));
		$this->assertTrue(userSubscribesContent($db, 1, 1, true));
		$this->assertTrue(isUserSubscribedToContent($db, 1, 1));
		
		$this->assertTrue(userSubscribesContent($db, 1, 1, false));
		$this->assertFalse(isUserSubscribedToContent($db, 1, 1));		
	}
	
	public function testUsersContentSubscriptions()
	{
		global $db;
		
		$this->assertTrue(userSubscribesContent($db, 1, 1, true));
		$this->assertTrue(userSubscribesContent($db, 1, 2, true));
		$this->assertTrue(userSubscribesContent($db, 1, 3, true));
		
		$this->assertTrue(isUserSubscribedToContent($db, 1, 1));
		$this->assertTrue(isUserSubscribedToContent($db, 1, 2));
		$this->assertTrue(isUserSubscribedToContent($db, 1, 3));
		
		$subscriptions = getUsersContentSubscriptions($db, 1);
		$this->assertEquals(3, count($subscriptions));
		
		foreach ($subscriptions as $subscription)
		{
			$id = $subscription['ContentID'];
			$this->assertTrue($id == 1 || $id == 2 || $id == 3);
		}
		
		$this->assertTrue(userSubscribesContent($db, 1, 1, false));
		$this->assertTrue(userSubscribesContent($db, 1, 2, false));
		$this->assertTrue(userSubscribesContent($db, 1, 3, false));
		
		$this->assertFalse(isUserSubscribedToContent($db, 1, 1));
		$this->assertFalse(isUserSubscribedToContent($db, 1, 2));
		$this->assertFalse(isUserSubscribedToContent($db, 1, 3));		
	}
	
	public function testContentSubscribers()
	{
		global $db;
		
		$this->assertTrue(uidExists($db, 1) && uidExists($db, 2) && uidExists($db, 3));
		
		$this->assertTrue(userSubscribesContent($db, 1, 1, true));
		$this->assertTrue(userSubscribesContent($db, 2, 1, true));
		$this->assertTrue(userSubscribesContent($db, 3, 1, true));
		
		$this->assertTrue(isUserSubscribedToContent($db, 1, 1));
		$this->assertTrue(isUserSubscribedToContent($db, 2, 1));
		$this->assertTrue(isUserSubscribedToContent($db, 3, 1));
		
		$subscribers = getContentSubscribers($db, 1);
		
		$this->assertEquals(3, count($subscribers));
		
		foreach ($subscribers as $subscriber)
		{
			$id = $subscriber['UserID'];
			$this->assertTrue($id == 1 || $id == 2 || $id == 3);
		}
		
		$this->assertTrue(userSubscribesContent($db, 1, 1, false));
		$this->assertTrue(userSubscribesContent($db, 2, 1, false));
		$this->assertTrue(userSubscribesContent($db, 3, 1, false));
		
		$this->assertFalse(isUserSubscribedToContent($db, 1, 1));
		$this->assertFalse(isUserSubscribedToContent($db, 2, 1));
		$this->assertFalse(isUserSubscribedToContent($db, 3, 1));		
	}
}

?>