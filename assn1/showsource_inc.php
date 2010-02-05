<?php
/**
 * 
 * @author Mark McKelvy
 */

function source_form ()
{
	global $script_name;
	echo "<form action=source.php method=post>";
	echo "<input type=hidden name=file value=\"$script_name\">";
	echo "<input type=submit value=\"View Source\">";
	echo "</form>";
}

?>