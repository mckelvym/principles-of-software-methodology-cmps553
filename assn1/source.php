<?php
/**
 * 
 * @author Mark McKelvy
 */

$file = $_POST['file'];

if (strlen ($file) == 0)
{
	echo "Error: filename not specified.";
}
else
{
	show_source ($_POST['file']);
}

?>