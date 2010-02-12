<?php
/**
 * @author 		Mark McKelvy
 * Date:		Feb-11-2009
 * Description:	A script that queries the quotations table, 
 * produces an XML document in the form below, and returns 
 * it to the client with a MIME type of "application/xml"
 */
$script_name = basename ($_SERVER['PHP_SELF']);
include_once ("common.php");
header('Content-Type: application/xml');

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

// http://www.tonymarston.co.uk/php-mysql/dom.html

// create a new XML document
$doc = new DomDocument('1.0');

// create root node
$root = $doc->appendChild($doc->createElement('quotations'));

$sql = "SELECT * from quotations order by insertion_date desc";
foreach ($dbinfo->query($sql) as $row)
{
	$quote = $root->appendChild($doc->createElement('onequote'));	
	
	$child = $quote->appendChild($doc->createElement('quotation_id'));	
	$value = $child->appendChild($doc->createTextNode($row['id']));
	
	$child = $quote->appendChild($doc->createElement('author_name'));	
	$value = $child->appendChild($doc->createTextNode($row['author_name']));
	
	$child = $quote->appendChild($doc->createElement('category'));	
	$value = $child->appendChild($doc->createTextNode($row['category']));
	
	$child = $quote->appendChild($doc->createElement('quote'));	
	$value = $child->appendChild($doc->createTextNode($row['quotation']));
}

// get completed xml document
$xml_string = $doc->saveXML();
    
echo $xml_string;
$dbinfo->close();

?>
