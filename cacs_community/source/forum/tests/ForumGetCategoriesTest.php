<?php
/**
 * Test cases for getting the category listing by various search options.
 * @author Mark McKelvy
 * @date March 27, 2010
 * @package development
 */
/**
 * Include common functions
 */
include_once INCLUDE_PATH.'forum-common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

class ForumGetCategoriesTest extends PHPUnit_Framework_TestCase
{
	protected $db;
	protected $setupQ;
	protected $teardownQ;
	
	public function setUp()
	{
		global $db;
		$this->db = $db;	
		
		$this->setupQ = array(
			"INSERT INTO user (firstname, id) VALUES ('User1', 1)",
			"INSERT INTO user (firstname, id) VALUES ('User2', 2)",
			"INSERT INTO user (firstname, id) VALUES ('User3', 3)",
			"INSERT INTO user (firstname, id) VALUES ('User4', 4)",
			"INSERT INTO user (firstname, id) VALUES ('User5', 5)",
			"INSERT INTO user (firstname, id) VALUES ('User6', 6)",
			"INSERT INTO user (firstname, id) VALUES ('User7', 7)",			
			"INSERT INTO category (name, id) VALUES ('L1C1', 1)",
			"INSERT INTO category (name, id) VALUES ('L1C2', 2)",
			"INSERT INTO category (name, id) VALUES ('L1C3', 3)",
			"INSERT INTO category (name, id) VALUES ('L1C4', 4)",
			"INSERT INTO category (name, id) VALUES ('L1C5', 5)",
			"INSERT INTO category (name, id) VALUES ('L1C6', 6)",
			"INSERT INTO category (name, id, parent_id) VALUES ('L2C1S1', 7, 1)",
			"INSERT INTO category (name, id, parent_id) VALUES ('L2C1S2', 8, 1)",
			"INSERT INTO category (name, id, parent_id) VALUES ('L2C1S3', 9, 1)",
			// By Recent Post: L1C4 (most), L1C2, L1C1, L1C3
			"INSERT INTO content (type, id, helpfulness, create_date) VALUES ('Question', 1, 5, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:51:09'))",
			"INSERT INTO content (type, id, helpfulness, create_date) VALUES ('Question', 2, 7, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 17:51:09'))",
			"INSERT INTO content (type, id, helpfulness, create_date) VALUES ('Question', 3, 15, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 10:51:09'))",
			"INSERT INTO content (type, id, helpfulness, create_date) VALUES ('Question', 4, 5, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:52:09'))",
			"INSERT INTO content (type, id, helpfulness, create_date) VALUES ('Question', 5, 31, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 19:51:09'))",
			"INSERT INTO content (type, id, helpfulness, create_date) VALUES ('Question', 6, 90, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:51:09'))",
			"INSERT INTO content (type, id, helpfulness, create_date) VALUES ('Question', 7, 0, strftime('%Y-%m-%d %H:%M:%S', '2010-03-15 14:51:09'))",
			// COMMENTS
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', 8, 1, 5, strftime('%Y-%m-%d %H:%M:%S', '2010-03-16 14:51:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', 9, 2, 7, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 17:51:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', 10, 3, 15, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 10:51:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', 11, 4, 5, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:52:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', 12, 5, 31, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 19:51:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', 13, 6, 90, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:51:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', 14, 7, 0, strftime('%Y-%m-%d %H:%M:%S', '2010-03-15 14:51:09'))",
			"INSERT INTO forum_content (root_id, content_id) VALUES (1, 8)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (2, 9)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (3, 10)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (4, 11)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (5, 12)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (6, 13)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (7, 14)",
			// By Helpfulness: L1C3 (90), L1C1 (32), L1C2(31), L2C1S2 (9)		
			"INSERT INTO content_category (content_id, category_id) VALUES (1, 1)",
			"INSERT INTO content_category (content_id, category_id) VALUES (2, 1)",
			"INSERT INTO content_category (content_id, category_id) VALUES (3, 1)",
			"INSERT INTO content_category (content_id, category_id) VALUES (4, 1)",
			"INSERT INTO content_category (content_id, category_id) VALUES (5, 2)",
			"INSERT INTO content_category (content_id, category_id) VALUES (1, 8)",
			"INSERT INTO content_category (content_id, category_id) VALUES (5, 8)",
			"INSERT INTO content_category (content_id, category_id) VALUES (6, 3)",
			"INSERT INTO content_category (content_id, category_id) VALUES (7, 4)",
			// BY Like: L1C2 (5), L1C1 (4), L2C1S2 (4) 
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (1, 2, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (2, 2, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (3, 2, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (4, 2, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (5, 5, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (1, 5, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (2, 5, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (6, 5, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (7, 5, 1)",
			// By views: L1C3 (3), L1C2 (2), L1C1 (1), L2C1S2 (2)
			"INSERT INTO read (user_id, content_id) VALUES (1, 5)",
			"INSERT INTO read (user_id, content_id) VALUES (2, 5)",
			"INSERT INTO read (user_id, content_id) VALUES (3, 1)",
			"INSERT INTO read (user_id, content_id) VALUES (1, 6)",
			"INSERT INTO read (user_id, content_id) VALUES (7, 6)",
			"INSERT INTO read (user_id, content_id) VALUES (6, 6)",
		);
		
		$this->teardownQ = array(
			"DROP TRIGGER IF EXISTS insert_content_creation_date",
			"DELETE FROM user",
			"DELETE FROM content",
			"DELETE FROM category",
			"DELETE FROM content_category",
			"DELETE FROM user_likes_content",
			"DELETE FROM forum_content",
			"DELETE FROM read"
		);
		
		foreach ($this->teardownQ as $q)
		{
			$stmt = $this->db->prepareStmt($q);
//			echo $q . "\n";
			$this->assertTrue($stmt->execute());
		}
		
		foreach ($this->setupQ as $q)
		{
			$stmt = $this->db->prepareStmt($q);
//			echo $q . "\n";
			$this->assertTrue($stmt->execute());
		}		
	}
	
	public function tearDown()
	{
		
	}
	
	public function testGetNormal()
	{
		$results = forumGetCategories($this->db, 0, ListingType::NORMAL, SortOrder::ASC);
		$this->assertTrue($results[0][1] == 1);
		$this->assertTrue($results[1][1] == 2);		
	}
	
	public function testGetByLikes()
	{
		// BY Like: L1C2 (5), L1C1 (4), L2C1S2 (4) 
		$results = forumGetCategories($this->db, 0, ListingType::LIKED,	SortOrder::DESC);
		$this->assertTrue($results[0][1] == 2);
		$this->assertTrue($results[1][1] == 1);
		
		$results = forumGetCategories($this->db, 1, ListingType::LIKED,	SortOrder::DESC);
		$this->assertTrue($results[0][1] == 8);		
	}
	
	public function testGetByViews()
	{		
		//By views: L1C3 (3), L1C2 (2), L1C1 (1), L2C1S2 (2)
		$results = forumGetCategories($this->db, 0, ListingType::VIEWS,	SortOrder::DESC);
		$this->assertTrue($results[0][1] == 3);
		$this->assertTrue($results[1][1] == 2);
		$this->assertTrue($results[2][1] == 1);
		
		$results = forumGetCategories($this->db, 1, ListingType::VIEWS,	SortOrder::DESC);
		$this->assertTrue($results[0][1] == 8);		
	}
	
	public function testGetHelpfulness()
	{
		// By Helpfulness: L1C3 (90), L1C1 (32), L1C2(31), L2C1S2 (9)		
		
		$results = forumGetCategories($this->db, 0, ListingType::HELPFULNESS, SortOrder::DESC);
		$this->assertTrue($results[0][1] == 3);
		$this->assertTrue($results[1][1] == 1);
		$this->assertTrue($results[2][1] == 2);
		
		$results = forumGetCategories($this->db, 1, ListingType::HELPFULNESS, SortOrder::DESC);
		$this->assertTrue($results[0][1] == 8);		
	}
	
	public function testGetRecentPosts()
	{
		// By Recent Post: L1C4 (most), L1C2, L1C1, L1C3
		$results = forumGetCategories($this->db, 0, ListingType::RECENT_POST, SortOrder::DESC);
		$this->assertTrue($results[0][1] == 4);
		$this->assertTrue($results[1][1] == 2);
		$this->assertTrue($results[2][1] == 1);
		$this->assertTrue($results[3][1] == 3);		
		
		$results = forumGetCategories($this->db, 1, ListingType::RECENT_POST, SortOrder::DESC);
		$this->assertTrue($results[0][1] == 8);		
	}
	
	public function testGetRecentComments()
	{
		// By Recent Post: L1C4 (most), L1C2, L1C1, L1C3
		$results = forumGetCategories($this->db, 0, ListingType::RECENT_COMMENT, SortOrder::DESC);
		$this->assertTrue($results[0][1] == 1);
		$this->assertTrue($results[1][1] == 4);
		$this->assertTrue($results[2][1] == 2);
		$this->assertTrue($results[3][1] == 3);		
		
		$results = forumGetCategories($this->db, 1, ListingType::RECENT_COMMENT, SortOrder::DESC);
		$this->assertTrue($results[0][1] == 8);		
	}		
}
?>