<?php
include_once INCLUDE_PATH.'common.php';

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * Test suite for bookmarks.
 * @author Mark McKelvy
 * @date Mar 30, 2010
 */
class CoursesTest extends PHPUnit_Framework_TestCase
{
	protected $courses;
	
	public function setUp()
	{
		$this->courses = array(
			array(
				'id' => 'cmps553',
				'name' => 'software methodology'
			),
			array(
				'id' => 'cmps500',
				'name' => 'algorithms'
			),
			array(
				'id' => 'cmps595',
				'name' => 'seminar'
			)
		);	
	}
	
	public function testCourseAdd()
	{
		global $db;
		foreach ($this->courses as $crs)
		{
			$this->assertTrue(addCourse($db, $crs['id'], $crs['name']));
			$this->assertTrue(courseExists($db, $crs['id']));
		}
	}
	
	/**
	 * @depends testCourseAdd
	 */
	public function testCourseRenameAndGetName()
	{
		global $db;
		foreach ($this->courses as $crs)
		{
			$this->assertTrue(renameCourse($db, $crs['id'], $crs['name']."x"));
			$this->assertEquals($crs['name']."x", getCourseName($db, $crs['id']));
			$this->assertTrue(renameCourse($db, $crs['id'], $crs['name']));
		}
	}
	
	/**
	 * @depends testCourseRenameAndGetName
	 */
	public function testGetCourses()
	{
		global $db;
		$courses = getCourses($db);
		foreach ($courses as $crs)
		{
			$found = false;
			foreach ($this->courses as $a_crs)
				if ($a_crs['id'] == $crs['CourseID'])
				{
					$found = true;
					break;
				}
			$this->assertTrue($found);
		}
	}
	
	/**
	 * @depends testGetCourses
	 */
	public function testCourseRemove()
	{
		global $db;
		foreach ($this->courses as $crs)
		{
			$this->assertTrue(removeCourse($db, $crs['id']));
			$this->assertFalse(courseExists($db, $crs['id']));			
		}
	}
}

?>