<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for getting content type of content.
 * @author mark
 * @date Mar 12, 2010
 *
 */
class ContentTypeDataQueryTest extends PHPUnit_Framework_TestCase
{
	public function setUp()
	{

	}
	
	public function tearDown()
	{
		global $db;
		
		$q = "DELETE FROM content WHERE id = 99999";
		$stmt = $db->prepareStmt($q);
		$stmt->execute();
		$this->assertEquals(1, $stmt->rowCount());		
	}
	
	public function testGetContentType()
	{
		global $db;
		
		$q = "INSERT INTO content (type, id) VALUES ('JUNK', 99999)";
		$stmt = $db->prepareStmt($q);
		$stmt->execute();
		$this->assertEquals(1, $stmt->rowCount());
		
		$type = getContentType($db, 99999);
		
		$this->assertEquals("JUNK", $type);
	}
}

?>