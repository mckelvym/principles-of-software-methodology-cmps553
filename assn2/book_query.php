<?php
/**
 * @author 		Mark McKelvy
 * Date:		Feb-11-2009
 * Description:	Queries book prices and availability.
 */
$script_name = basename ($_SERVER['PHP_SELF']);
include_once ("common.php");
?>

<html>
<head><title>Book search</title></head>
<body>
<form method=get action="<?php echo $script_name; ?>">
    ISBN:
	<input type=text size=30 name=q>
	<input type=submit value="Search">
</form>

<?php 
$isbn = get("q");

function listing($price, $stock)
{
	return td($price) . td($stock);
}

function table_listing($isbn)
{
	return "For ISBN: $isbn<br/>" . table(
		tr(td("Vendor") . td("Price") . td("In Stock")) .
		tr(td("Barnes & Noble") . process_bn($isbn)) . 
		tr(td("Powell's") . process_powell($isbn)) 
		) . "<br/>";
}

function process_bn($isbn)
{
	$url = "http://search.barnesandnoble.com/booksearch/isbninquiry.asp?EAN=$isbn";
	$data = file_get_contents($url);
	preg_match('/listPriceValue.+\n.+\$(\d+\.\d+)/', $data, $match);
	if (count($match) >= 2)
	{
		return listing("$" . $match[1], "Yes");
	}
	else
	{
		preg_match('/(out of stock)/', $data, $match);
		if (count($match) >= 2)
		{
			return listing("-", "No");
		}
		else
		{
			return listing("Error", "-");
		}
	}
}

function process_powell($isbn)
{
	$url = "http://www.powells.com/biblio?isbn=$isbn";
	$data = file_get_contents($url);
	
	preg_match('/ (\d+) left in stock at \$(\d+\.\d+)/', $data, $match);
	if (count($match) >= 2)
	{
		return listing("$" . $match[2], "Yes (" . $match[1] . ")");
	}
	preg_match('/"price">\$(\d+\.\d+)/', $data, $match);
	if (count($match) >= 2)
	{
		return listing("$" . $match[1], "Yes");
	}
	else
	{
		preg_match('/(out of stock)/', $data, $match);
		if (count($match) >= 2)
		{
			return listing("-", "No");
		}
		else
		{
			return listing("Error", "-");
		}
	}
}

if (!empty($isbn))
{
	echo table_listing($isbn);
	echo "Other listings:<br/><hr/><br/>";
	echo table_listing("0590353403");
	echo table_listing("0140260404");
	echo table_listing("0679762906");
	echo table_listing("1588750019");
}

footer();
?>

</body>
</html>
