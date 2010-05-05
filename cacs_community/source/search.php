<?
/**
 * Search across all modules.
 * @author Mark McKelvy
 * @date Apr 13, 2010
 * @package core
 */

//Standard page opening
$page_title = "Search";
$search_script_name = "search.php";
/**
 * Include common functionality
 */
include_once('include/common.php');

$module = get('m');
//Get full script path
$script_path = current_script(true);

if (empty($module))
{
	$search_scripts = getScripts($search_script_name);
	$search_opts = array();
	$search_results = array();
	
	foreach ($_MODULES as $module)
	{
		if (moduleExists($module))
		{
			include_once(ROOT_PATH . "$module/include/$module-data-query.php");
			
			$searchOptsFunction = $module."GetSearchOptions";
			
			$search_opts[$module] = $searchOptsFunction();
		}
	}
	
	//Get the search query if it exists
	$search = get('search');
	if (!empty($search))
	{
		$search_params = array();

		foreach ($search_opts as $module => $opts)
		{
			$search_params[$module] = 0;
			foreach ($opts as $opt_index => $opt)
			{
				$getVal = get($opt['GetVar']);
				if ($getVal == 1)
				{
					$search_opts[$module][$opt_index]['Selected'] = 1;
					$search_params[$module] = ($search_params[$module] | $opt['Param']);
				}
				else
					$search_opts[$module][$opt_index]['Selected'] = 0;
			}
			
			include_once(ROOT_PATH . "$module/include/$module-data-query.php");
			
			$searchFunction = $module."Search";
			
			$data = $searchFunction($db, $search, $search_params[$module]);
			
			if (count($data) > 0)
				$search_results[ucfirst($module) . " Results"] = $data;
			else
				$search_results[ucfirst($module) . " Results"] = array(array("None."));
		}
	}

	include_once HTML_PATH.'searchform.php';
}
else
{
	redirect($module . "/" . $search_script_name);	
}


?>