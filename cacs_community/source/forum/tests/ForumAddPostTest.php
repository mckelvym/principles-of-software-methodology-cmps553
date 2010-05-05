<?php
include_once INCLUDE_PATH.'forum-common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

class ForumAddPostTest extends PHPUnit_Framework_TestCase
{
	protected $db;
	protected $post;
	
	public function setUp()
	{
		global $db;
		$this->db = $db;	
		
		$this->post = array(
			'AuthorID' => 1,
			'RootContentID' => 1, 
	  		'ParentContentID' => 1, 
	  		'Title' => 'AddPostTest', 
	  		'Body' => 'AddPostTest', 
	  		'IsPublished' => 1	
		);			
	}
	
	public function testAddPost()
	{
		
		$id = addPost($this->db, $this->post);
		$this->assertEquals($id, 1);
		
		$q = "SELECT id 
			FROM content 
			WHERE 
			title = ? AND 
			body = ? AND
			published = ?";
		
		$stmt = $this->db->prepareStmt($q);
		$stmt->execute(array(
			$this->post['Title'], 
			$this->post['Body'],
			$this->post['IsPublished']
		));
		
		$this->post['ContentID'] = $stmt->fetchColumn();
		$this->assertNotNull($this->post['ContentID']);
		
		
		//$this->assertTrue(isUserSubscribedToContent($db, $this->post['AuthorID'], $this->post['RootContentID']));
		
		//query whether id is in content
		$q = "SELECT count(*) 
			FROM user_subscribes_content
			WHERE 
			user_id = ? AND 
			content_id = ?";
		
		$stmt = $this->db->prepareStmt($q);
		$stmt->execute(array(
			$this->post['AuthorID'], 
			$this->post['RootContentID'],
		));
		$this->assertEquals(1,$stmt->fetchColumn());//*/
		
		$teardownQ = array(
			"DELETE FROM authored WHERE content_id = ".$this->post['ContentID'],
			"DELETE FROM forum_content WHERE content_id = ".$this->post['ContentID'],
			"DELETE FROM content WHERE id = ".$this->post['ContentID'],
		 	"DELETE FROM user_subscribes_content WHERE user_id = ".$this->post['AuthorID']." AND content_id = ".$this->post['RootContentID']	
		);
		
		foreach ($teardownQ as $q)
		{
			$stmt = $this->db->prepareStmt($q);
			$this->assertTrue($stmt->execute());
		}
	}
	
	public function tearDown()
	{
		
	}	
}
?>