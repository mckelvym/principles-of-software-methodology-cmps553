<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for nested categories.
 * @author mark
 * @date Mar 12, 2010
 *
 */
class NestedCategoryDataQueryTest extends PHPUnit_Framework_TestCase
{
	protected $db;
	protected $cats;
	
	public function setUp()
	{
		global $db;
		$this->db = $db;	
		$this->cats = array(array("xxCategory", -1), array("yyCategory", -1), array("zzCategory", -1));
	}
	
	public function tearDown()
	{
		
	}
	
	
	public function testAddCategories()
	{
		$this->assertTrue(addCategory($this->db, $this->cats[0][0]));
		$this->cats[0][1] = getCategoryId($this->db, $this->cats[0][0]);
		$this->assertTrue(categoryIdExists($this->db, $this->cats[0][1]));
		
		$this->assertTrue(addCategory($this->db, $this->cats[1][0], $this->cats[0][1]));
		$this->cats[1][1] = getCategoryId($this->db, $this->cats[1][0]);
		$this->assertTrue(categoryIdExists($this->db, $this->cats[1][1]));
		
		$this->assertTrue(addCategory($this->db, $this->cats[2][0], $this->cats[1][1]));
		$this->cats[2][1] = getCategoryId($this->db, $this->cats[2][0]);
		$this->assertTrue(categoryIdExists($this->db, $this->cats[2][1]));		
	}
	
	/**
	 * @depends testAddCategories
	 */
	public function testCategoriesExist()
	{
		$this->assertTrue(categoryExists($this->db, $this->cats[0][0]));
		$this->assertTrue(categoryExists($this->db, $this->cats[1][0]));
		$this->assertTrue(categoryExists($this->db, $this->cats[2][0]));
	}	
	
	/**
	 * @depends testCategoriesExist
	 */
	public function testGetCategoryNames()
	{
		$this->cats[0][1] = getCategoryId($this->db, $this->cats[0][0]);
		$this->cats[1][1] = getCategoryId($this->db, $this->cats[1][0]);
		$this->cats[2][1] = getCategoryId($this->db, $this->cats[2][0]);
		
		$this->assertEquals($this->cats[0][0], getCategoryName($this->db, $this->cats[0][1]));
		$this->assertEquals($this->cats[1][0], getCategoryName($this->db, $this->cats[1][1]));
		$this->assertEquals($this->cats[2][0], getCategoryName($this->db, $this->cats[2][1]));		
	}
	
	/**
	 * @depends testGetCategoryNames
	 */
	public function testCategoryHasChildren()
	{
		$this->cats[0][1] = getCategoryId($this->db, $this->cats[0][0]);
		$this->cats[1][1] = getCategoryId($this->db, $this->cats[1][0]);
		$this->cats[2][1] = getCategoryId($this->db, $this->cats[2][0]);
		
		$this->assertTrue(categoryHasChildren($this->db, $this->cats[0][1]));
		$this->assertTrue(categoryHasChildren($this->db, $this->cats[1][1]));
		$this->assertFalse(categoryHasChildren($this->db, $this->cats[2][1]));		
	}
	
	/*
	 * @depends testCategoryHasChildren
	 */
	public function testRemoveCategoryById()
	{
		$this->cats[0][1] = getCategoryId($this->db, $this->cats[0][0]);
		$this->cats[1][1] = getCategoryId($this->db, $this->cats[1][0]);
		$this->cats[2][1] = getCategoryId($this->db, $this->cats[2][0]);
		
		$this->assertFalse(removeCategoryById($this->db, $this->cats[0][1]));
		$this->assertFalse(removeCategoryById($this->db, $this->cats[1][1]));
		$this->assertTrue(removeCategoryById($this->db, $this->cats[2][1]));
		
		$this->assertTrue(addCategory($this->db, $this->cats[2][0], $this->cats[1][1]));
		$this->cats[2][1] = getCategoryId($this->db, $this->cats[2][0]);
		$this->assertTrue(categoryIdExists($this->db, $this->cats[2][1]));		
	}
	
	/*
	 * @depends testRemoveCategoryById
	 */
	public function testRemoveCategoryByName()
	{
		$this->assertFalse(removeCategoryByName($this->db, $this->cats[0][0]));
		$this->assertFalse(removeCategoryByName($this->db, $this->cats[1][0]));
		$this->assertTrue(removeCategoryByName($this->db, $this->cats[2][0]));
		$this->assertTrue(removeCategoryByName($this->db, $this->cats[1][0]));
		$this->assertTrue(removeCategoryByName($this->db, $this->cats[0][0]));		
	}	
}

?>