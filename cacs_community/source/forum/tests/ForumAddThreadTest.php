<?php
/**
 * Test cases for adding new threads in the forum.
 * @author Mark McKelvy
 * @date March 27, 2010
 * @package development
 */
/**
 * Include Common functions
 */
include_once INCLUDE_PATH.'forum-common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

class ForumAddThreadTest extends PHPUnit_Framework_TestCase
{
	protected $db;
	protected $post;
	
	public function setUp()
	{
		global $db;
		$this->db = $db;	
		
		$this->post = array(
			'ContentID' => 9999,
			'CategoryID' => 1, 
	  		'AuthorID' => 1, 
	  		'Title' => 'xxDelete This Post', 
	  		'Tags' => 'xxtags, yytags', 
	  		'Body' => 'xxDelete this post body', 
	  		'IsPublished' => 1	
		);			
	}
	
	public function testAddThread()
	{
		$id = forumAddThread($this->db, $this->post);
		$this->assertTrue($id > 0);
		
		$q = "SELECT id 
			FROM content 
			WHERE 
			title = ? AND 
			tags = ? AND
			body = ? AND
			published = ?";
		
		$stmt = $this->db->prepareStmt($q);
		$stmt->execute(array(
			$this->post['Title'], 
			$this->post['Tags'], 
			$this->post['Body'],
			$this->post['IsPublished']
		));
		
		$this->post['ContentID'] = $stmt->fetchColumn();
		$this->assertNotNull($this->post['ContentID']);
		$this->assertEquals($id, $this->post['ContentID']);
		$teardownQ = array(
			"DELETE FROM authored WHERE content_id = ".$this->post['ContentID'],
			"DELETE FROM content_category WHERE content_id = ".$this->post['ContentID'],
			"DELETE FROM content WHERE id = ".$this->post['ContentID']	
		);
		
		foreach ($teardownQ as $q)
		{
			$stmt = $this->db->prepareStmt($q);
//			echo $q . "\n";
			$this->assertTrue($stmt->execute());
		}
	}
	
	public function tearDown()
	{
		
	}	
}
?>