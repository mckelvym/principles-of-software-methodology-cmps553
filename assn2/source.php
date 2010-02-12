<?php
/**
 * @author 		Mark McKelvy
 * Date:		Feb-11-2009
 * Description:	Display the source code of the requested file to the user.
 */
include_once ("common.php");

$file = $_POST['file'];

if (strlen ($file) == 0)
{
	echo "Error: filename not specified.";
}
else
{
	show_source ($_POST['file']);
}
footer();

?>