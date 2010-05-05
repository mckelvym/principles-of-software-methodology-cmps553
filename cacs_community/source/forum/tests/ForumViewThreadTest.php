<?php
/**
 * @author Charles LeDoux
 * @date March 24, 2010
 * @package development
 */


/**
 * Allow access to all functions.
 */
include_once INCLUDE_PATH.'forum-common.php';
// Enable running individually and from alltests.php
//include_once '../include/forum-common.php';
/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test the view-thread.php script.
 * @package development
 */
class ForumViewThreadTest extends PHPUnit_Framework_TestCase {
	/**
	 * Set up the database for this test.
	 */
	public static function setUpBeforeClass() {
                global $db;
		clearDatabase($db) or die(__METHOD__."Unable to clear database");
                setTestDatabase($db, "ForumViewThreadTest.sql") or die(__METHOD__."Unable to set database Data");
	}

	/**
	 * Prints extra debugging info if true.
	 * @var bool 
	 */
	private $verbose = false;

	/**
	 * Performs tests on thread-view.php.
	 *
	 * <p>
	 * Tests the following:
	 * <ul>
	 * <li>Root thread id is expected value</li>
	 * <li>Expected number of replies are present</li>
	 * <li>User data (Name, email, etc) matches expected</li>
	 * <li>Thread data (Body, title, etc) matches expected</li>
	 * <li>There were no fatal errors caught in the page (Using $error array)</li>
	 * </ul>
	 * </p>
	 *
	 * <p>
	 * This test assumes the correct functionality of all data functions in
	 * *data-query.php.<br />
	 * </p>
	 *
	 * @param int $user_id_top Id of the user who posted top reply
	 * @param int $user_id_replies Id of the user in the replys.  It is assumed
	 * that only one user is in the replies.
	 * @param int $thread_id Id of the root thread
	 * @dataProvider providerThreadView
	 */
	public function testThreadView($user_id_top, $user_id_replies, $thread_id) {
		global $db;
		global $thread_display;
		global $user_display;
		$user_data[] = $this->getTestUserData($db, $user_id_top);
		$user_data[] = $this->getTestUserData($db, $user_id_replies);
		$thread_data[] = $this->getTestPostData($db, $thread_id);
		$thread_data_replies = $this->getTestPostData($db, $thread_id, true);
		foreach($thread_data_replies as $value){
			$thread_data[] = $value;
		}
		$_REQUEST["thread-id"] = $thread_id;

		// Suppress output from file.
		ob_start();
		include MODULE_PATH."thread-view.php";
		ob_end_clean();

		//Display fatal errors caught in script
		if(!empty($error)){
			print "Fatal Errors:\n";
			foreach($error as $message)
				print $message."\n";
		}
		// Check for any fatal errors caught in script
		$this->assertTrue(empty($error));

		// Test looking for correct question
		$this->assertEquals($thread_id, $root_id);

		// Check for proper number of children
		$this->assertEquals(3, count($thread_data_replies));

		// Check user info correct for the first and second users
		// If these are correct, all users should be correct
		foreach($user_data[0] as $key => $value){
			$compare = $users[0][$key];
			$this->assertEquals($value, $compare);
		}
		foreach($user_data[1] as $key => $value){
			$compare = $users[1][$key];
			$this->assertEquals($value, $compare);
		}

		if($this->verbose){
			print "*****Thread data comparison*****\n";
			print "Expected data:\n";
			print_r($thread_data);
			print "Received data:\n";
			print_r($posts);
			print "\n\n";
		}
		// Check to make sure thread data is what's expected
		$this->assertEquals($thread_data, $posts);

		//Display Warnings caught in script
		if($this->verbose && !empty($warning)){
			foreach($warning as $message){
				print $message."\n";
			}
		}


	}

