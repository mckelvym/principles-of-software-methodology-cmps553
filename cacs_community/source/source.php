<?php
/**
 * Display the source code of the requested file to the user.
 *
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @package core
 * @require $db dbinfo object, initialized.
 * @get file This is the filename of the requested file to show source code for.
 */

/**
 * Include common functionality
 */
include_once ("include/common.php");
$db->close();

$file = $_GET['file'];

if (strlen ($file) == 0)
{
	echo "Error: filename not specified.";
}
else
{
	show_source ($file);
}
echo footer();

?>