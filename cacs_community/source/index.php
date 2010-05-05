<?php
/**
 * Main page
 * Date: Apr 5, 2010
 * @author Mark McKelvy
 * @package core
 */

//Standard page opening
$page_title = "Home";
include_once("include/common.php");

$data = array();


foreach ($_MODULES as $module)
{
	if (moduleExists($module))
	{
		include_once(ROOT_PATH . "$module/include/$module-data-query.php");
		
		$recentFunction = $module."GetRecent";
		$recent = $recentFunction($db);
		
		foreach ($recent as $recent_item)
			$data[] = $recent_item;
			
		if (isMod())
		{
			$recentFunction = $module."ModGetRecent";
			$recent = $recentFunction($db);
			
			foreach ($recent as $recent_item)
				$data[] = $recent_item;
		}
	}
}

//Display HTML
include_once('include/html/index.php');
?>