	/**
	 * Tests if correct sort values are being set.
	 *
	 * <p>
	 * This does not test if the threads are returned or displayed in the proper
	 * order.  It is assumed that the thread getting functions will properly sort
	 * the threads and return them in the correct order to display.  This should
	 * be tested in the testing suite for that function.
	 * </p>
	 *
	 * <p>
	 * The following cases are tested:
	 * <ul>
	 * <li>Sort by oldest first.</li>
	 * <li>Sort by newest first.</li>
	 * <li>Sort by most helpful first.</li>
	 * <li>Sort by most liked first.</li>
	 * </ul>
	 *
	 * @global db_info $db Global database link
	 * @global array $thread_display Defined in forum-constants.php.
	 * Needed for proper functioning of view-thread.php
	 * @global array $user_display Defined in forum-constants.php.
	 * Needed for proper functioning of view-thread.php
	 * @param int $p_order The sort order testing.
	 * @dataProvider providerOrderBy
	 */
	public function testOrderBy($p_order){
		global $db;
		global $thread_display;
		global $user_display;
		// Set test data
		$_REQUEST["order-by"]=$p_order;

			switch($p_order){
				case ListingType::NORMAL :
					$direction = SortOrder::ASC;
					break;
				case ListingType::REVERSE_NORMAL :
					$direction = SortOrder::DESC;
					break;
				case ListingType::HELPFULNESS :
					$direction = SortOrder::DESC;
					break;
				case ListingType::LIKED :
					$direction = SortOrder::DESC;
					break;
			}

		if($this->verbose){
			print "Testing order by: ";
			switch($p_order){
				case ListingType::NORMAL :
					print "Oldest first\n";
					break;
				case ListingType::REVERSE_NORMAL :
					print "Newest first\n";
					break;
				case ListingType::HELPFULNESS :
					print "Most helpful\n";
					break;
				case ListingType::LIKED :
					print "Most liked\n";
					break;
			}
		}

		// Suppress output from file.
		ob_start();
		include MODULE_PATH."thread-view.php";
		ob_end_clean();

		// Make sure sort by and order direction variables have correct value
		$this->assertEquals($p_order, $order_by);
		$this->assertEquals($direction, $order_direction);

		if($this->verbose){
			print "\n";
		}
	}

	/**
	 * Provides the data to test thread view script.
	 *
	 * @return array Values for testThreadView testing
	 */
	public function providerThreadView() {
		return array(array(1,2,1));
	}

	/**
	 * Provides the data to test sort order.
	 * 
	 * @return array Values for testOrderBy
	 */
	public function providerOrderBy(){
		return array(
			array(ListingType::LIKED),
			array(ListingType::HELPFULNESS),
			array(ListingType::NORMAL),
			array(ListingType::REVERSE_NORMAL));
	}

	/**
	 * Get the data listed in $user_display defined in forum-constants for the
	 * specified user.
	 *
	 * @global array $user_display Defined in forum-constants.php.
	 * @param db_info $db Global database link.
	 * @param int $p_id The id of the user getting info on.
	 * @return array The data for the user.
	 */
	public function getTestUserData($db, $p_id) {
		global $user_display;
		$user_disp = $user_display;
		//Handle the difference between getUserData() and getPosts()
		$user_disp["Rating"] = "helpfulness";
		// This assumes proper functionality in getUserData.
		// This should have been tested and verified working correctly
		$user=array();
		$result=getUserData($db, $p_id);
		foreach($user_disp as $key => $value) {
			if(isset($result[$value])) {
				$user[$key]=$result[$value];
			}
		}
		$user["Name"]=$user["First Name"]." ".$user["Last Name"];
		unset($user["First Name"]);
		unset($user["Last Name"]);
		return $user;
	}

	/**
	 * Get the thread data listed in $thread_display defined in forum-constants.php
	 * @global array $thread_display Defined in forum-constants.php
	 * @param db_info $db Global database link
	 * @param int $p_id Id of the thread to get information about.
	 * @param bool $p_get_children If true, get the information about the thread's
	 * children rather than the thread itself.
	 * @return array An array containing the thread data.  If $p_get_children == true
	 * then it is an array of arrays containing each child thread's data.
	 */
	private function getTestPostData($db, $p_id, $p_get_children=false) {
		global $thread_display;
		$ret = array();
		if(!$p_get_children) {
			$result = getThread($db, $p_id);
			$ret["id"] = $result["id"];
			foreach($thread_display as $key =>$value) {
				if(isset($result[$value])) {
					$ret[$key] = $result[$value];
				}
			}
		}
		else {
			$result = getPosts($db,$p_id);

			$i=1;
			foreach($result as $thread) {
				$ret[$i]["id"]=$thread["id"];
				$ret[$i]["nesting"]=$thread["nest_level"];
				//List of values to not include during loop
				$exclude=array("id", "nest_level");
				foreach($thread_display as $key=>$value) {
					if(isset($thread[$value])) {
						$ret[$i][$key] = $thread[$value];
					}
				}
				$i++;
			}
		}
		return $ret;
	}
}
?>
