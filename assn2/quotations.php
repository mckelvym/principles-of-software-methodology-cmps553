<?php
/**
 * @author 		Mark McKelvy
 * Date:		Feb-11-2009
 * Description:	Displays quotations from a database, 
 * allows user to add new quotations, sort the quotations, 
 * search for quotations, hide quotations.
 */
$script_name = basename ($_SERVER['PHP_SELF']);
include_once ("common.php");

/**
 * Handle excluded quotes here.
 */
$clear = get("clear");
$hide = get("hide");
$not_in = "";

if (!empty($clear))
{
	setcookie("exclude", "", time()-3600);
}
else if (!empty($hide))
{
	$expire=time()+60*60*24*30;
	if (empty($_COOKIE["exclude"]))
	{
		setcookie("exclude", "$hide", $expire);
		$not_in = "where id not in ($hide)";
	}
	else
	{
		setcookie("exclude", $_COOKIE["exclude"].", $hide", $expire);
		$not_in = "where id not in (".$_COOKIE["exclude"].", $hide".")";
	}
}
?>

<html>
<head>
	<title>Quotations</title>
</head>
<body bgcolor=white text=black>

<?php
/**
 * Add a new quotation to the database
 */ 
if (post("add") == "1")
{
	$errors = "";
	
	$author = post("author_name");
	if (empty($author))
	{
		$errors = li("Posting stuff on the Internet without attribution is rude. Please enter an author name.");
	}
	
	if (!empty($errors))
	{
		echo ul($errors);
	}
	else
	{
		$cat = post("newcategory");
		if (empty($cat))
			$cat = post("category");
			
		$sql = "INSERT INTO quotations (author_name, category, quotation) VALUES ('".
		escape(post("author_name"))."', '".
		escape($cat)."', '".
		escape(post("quote"))."');";
		
		$count = $dbinfo->exec($sql);
		if ($count != 1)
		{
			echo "Could not add quotation: $sql";
		}
	}
}	
?>

<h2>Quotations</h2>
<a href="<?php echo $script_name."?order=date"; ?>">Order by add date</a> |
<a href="<?php echo $script_name."?order=category"; ?>">Order by category</a>
<?php
/**
 * Display link if the user has excluded some quotes.
 */
if (empty($clear) && (!empty($hide) || !empty($_COOKIE["exclude"])))
{
	echo " | <a href=\"${script_name}?clear=1\">Clear hidden list</a>";
} 
?>

<br/>

<form method=post action="search.php">
	<input type=text size=30 name=search>
	<input type=submit value="Search">
</form>

<form method=get action="quotations-import.php">
	<input type=text size=50 maxlength=200 name=url>
	<input type=submit value="Import XML">
</form>

<hr>
<ul>
<?php 
/**
 * Display quotations from the database to the user.
 */
$order_by = "category";
if (get("order") == "date")
{
	$order_by = "insertion_date";
}


$sql = "SELECT * from quotations $not_in order by $order_by desc";
$found = 0;
foreach ($dbinfo->query($sql) as $row)
{
	$found = 1;
	echo li("\"".$row['quotation']."\" - ".$row['author_name']." (".$row['category'].")"." <a href=\"$script_name?hide=".$row['id']."\">Hide</a>");
}
if (!$found)
{
	echo "No quotations in the database right now.";
}

?>

</ul>


<hr>
<h3>Add a Quotation</h3>

<form method=post action="<?php echo $script_name; ?>">
<input type=hidden name=add value=1>
<table>
<tr>
 <th>Author
 <td><input type=text size=30 name=author_name>
</tr>
<tr>
 <th>Category
 <td>
<?php
/**
 * Populate the select box with the categories in the database.
 */
$sql = "select distinct category from quotations order by category";
$options = "";
foreach ($dbinfo->query($sql) as $row)
{
	$options = $options.option($row['category'], $row['category'], "");
}
echo select("category", $options);
?>
</tr>
<tr>
 <th>New Category
 <td><input type=text size=20 name=newcategory>
</tr>
<tr>
 <th>Quotation
 <td><textarea name=quote cols=50 rows=8></textarea>
</tr>
</table>
<input type=submit value="Add">
</form>

<?php 
$dbinfo->close();
footer();
?>

</body>
</html>
