<?php
/**
 * @author 		Mark McKelvy
 * Date:		Feb-11-2009
 * Description:	Search quotations database for authors and quotations matching POST["search"]
 */
$script_name = basename ($_SERVER['PHP_SELF']);
include_once ("common.php");

$unescaped_search = post("search");
$search = escape($unescaped_search);

$sql = "SELECT * from quotations where author_name like '%$search%' or quotation like '%$search%'";
$found = 0;
foreach ($dbinfo->query($sql) as $row)
{
	if (!$found)
	{
		echo "Quotations matching '$unescaped_search':";
	}
	$found = 1;
	echo stripslashes(li("\"".$row['quotation']."\" - ".$row['author_name']." (".$row['category'].")"));
}
if (!$found)
{
	echo "No quotations matched the query: '$unescaped_search'.";
}

$dbinfo->close();
echo "<a href=quotations.php>Back</a>";
footer();

?>