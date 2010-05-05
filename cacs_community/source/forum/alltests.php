<?php
include_once 'include/forum-common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';
require_once 'tests/ForumGetCategoriesTest.php';
require_once 'tests/ForumAddThreadTest.php';
require_once 'tests/ForumCloseThreadTest.php';
require_once 'tests/ForumGetThreadsTest.php';
require_once 'tests/ForumSearchTest.php';
require_once 'tests/ForumDeleteThreadTest.php';
require_once 'tests/ForumDummyTest.php';
//require_once 'tests/ForumViewThreadTest.php'; Page update, test not.  I really don't want to know what's going to happen...
require_once 'tests/ForumAddPostTest.php'; // TODO Not committed..
require_once 'tests/ForumGetPostsTest.php';

/**
 * "Meta" Test Suite for this module.
 * @author mark
 * @date Mar 12, 2010
 *
 */
class Forum_AllTests extends PHPUnit_Framework_TestSuite {
	public static function suite() {
		$suite = new Forum_AllTests('Forum');

		/**
		 * Add any subtest suites here in this same fashion. They don't need to be in the same file.
		 */
		
		
		$suite->addTestSuite('ForumDummyTest');
		$suite->addTestSuite('ForumDataQueryTest');
		$suite->addTestSuite('ForumGetCategoriesTest');
	    $suite->addTestSuite('ForumGetThreadsTest');
		$suite->addTestSuite('ForumAddThreadTest');
		$suite->addTestSuite('ForumCloseThreadTest');
		$suite->addTestSuite('ForumSearchTest');
		$suite->addTestSuite('ForumDeleteThreadTest');
		$suite->addTestSuite('ForumAddPostTest'); 
//		$suite->addTestSuite('ForumViewThreadTest');

		$suite->addTestSuite('ForumGetPostsTest');
		
		return $suite;
	}

	/**
	 * Called before test suites are run.
	 */
	protected function setUp() {
		print __METHOD__ . "\n";
		backupDatabase();
	}

	/**
	 * Called after test suites are run.
	 */
	protected function tearDown() {
		restoreDatabase();
		print "\n" . __METHOD__ . "\n";
	}
}

/**
 * Just a Demo Test Suite.
 * @author mark
 * @date Mar 12, 2010
 *
 */
class ForumDataQueryTest extends PHPUnit_Framework_TestCase {
	protected $db;

	public function setUp() {
		global $db;
		$this->db = $db;
	}

	public function testDummy() {
		$this->assertTrue(true);
	}
}
?>