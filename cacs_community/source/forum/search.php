<?
/**
 * Page to search for forum content.
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @package forum
 */

//Standard page opening
$page_title = "Forum Search";
/**
 * Include common functionality
 */
include_once('include/forum-common.php');
$search_opts = array();
$search_opts[] = array(
	'GetVar' => 'titles',
	'Value' => 1,
	'Display' => "Titles",
	'Selected' => 1,
	'Param' => SEARCH_TITLES
);
$search_opts[] = array(
	'GetVar' => 'tags',
	'Value' => 1,
	'Display' => "Tags",
	'Selected' => 1,
	'Param' => SEARCH_TAGS
);
$search_opts[] = array(
	'GetVar' => 'body',
	'Value' => 1,
	'Display' => "Body",
	'Selected' => 1,
	'Param' => SEARCH_BODY
);

//Get full script path
$script_path = current_script(true);
$display_results = false;
$results = array();

//Get the search query if it exists
$search = get('search');
if (!empty($search))
{
	$display_results = true;
	$search_params = 0;
	foreach ($search_opts as $opt)
	{
		$getVal = get($opt['GetVar']);
		if ($getVal == 1)
		{
			$opt['Selected'] = 1;
			$search_params = ($search_params | $opt['Param']);
		}
		else
			$opt['Selected'] = 0;
	}
	$results = forumContentSearch($db, $search, $search_params);	
}

/**
 * Display HTML.
 */
include_once HTML_PATH.'search.php';
?>