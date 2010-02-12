<?php
/**
 * @author 		Mark McKelvy
 * Date:		Feb-11-2009
 * Description:	Method for displaying a button to the user to view the source code.
 */

function source_form ()
{
	global $script_name;
	echo "<form action=source.php method=post>\n";
	echo "<input type=hidden name=file value=\"$script_name\">\n";
	echo "<input type=submit value=\"View Source\">\n";
	echo "</form>\n";
}

?>