<?php
/**
 * @author 		Mark McKelvy
 * Date:		Feb-11-2009
 * Description:	Wrapper functions for html tables.
 */

// begin the html table
function table ($contents)
{
	return "<table border=1>\n" . $contents . "</table>\n";
}

// html table row
function tr ($contents)
{
	return "\t<tr>\n\t$contents\n\t</tr>\n";
}

// html table data
function td ($contents)
{
	return "\t\t<td>\n\t\t$contents\n\t\t</td>\n";
}
?>