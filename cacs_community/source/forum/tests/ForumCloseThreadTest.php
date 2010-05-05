<?php
/**
 * Test cases for closing threads in the forum.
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

class ForumCloseThreadTest extends PHPUnit_Framework_TestCase
{
	protected $post;
	
	public function setUp()
	{
		global $db;
		
		$this->post = array(
			'CategoryID' => 1, 
	  		'AuthorID' => 1, 
	  		'Title' => 'xxCloseThreadTest', 
	  		'Tags' => 'xxCloseThreadTest', 
	  		'Body' => 'xxCloseThreadTest', 
	  		'IsPublished' => 1	
		);			
		
		$this->post['ContentID'] = forumAddThread($db, $this->post);
		$this->assertTrue($this->post['ContentID'] > 0);
		
		$child = array(
			'RootContentID' => $this->post['ContentID'],
			'ParentContentID' => $this->post['ContentID'],
	  		'AuthorID' => 1, 
	  		'Title' => 'xxCloseThreadTest2', 
	  		'Body' => 'xxCloseThreadTest2', 
	  		'IsPublished' => 1	
		);
		$grandChild = array(
			'RootContentID' => $this->post['ContentID'],
			'ParentContentID' => $this->post['ContentID']+1,//assumption: previous $child is inserted right after $this->post
	  		'AuthorID' => 1, 
	  		'Title' => 'xxCloseThreadTest3', 
	  		'Body' => 'xxCloseThreadTest3', 
	  		'IsPublished' => 1	
		);
		$this->assertEquals(1,addPost($db, $child));
		$this->assertEquals(1,addPost($db, $grandChild));
	    
	}
	
	public function tearDown()
	{
		global $db;
 
		$teardownQ = array(
			"DELETE FROM authored WHERE content_id = ".$this->post['ContentID'],
			"DELETE FROM forum_content WHERE content_id = ".$this->post['ContentID'],
			"DELETE FROM content WHERE id = ".$this->post['ContentID']	,
			
			"DELETE FROM authored WHERE content_id = ".($this->post['ContentID']+1),
			"DELETE FROM content_category WHERE content_id = ".($this->post['ContentID']+1),
			"DELETE FROM content WHERE id = ".($this->post['ContentID']+1)	,
			
			"DELETE FROM authored WHERE content_id = ".($this->post['ContentID']+2),
			"DELETE FROM content_category WHERE content_id = ".($this->post['ContentID']+2),
			"DELETE FROM content WHERE id = ".($this->post['ContentID']+2),
		
			"DELETE FROM closed_threads WHERE content_id >= ".$this->post['ContentID']
		);
		
		foreach ($teardownQ as $q)
		{
			$stmt = $db->prepareStmt($q);
			$this->assertTrue($stmt->execute());
		}
	}
	
	public function testCloseThread()
	{
		global $db;
		
		// not closed && set not closed
		$this->assertTrue(!isClosed($db, $this->post['ContentID']));
		$this->assertTrue(setClosed($db, $this->post['ContentID'], false));
		
		
		// not closed && set closed 
		$this->assertTrue(!isClosed($db, $this->post['ContentID']));
		$this->assertTrue(setClosed($db, $this->post['ContentID'], true));
		
		//children should be closed
		$this->assertTrue(isClosed($db, $this->post['ContentID']+1));
		$this->assertTrue(isClosed($db, $this->post['ContentID']+2));
		
		// closed && set closed
		$this->assertTrue(isClosed($db, $this->post['ContentID']));
		$this->assertTrue(setClosed($db, $this->post['ContentID'], true));
		
		// closed && set not closed
		$this->assertTrue(isClosed($db, $this->post['ContentID']));
		$this->assertTrue(setClosed($db, $this->post['ContentID'], false));		
		
		//children should be not closed
		$this->assertTrue(!isClosed($db, $this->post['ContentID']+1));
		$this->assertTrue(!isClosed($db, $this->post['ContentID']+2));
		

		//test the publishForumContent method
		setForumContentPublished($db, $this->post['ContentID'], false);
		$this->assertTrue(!isPublished($db,$this->post['ContentID']));
		$this->assertTrue(!isPublished($db,$this->post['ContentID']+1));
		$this->assertTrue(!isPublished($db,$this->post['ContentID']+2));
		
		$this->assertTrue(setForumContentPublished($db,$this->post['ContentID'], true));
		$this->assertTrue(isPublished($db,$this->post['ContentID']));
		$this->assertTrue(isPublished($db,$this->post['ContentID']+1));
		$this->assertTrue(isPublished($db,$this->post['ContentID']+2));
		
		$this->assertTrue(setForumContentPublished($db, $this->post['ContentID'], false));
		$this->assertTrue(!isPublished($db,$this->post['ContentID']));
		$this->assertTrue(!isPublished($db,$this->post['ContentID']+1));
		$this->assertTrue(!isPublished($db,$this->post['ContentID']+2));
	}	
	

 
}
?>