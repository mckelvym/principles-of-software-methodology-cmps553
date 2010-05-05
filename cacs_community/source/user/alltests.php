<?php
include_once 'include/user-common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';
//require_once 'tests/ForumGetCategoriesTest.php';

/**
 * "Meta" Test Suite for this module.
 * @author mark
 * @date Mar 30, 2010
 *
 */
class User_AllTests extends PHPUnit_Framework_TestSuite 
{
	public static function suite() 
	{
		$suite = new User_AllTests('User');

		/**
		 * Add any subtest suites here in this same fashion. They don't need to be in the same file.
		 */		
//		$suite->addTestSuite('ForumDummyTest');
		
		return $suite;
	}

	/**
	 * Called before test suites are run.
	 */
	protected function setUp() 
	{
		print __METHOD__ . "\n";
		backupDatabase();
	}

	/**
	 * Called after test suites are run.
	 */
	protected function tearDown() 
	{
		restoreDatabase();
		print "\n" . __METHOD__ . "\n";
	}
}
?>