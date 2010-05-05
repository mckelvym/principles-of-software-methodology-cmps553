n<?php
/**
 * Test forum search queries. 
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

class ForumSearchTest extends PHPUnit_Framework_TestCase
{
	protected $db;
	
	public function setUp()
	{
		global $db;
		$this->db = $db;	

		$this->setupQ = array(
			"INSERT INTO user (firstname, lastname, id) VALUES ('User1', 'Lastname1', 1)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User2', 'Lastname2', 2)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User3', 'Lastname3', 3)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User4', 'Lastname4', 4)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User5', 'Lastname5', 5)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User6', 'Lastname6', 6)",
			"INSERT INTO user (firstname, lastname, id) VALUES ('User7', 'Lastname7', 7)",
			"INSERT INTO content (type, id, published,title, body, tags) VALUES ('Question', ".
				"1, 1, 'QTitle 1', 'This is my body, man', 'tag, you, are, it')",
			"INSERT INTO content (type, id, published,title, body, tags) VALUES ('Question', ".
				"2, 1, 'aTitle 2', 'What a fun body', 'guten tag')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Question', ".
				"3, 1, 'Title 3', 'boring body')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Question', ".
				"4, 1, 'Title 4', 'another body')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Question', ".
				"5, 1, 'Title 5', 'sounding like a murderer')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Question', ".
				"6, 1, 'aTitle 6',  'we found another body')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Question', ".
				"7, 1, 'Title 7',  'there are bodies everywhere')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Question', ".
				"15, 1, 'Title 8', 'where can i get a body')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Comment', ".
				"8, 1, 'crazy', 'just plain crazy man')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Comment', ".
				"9, 1, 'no comment', 'but this is a comment...whoa')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Comment', ".
				"10, 1, 'typing', 'just trying this out')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Comment', ".
				"11, 1, 'i have nothing to say', 'or do i')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Comment', ".
				"12, 1, 'just two more left', 'figure out what i am talking about')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Comment', ".
				"13, 1, 'search me', 'this is searchable')",
			"INSERT INTO content (type, id, published,title, body) VALUES ('Comment', ".
				"14, 1, 'query', 'yeah, ape query')",
			"INSERT INTO authored (user_id, content_id) VALUES (1, 1)",
			"INSERT INTO authored (user_id, content_id) VALUES (1, 2)",
			"INSERT INTO authored (user_id, content_id) VALUES (1, 3)",
			"INSERT INTO authored (user_id, content_id) VALUES (1, 4)",
			"INSERT INTO authored (user_id, content_id) VALUES (1, 5)",
			"INSERT INTO authored (user_id, content_id) VALUES (2, 6)",
			"INSERT INTO authored (user_id, content_id) VALUES (4, 7)",
			"INSERT INTO authored (user_id, content_id) VALUES (5, 8)",
			"INSERT INTO authored (user_id, content_id) VALUES (5, 9)",
			"INSERT INTO authored (user_id, content_id) VALUES (5, 10)",
			"INSERT INTO authored (user_id, content_id) VALUES (6, 11)",
			"INSERT INTO authored (user_id, content_id) VALUES (6, 12)",
			"INSERT INTO authored (user_id, content_id) VALUES (7, 13)",
			"INSERT INTO authored (user_id, content_id) VALUES (4, 14)",
			"INSERT INTO authored (user_id, content_id) VALUES (4, 15)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (1, 8)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (2, 9)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (3, 10)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (4, 11)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (5, 12)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (6, 13)",
			"INSERT INTO forum_content (root_id, content_id) VALUES (7, 14)",
		);
		
		$this->teardownQ = array(
			"DELETE FROM user",
			"DELETE FROM content",
			"DELETE FROM forum_content",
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
	
	public function testSearch()
	{
		$results = forumContentSearch($this->db, "aTitl");
		$this->assertEquals(2, count($results));
		$results = forumContentSearch($this->db, "boring");
		$this->assertEquals(1, count($results));
		$results = forumContentSearch($this->db, "murder");
		$this->assertEquals(1, count($results));
		$results = forumContentSearch($this->db, "aTitl");
		$this->assertEquals(2, count($results));
		$results = forumContentSearch($this->db, "body");
		$this->assertEquals(6, count($results));
		$results = forumContentSearch($this->db, "query");
		$this->assertEquals(1, count($results));
		$results = forumContentSearch($this->db, "tag");
		$this->assertEquals(2, count($results));
		$results = forumContentSearch($this->db, "nothing");
		$this->assertEquals(1, count($results));
		$results = forumContentSearch($this->db, "kangaroo");
		$this->assertEquals(0, count($results));
		$results = forumContentSearch($this->db, "man");
		$this->assertEquals(2, count($results));
		$results = forumContentSearch($this->db, "ape");
		$this->assertEquals(1, count($results));
		$results = forumContentSearch($this->db, "another");
		$this->assertEquals(2, count($results));		
	}
	
	public function tearDown()
	{
		
	}	
}
?>