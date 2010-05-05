<?php
include_once INCLUDE_PATH.'forum-common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

class ForumGetPostsTest extends PHPUnit_Framework_TestCase
{
	protected $db;
 
	public function setUp()
	{
		global $db;
		$this->db = $db;

		$this->setupQ = array(
			"INSERT INTO user (firstname, id,lastname,show_email,email) VALUES ('User1', 1,'PuffDaddy',1,'user1@gmail.com')",
			"INSERT INTO user (firstname, id, lastname,show_email,email) VALUES ('User2', 2, 'Kingpin',0,'user2@gmail.com')",
		 
			"INSERT INTO content(parent_id,body,helpfulness,create_date) VALUES ('','Question',6,strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:51:09'))",
			"INSERT INTO content(parent_id,body,helpfulness,create_date) VALUES (1,'Child1',7,strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:52:09'))",
			"INSERT INTO content(parent_id,body,helpfulness,create_date) VALUES (1,'Child2',5,strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:53:09'))",
			"INSERT INTO content(parent_id,body,helpfulness,create_date) VALUES (2,'GrandChild1',1,strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:55:09'))",
		    "INSERT INTO content(parent_id,body,helpfulness,create_date) VALUES (2,'GrandChild2',2,strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:56:09'))",
			"INSERT INTO content(parent_id,body,helpfulness,create_date) VALUES (3,'GrandChildA',6,strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:57:09'))",
			"INSERT INTO content(parent_id,body,helpfulness,create_date) VALUES (3,'GrandChildB',5,strftime('%Y-%m-%d %H:%M:%S', '2010-03-14 14:58:09'))",
		
			"INSERT INTO forum_content(root_id,content_id) VALUES (1,2)",
			"INSERT INTO forum_content(root_id,content_id) VALUES (1,3)",
			"INSERT INTO forum_content(root_id,content_id) VALUES (1,4)",
			"INSERT INTO forum_content(root_id,content_id) VALUES (1,5)",
			"INSERT INTO forum_content(root_id,content_id) VALUES (1,6)",
			"INSERT INTO forum_content(root_id,content_id) VALUES (1,7)",
		
			"INSERT INTO authored(user_id,content_id) VALUES(1,1)",
			"INSERT INTO authored(user_id,content_id) VALUES(2,2)",
			"INSERT INTO authored(user_id,content_id) VALUES(1,3)",
			"INSERT INTO authored(user_id,content_id) VALUES(2,4)",
			"INSERT INTO authored(user_id,content_id) VALUES(1,5)",
			"INSERT INTO authored(user_id,content_id) VALUES(2,6)",
			"INSERT INTO authored(user_id,content_id) VALUES(1,7)"
		
		);
		
		 $this->teardownQ = array(
			"DROP TRIGGER IF EXISTS insert_content_creation_date",
			"DELETE FROM user",
			"DELETE FROM content",
			"DELETE FROM forum_content",
		 	"DELETE FROM authored",
		);
		
		foreach ($this->teardownQ as $q)
		{
			$stmt = $this->db->prepareStmt($q);
			$this->assertTrue($stmt->execute());
		}
		foreach ($this->setupQ as $q)
		{
			$stmt = $this->db->prepareStmt($q);
//			echo $q . "\n";
			$this->assertTrue($stmt->execute());
		}	

	}
	
	public function testGetPostsNormalOrder()
	{
		$results = getPosts($this->db,1,ListingType::NORMAL,SortOrder::ASC);
		
		$this->assertEquals($results[0]['id'],2);
		$this->assertEquals($results[1]['id'],4);
		$this->assertEquals($results[2]['id'],5);
		$this->assertEquals($results[3]['id'],3);
		$this->assertEquals($results[4]['id'],6);
		$this->assertEquals($results[5]['id'],7);
	}
	public function testGetPostsReversedNormalOrder()
	{
		$results = getPosts($this->db,1,ListingType::NORMAL,SortOrder::DESC);
		$this->assertEquals($results[0]['id'],3);
		$this->assertEquals($results[1]['id'],6);
		$this->assertEquals($results[2]['id'],7);
		$this->assertEquals($results[3]['id'],2);
		$this->assertEquals($results[4]['id'],4);
		$this->assertEquals($results[5]['id'],5);
	}
	public function testGetPostsLeastHelpfulnessOrder()
	{
		$results = getPosts($this->db,1,ListingType::HELPFULNESS,SortOrder::ASC);
		$this->assertEquals($results[0]['id'],3);
		$this->assertEquals($results[1]['id'],6);
		$this->assertEquals($results[2]['id'],7);
		$this->assertEquals($results[3]['id'],2);
		$this->assertEquals($results[4]['id'],4);
		$this->assertEquals($results[5]['id'],5);
	}
	public function testGetPostsMostHelpfulnessOrder()
	{
		$results = getPosts($this->db,1,ListingType::HELPFULNESS,SortOrder::DESC);
		$this->assertEquals($results[0]['id'],2);
		$this->assertEquals($results[1]['id'],4);
		$this->assertEquals($results[2]['id'],5);
		$this->assertEquals($results[3]['id'],3);
		$this->assertEquals($results[4]['id'],6);
		$this->assertEquals($results[5]['id'],7);
	}
	public function testGetPosts()
	{
		$results = getPosts($this->db,1,ListingType::NORMAL,SortOrder::ASC);
		$this->assertEquals($results[0]['email'],""); //has show_email disabled
		$this->assertEquals($results[2]['email'],"user1@gmail.com"); //has show_email enabled
		$this->assertEquals($results[1]['firstname'],"User2");   
		$this->assertEquals(count($results),6);
	}

	
	public function tearDown()
	{
 

	}	
}
?>