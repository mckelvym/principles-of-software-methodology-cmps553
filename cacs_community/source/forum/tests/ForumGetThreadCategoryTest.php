<?php
/**
 * @todo Documentation
 * @package development
 */

/**
 * Include common functions
 */
include_once INCLUDE_PATH.'forum-common.php';
//include_once "../include/forum-common.php";

/**
 * Include PHPUnit Framework
 */
require_once 'PHPUnit/Framework.php';

/**
 * @package development
 */
class ForumGetThreadCategoryTest extends PHPUnit_Framework_TestCase {
    private $verbose = false;

    public static function setUpBeforeClass() {
        clearDatabase();
        setTestDatabase("ForumGetThreadCategoryTest.sql");
    }

    public function testInTopLevel() {
        global $db;
        $expected = array(0 => array("id" => 1, "name" => "Category1"));
        $result = getThreadCategory($db,1);
        if($this->verbose) {
            print "Expected: \n";
            print_r($expected);
            print "Result: \n";
            print_r($result);
        }
        // Make sure proper number returned
        $this->assertEquals(count($expected), count($result));
        // Make sure correct results returned in correct order
        for($i=0; $i<count($result); $i++) {
            $this->assertEquals($expected[$i], $result[$i]);
        }


    }

    public function testInTopAndOneSub() {
        global $db;
        $expected=array(0 => array("id" => 1, "name" => "Category1"),
            1 => array("id" => 2, "name" => "Category1-1"));
        $result = getThreadCategory($db,2);
        if($this->verbose) {
            print "Expected: \n";
            print_r($expected);
            print "Result: \n";
            print_r($result);
        }
        // Make sure proper number returned
        $this->assertEquals(count($expected), count($result));
        // Make sure correct results returned in correct order
        for($i=0; $i<count($result); $i++) {
            $this->assertEquals($expected[$i], $result[$i]);
        }
    }

    public function testInTopAndTwoSub() {
        global $db;
        $expected=array(0 => array("id" => 1, "name" => "Category1"),
            1 => array("id" => 2, "name" => "Category1-1"),
            2 => array("id" => 3, "name" => "Category1-2"));
        $result = getThreadCategory($db,3);
        if($this->verbose) {
            print "Expected: \n";
            print_r($expected);
            print "Result: \n";
            print_r($result);
        }
        // Make sure proper number returned
        $this->assertEquals(count($expected), count($result));
        // Make sure correct results returned in correct order
        for($i=0; $i<count($result); $i++) {
            $this->assertEquals($expected[$i], $result[$i]);
        }
    }

    public function testInNoTopAndTwoSub() {
        global $db;
        $expected=array(0 => array("id" => 2, "name" => "Category1-1"),
            1 => array("id" => 3, "name" => "Category1-2"));
        $result = getThreadCategory($db,4);
        if($this->verbose) {
            print "Expected: \n";
            print_r($expected);
            print "Result: \n";
            print_r($result);
        }
        // Make sure proper number returned
        $this->assertEquals(count($expected), count($result));
        // Make sure correct results returned in correct order
        for($i=0; $i<count($result); $i++) {
            $this->assertEquals($expected[$i], $result[$i]);
        }
    }

    public function testCorrectOrder() {
        global $db;
        $expected=array(0 => array("id" => 4, "name" => "Category2"),
            1 => array("id" => 6, "name" => "Category2-1"),
            2 => array("id" => 5, "name" => "Category2-2"));
        $result = getThreadCategory($db,5);
        if($this->verbose) {
            print "Expected: \n";
            print_r($expected);
            print "Result: \n";
            print_r($result);
        }
        // Make sure proper number returned
        $this->assertEquals(count($expected), count($result));
        // Make sure correct results returned in correct order
        for($i=0; $i<count($result); $i++) {
            $this->assertEquals($expected[$i], $result[$i]);
        }
    }
}
?>
