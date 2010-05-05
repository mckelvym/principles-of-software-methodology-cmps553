<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for flat categories.
 * @author mark
 * @date Mar 12, 2010
 *
 */
class SimpleCategoryDataQueryTest extends PHPUnit_Framework_TestCase
{
	protected $db;
	protected $cats;
	
	public function setUp()
	{
		global $db;
		$this->db = $db;	
		$this->cats = array(array("xxCategory", -1));	
	}
	
	public function tearDown()
	{
		$this->cats[0][1] = -1;
	}
	
	
	public function testAddCategory()
	{
		$this->assertTrue(addCategory($this->db, $this->cats[0][0]));
	}
	
	/*
	 * @depends testAddCategory
	 */
	public function testCategoryExists()
	{
		$this->assertTrue(categoryExists($this->db, $this->cats[0][0]));
	}
	
	/*
	 * @depends testCategoryExists
	 */
	public function testCategoryIdExists()
	{
		$this->cats[0][1] = getCategoryId($this->db, $this->cats[0][0]);
		$this->assertTrue(categoryIdExists($this->db, $this->cats[0][1]));
	}
	
	/*
	 * @depends testCategoryIdExists
	 */
	public function testGetCategoryName()
	{
		$this->cats[0][1] = getCategoryId($this->db, $this->cats[0][0]);
		$this->assertEquals($this->cats[0][0], getCategoryName($this->db, $this->cats[0][1]));
	}
	
	/**
	 * @depends testGetCategoryName
	 */
	public function testCategoryHasChildren()
	{
		$this->cats[0][1] = getCategoryId($this->db, $this->cats[0][0]);
		$this->assertFalse(categoryHasChildren($this->db, $this->cats[0][1]));
	}
	
	/*
	 * @depends testCategoryHasChildren
	 */
	public function testRemoveCategoryById()
	{
		$this->cats[0][1] = getCategoryId($this->db, $this->cats[0][0]);
		$this->assertTrue(removeCategoryById($this->db, $this->cats[0][1]));
	}
	
	/*
	 * @depends testRemoveCategoryById
	 */
	public function testRemoveCategoryByName()
	{
		$this->assertTrue(addCategory($this->db, $this->cats[0][0]));
		$this->assertTrue(removeCategoryByName($this->db, $this->cats[0][0]));
	}	
	
	public function testCategoryRename()
	{
		global $db;
		
		$this->assertTrue(categoryIDExists($db, 1));
		$name = getCategoryName($db, 1);
		
		$this->assertTrue(renameCategory($db, 1, $name."x"));
		$this->assertEquals($name."x", getCategoryName($db, 1));
		
		$this->assertTrue(renameCategory($db, 1, $name));		
	}
}

?>