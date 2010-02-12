<?php
/**
 * @author 		Mark McKelvy
 * Date:		Feb-11-2009
 * Description:	Common include file with various helper methods.
 */

include_once ("dbinfo.php");
include_once ("source_form.php");
include_once ("list_common.php");
include_once ("table_common.php");

// Database object
$dbinfo = new dbinfo ();
$dbinfo->init ();
if (!$dbinfo->connect ())
		die ("Couldn't connect to database.");
		
// Get from the GET variable
function get ($key)
{
	if (isset ($_GET[$key]))
		$val = $_GET[$key];
	else
		$val = "";
	return $val;
}

// Get from the POST variable
function post ($key)
{
	if (isset ($_POST[$key]))
		$val = $_POST[$key];
	else
		$val = "";
	return $val;
}

// For setting custom session variables.
function session_set ($key, $val)
{
	$key = "session_$key";
	$_SESSION[$key] = $val;
}

// For getting custom session variables.
function session_get ($key)
{
	$key = "session_$key";
	return $_SESSION[$key];
}

// Javascript redirect
function redirect ($url)
{
//	header ("Location: $url");
	echo <<<HEREDOC
<script type="text/javascript">
<!--
window.location = "$url"
//-->
</script>
HEREDOC;
}

// Form select which takes html string of options
function select ($name, $options)
{
	return "<select name=\"$name\">\n$options \n</select>";
}

// Html option used for a select dropdown
function option ($value, $display, $is_selected = "")
{
	if (!empty ($is_selected) && $value == $is_selected)
		return "<option selected=\"yes\" value=\"$value\">$display</option>\n";
	else
		return "<option value=\"$value\">$display</option>\n";
}

// Escape a string for entry into the database
function escape ($string)
{
	global $dbinfo;
	return $dbinfo->escape($string);
}

// an echo with a <br/> at the end
function cout ($str)
{
	echo "$str"."<br/>\n";
}

// echo footer to user.
function footer()
{
	echo "<hr/>\n";
	source_form();
	echo "<address>\n\t<a href=\"mailto:mark@example.com\">mark@example.com</a>\n</address>";	
}
?>