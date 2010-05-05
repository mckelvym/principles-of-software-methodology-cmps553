<?php
include_once 'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';
require_once 'tests/SimpleCategoryDataQueryTest.php';
require_once 'tests/NestedCategoryDataQueryTest.php';
require_once 'tests/LoginDataQueryTest.php';
require_once 'tests/UserDataQueryTests.php';
require_once 'tests/ContentTypeDataQueryTest.php';
require_once 'tests/ContentLikingAndRatingTests.php';
require_once 'tests/ContentPublishingTest.php';
require_once 'tests/SubscriptionTest.php';
require_once 'tests/BookmarkTest.php';
require_once 'tests/UserRatingTests.php';
require_once 'tests/UserReadTests.php';
require_once 'tests/UserAccountTests.php';
require_once 'tests/CoursesTest.php';
require_once 'tests/OrganizationsTest.php';
require_once 'tests/RegistrationTest.php';

/**
 * "Meta" Test Suite for this module.
 * @author mark
 * @date Mar 12, 2010
 *
 */
class Core_AllTests extends PHPUnit_Framework_TestSuite
{
	public static function suite()
	{
		$suite = new Core_AllTests('Core');
		
		/**
		 * Add any subtest suites here in this same fashion. They don't need to be in the same file.
		 */
		$suite->addTestSuite('SimpleCategoryDataQueryTest');
		$suite->addTestSuite('NestedCategoryDataQueryTest');
		$suite->addTestSuite('LoginDataQueryTest');
		$suite->addTestSuite('UserDataQueryTests');
		$suite->addTestSuite('ContentTypeDataQueryTest');
		$suite->addTestSuite('ContentLikingAndRatingTests');
		$suite->addTestSuite('ContentPublishingTest');
		$suite->addTestSuite('SubscriptionTest');
		$suite->addTestSuite('BookmarkTest');
		$suite->addTestSuite('UserRatingTests');
		$suite->addTestSuite('UserReadTests');
		$suite->addTestSuite('UserAccountTests');
		$suite->addTestSuite('CoursesTest');
		$suite->addTestSuite('OrganizationsTest');
		$suite->addTestSuite('RegistrationTest');
		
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