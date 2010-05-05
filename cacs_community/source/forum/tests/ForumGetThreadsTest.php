<?php
/**
 * @todo Finish documentation
 * @package development
 */


if(!defined("TEST")){
    /**
     * Set testing mode on
     */
    define("TEST", 1);
}
/**
 * Include common functions
 */
include_once INCLUDE_PATH.'forum-common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Ok, this isn't the best way to test...but it works.
 * @author Mark
 *
 */
class ForumGetThreadsTest extends PHPUnit_Framework_TestCase
{
	protected $db;
	protected $setupQ;
	protected $teardownQ;
	protected $listing;
	
	public function addListing($contentID, $title, $authorId, $authorFirst, $authorLast, $createDate,
			$helpfulness, $likes, $dislikes, $views)
	{
		$this->listing[] = array(
			'ContentID' => $contentID, 
			'Title' => $title, 
			'AuthorID' => $authorId, 
			'AuthorFirst' => $authorFirst,
			'AuthorLast' => $authorLast,
			'CreateDate' => $createDate, 
			'Helpfulness' => $helpfulness, 
			'Likes' => $likes,	
			'Dislikes' => $dislikes, 
			'Views' => $views
		);
	}
	public function setUp()
	{
		global $db;
		$this->db = $db;
					
		$this->addListing(1, "Title 1", 1, "User1", "Lastname1", "2010-03-14 14:51:09", 5, 0, 0, 1);
		$this->addListing(2, "Title 2", 1, "User1", "Lastname1", "2010-03-14 17:51:09", 7, 4, 1, 0);
		$this->addListing(3, "Title 3", 1, "User1", "Lastname1", "2010-03-14 10:51:09", 15, 0, 0, 0);
		$this->addListing(4, "Title 4", 1, "User1", "Lastname1", "2010-03-14 14:52:09", 4, 0, 0, 0);
		$this->addListing(5, "Title 5", 1, "User1", "Lastname1", "2010-03-14 19:51:09", 31, 5, 0, 2);
		$this->addListing(6, "aTitle 6", 2, "User2", "Lastname2", "2010-03-14 14:50:09", 90, 0, 0, 3);
		$this->addListing(7, "Title 7", 4, "User4", "Lastname4", "2010-03-15 14:51:09", 0, 0, 0, 0);
		$this->addListing(15, "Title 8", 4, "User4", "Lastname4", "2010-03-14 11:51:09", 1, 0, 1, 1);
		
		$this->setupQ = array(
			"INSERT INTO user (firstname, lastname, id) VALUES ('User1', 'Lastname1', 1)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User2', 'Lastname2', 2)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User3', 'Lastname3', 3)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User4', 'Lastname4', 4)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User5', 'Lastname5', 5)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User6', 'Lastname6', 6)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User7', 'Lastname7', 7)",			
			"INSERT INTO category (name, id) VALUES ('Category', 1)",		
			// By title: 6, 1, 2, 3, 4, 5, 7, [15]
			// By Recent Post: 7, 5, 2, 4, 1, 6, [15], 3
			// By helpfulness: 6, 5, 3, 2, 1, 4, [15], 7
			"INSERT INTO content (type, id, helpfulness, title, create_date) VALUES ('Question', ".
				"1, 5, 'Title 1', strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:51:09'))",
			"INSERT INTO content (type, id, helpfulness, title, create_date) VALUES ('Question', ".
				"2, 7, 'Title 2', strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 17:51:09'))",
			"INSERT INTO content (type, id, helpfulness, title, create_date) VALUES ('Question', ".
				"3, 15, 'Title 3', strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 10:51:09'))",
			"INSERT INTO content (type, id, helpfulness, title, create_date) VALUES ('Question', ".
				"4, 4, 'Title 4', strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:52:09'))",
			"INSERT INTO content (type, id, helpfulness, title, create_date) VALUES ('Question', ".
				"5, 31, 'Title 5', strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 19:51:09'))",
			"INSERT INTO content (type, id, helpfulness, title, create_date) VALUES ('Question', ".
				"6, 90, 'aTitle 6', strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:50:09'))",
			"INSERT INTO content (type, id, helpfulness, title, create_date) VALUES ('Question', ".
				"7, 0, 'Title 7', strftime('%Y-%m-%d %H:%M:%S', '2010-03-15 14:51:09'))",
			"INSERT INTO content (type, id, helpfulness, title, create_date) VALUES ('Question', ".
				"15, 1, 'Title 8', strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 11:51:09'))",
			"INSERT INTO authored (user_id, content_id) VALUES (1, 1)",
			"INSERT INTO authored (user_id, content_id) VALUES (1, 2)",
			"INSERT INTO authored (user_id, content_id) VALUES (1, 3)",
			"INSERT INTO authored (user_id, content_id) VALUES (1, 4)",
			"INSERT INTO authored (user_id, content_id) VALUES (1, 5)",
			"INSERT INTO authored (user_id, content_id) VALUES (2, 6)",
			"INSERT INTO authored (user_id, content_id) VALUES (4, 7)",
			"INSERT INTO authored (user_id, content_id) VALUES (4, 15)",
			// By Comment: 7, 6, 4, 1, 3, 2, 5, [15]
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', ".
				"8, 1, 5, strftime('%Y-%m-%d %H:%M:%S', '2010-03-16 14:51:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', ".
				"9, 2, 7, strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 17:51:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', ".
				"10, 3, 15, strftime('%Y-%m-%d %H:%M:%S', '2010-03-15 10:51:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', ".
				"11, 4, 5, strftime('%Y-%m-%d %H:%M:%S', '2010-03-19 14:52:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', ".
				"12, 5, 31, strftime('%Y-%m-%d %H:%M:%S', '2010-03-13 19:51:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', ".
				"13, 6, 90, strftime('%Y-%m-%d %H:%M:%S', '2010-03-20 14:51:09'))",
			"INSERT INTO content (type, id, parent_id, helpfulness, create_date) VALUES ('Comment', ".
				"14, 7, 0, strftime('%Y-%m-%d %H:%M:%S', '2010-03-21 14:51:09'))",
			"INSERT INTO forum_content (root_id, content_id) VALUES (1, 8)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (2, 9)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (3, 10)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (4, 11)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (5, 12)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (6, 13)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (7, 14)",
				
			"INSERT INTO content_category (content_id, category_id) VALUES (1, 1)",
			"INSERT INTO content_category (content_id, category_id) VALUES (2, 1)",
			"INSERT INTO content_category (content_id, category_id) VALUES (3, 1)",
			"INSERT INTO content_category (content_id, category_id) VALUES (4, 1)",
			"INSERT INTO content_category (content_id, category_id) VALUES (5, 1)",
			"INSERT INTO content_category (content_id, category_id) VALUES (6, 1)",
			"INSERT INTO content_category (content_id, category_id) VALUES (7, 1)",
			"INSERT INTO content_category (content_id, category_id) VALUES (15, 2)",
			// BY Like: 5, 2, 1, 3, 4, 6, 7, [15]
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (1, 2, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (2, 2, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (3, 2, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (4, 2, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (5, 5, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (1, 5, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (2, 5, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (6, 5, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (7, 5, 1)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (6, 2, 0)",
			"INSERT INTO user_likes_content (user_id, content_id, likes) VALUES (6, 15, 0)",
			// By views: 6, 5, 1, [15], 2, 3, 4, 7
			"INSERT INTO read (user_id, content_id) VALUES (1, 5)",
			"INSERT INTO read (user_id, content_id) VALUES (2, 5)",
			"INSERT INTO read (user_id, content_id) VALUES (3, 1)",
			"INSERT INTO read (user_id, content_id) VALUES (3, 15)",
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
			"DELETE FROM read",
			"DELETE FROM authored"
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
//		foreach ($this->teardownQ as $q)
//		{
//			$stmt = $this->db->prepareStmt($q);
//			$stmt->execute();
//		}
	}
	
	public function testGetNormal()
	{
		// By title: 6, 1, 2, 3, 4, 5, 7, [15]
		$results = forumGetThreads($this->db, 0, ListingType::NORMAL, SortOrder::ASC);
		$this->verifyListings(array(6, 1, 2, 3, 4, 5, 7, 15), $results);
	}
	
	public function testGetLiked()
	{
		// BY Like: 5, 2, 1, 3, 4, 6, 7, [15]
		$results = forumGetThreads($this->db, 0, ListingType::LIKED, SortOrder::DESC);
		$this->verifyListings(array(5, 2, 1, 3, 4, 6, 7, 15), $results);	
	}
	
	public function testGetViews()
	{
		// By views: 6, 5, 1, [15], 2, 3, 4, 7
		$results = forumGetThreads($this->db, 0, ListingType::VIEWS, SortOrder::DESC);
		$this->verifyListings(array(6, 5, 1, 15, 2, 3, 4, 7), $results);
	}
	
	public function testGetHelpfulness()
	{
		// By helpfulness: 6, 5, 3, 2, 1, 4, [15], 7
		$results = forumGetThreads($this->db, 0, ListingType::HELPFULNESS, SortOrder::DESC);
		$this->verifyListings(array(6, 5, 3, 2, 1, 4, 15, 7), $results);	
	}
	
	public function testGetRecentPosts()
	{
		// By Recent Post: 7, 5, 2, 4, 1, 6, [15], 3
		$results = forumGetThreads($this->db, 0, ListingType::RECENT_POST, SortOrder::DESC);
		$this->verifyListings(array(7, 5, 2, 4, 1, 6, 15, 3), $results);	
	}
	
	public function testGetRecentComments()
	{
		// By Comment: 7, 6, 4, 1, 3, 2, 5, [15]
		$results = forumGetThreads($this->db, 0, ListingType::RECENT_COMMENT, SortOrder::DESC);
		$this->verifyListings(array(7, 6, 4, 1, 3, 2, 5, 15), $results);
	}
	
	public function verifyListings($indices, $results)
	{
		for ($i = 0; $i < count($indices); $i++)
		{
			$listing_index = $indices[$i];
			if ($listing_index == 15)
				$listing_index = 8;
			$listing_index--;
			
			$this->assertEquals($this->listing[$listing_index]['ContentID'], $results[$i]['ContentID']);
			$this->assertEquals($this->listing[$listing_index]['Title'], $results[$i]['Title']);
			$this->assertEquals($this->listing[$listing_index]['AuthorID'], $results[$i]['AuthorID']);
			$this->assertEquals($this->listing[$listing_index]['AuthorFirst'] . " " . $this->listing[$listing_index]['AuthorLast'], 
				$results[$i]['AuthorName']);
			$this->assertEquals($this->listing[$listing_index]['CreateDate'], $results[$i]['CreateDate']);
			$this->assertEquals($this->listing[$listing_index]['Helpfulness'], $results[$i]['Helpfulness']);
			$this->assertEquals($this->listing[$listing_index]['Likes'], $results[$i]['Likes']);
			$this->assertEquals($this->listing[$listing_index]['Dislikes'], $results[$i]['Dislikes']);
			$this->assertEquals($this->listing[$listing_index]['Views'], $results[$i]['Views']);
		}
	}	
}
?>