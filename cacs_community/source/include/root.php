<?php
/**
 * The path to "root".
 * @author Charles LeDoux
 * @date March 8, 2010
 * @package core
 */

/**
 * Define the url "root"
 */
if (!defined("ROOT_URL"))
{
	$doc_root = dirname($_SERVER["PHP_SELF"]);
	define("ROOT_URL", substr($doc_root, 0, strpos($doc_root, "cacs_community")) . "cacs_community/source/");
}

/**
 * Define the system "root"
 */
if (!defined("ROOT_PATH"))
{
	$doc_root = substr(getcwd(), 0, strpos(getcwd(), "cacs_community")) . "cacs_community/source/";
	define("ROOT_PATH", $doc_root);
}

?>
