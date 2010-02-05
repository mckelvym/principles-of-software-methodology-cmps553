<?php
/**
 * 
 * @author Mark McKelvy
 */

$script_name = basename ($_SERVER['PHP_SELF']);
require_once 'showsource_inc.php';

$val1 = $_POST['val1'];
$val2 = $_POST['val2'];
?>
<html>
<head>
<title>Add</title>
</head>

<body>

<?php
if ((strlen ($val1) > 0) && (strlen ($val2) > 0))
{
	list ($usec, $sec) = explode (" ", microtime ());
	echo "The result of $val1 + $val2 is: ".($val1+$val2+sprintf ("%.1f", $usec))."<br/><br/>";
}

?>
Fill in both fields and click "Add":<br/>
<form action=<? echo $script_name; ?> method=post>
<input name=val1 type=text value='' size=15>
	+
<input name=val2 type=text value='' size=15>
<input type=submit value=Add>
</form>

<?php
	source_form ();
?>
</body>
</html>
