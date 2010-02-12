<?php
/**
 * @author 		Mark McKelvy
 * Date:		Feb-11-2009
 * Description:	A script that imports quotations 
 * into the quotations table by processing an XML 
 * document from the specified URL.
 */
$script_name = basename ($_SERVER['PHP_SELF']);
include_once ("common.php");

//<!-- quotations.dtd -->
//<!ELEMENT quotations (onequote)+>
//
//<!ELEMENT onequote (quotation_id,insertion_date,author_name,category,quote)>
//
//<!ELEMENT quotation_id (#PCDATA)>
//<!ELEMENT insertion_date (#PCDATA)>
//<!ELEMENT author_name (#PCDATA)>
//<!ELEMENT category (#PCDATA)>
//<!ELEMENT quote (#PCDATA)>

$file = get("url");
if (empty($file))
{
	echo "Give the path to the xml file using 'url='";
	footer();
	return;
}

$dom = new DomDocument();
$dom->load("file:///home/mark/htdocs/assn2/test.xml");
$docType = $dom->documentElement->tagName;
if ($docType != "quotations")
{
	echo "Invalid document type: " . $docType;	
	footer();
	return;
}

foreach($dom->getElementsByTagName("onequote") as $onequote) 
{
	$id = "";
	$insertion_date = "";
	$author_name = "";
	$category = "";
	$quotation = "";
	foreach($onequote->childNodes as $node)
	{
		if ($node->nodeName == "author_name")
		{
			$author_name = $node->textContent;
		}
		else if ($node->nodeName == "category")
		{
			$category = $node->textContent;
		}
		else if ($node->nodeName == "quote")
		{
			$quotation = $node->textContent;
		}	
		else if ($node->nodeName == "insertion_date")
		{
			$insertion_date = $node->textContent;
		}	
		else if ($node->nodeName == "quotation_id")
		{
			$id = $node->textContent;
		}			
	}
	if (empty($author_name) || empty($category) || empty($quotation))
	{
		echo "Invalid 'onequote' node. ID: $id, Date: $insertion_date, Author: [$author_name], Category: [$category], Quote: [$quotation] <br/>";
		continue;
	}
	
	$sql = "SELECT count(*) as ct from quotations where author_name = '" . escape($author_name) . "' and quotation = '" . escape($quotation) . "'";
	$row = $dbinfo->query($sql)->fetch();
	if ($row['ct'] > 0)
	{
		echo "Quote already exists: Author: [$author_name], Quote: [$quotation] <br/>";
		continue;
	}
	
	$sql = "INSERT INTO quotations (author_name, category, quotation) VALUES ('".
		escape($author_name)."', '".
		escape($category)."', '".
		escape($quotation)."');";
		
	$count = $dbinfo->exec($sql);
	if ($count != 1)
	{
		echo "Could not add quotation: Author: [$author_name], Quote: [$quotation] <br/>";
		echo "$sql <br/>";
	}
	else
	{
		echo "Added quotation: Author: [$author_name], Quote: [$quotation] <br/>";
	}
}

$dbinfo->close();
echo "<a href=quotations.php>Back</a>";
footer();
?>