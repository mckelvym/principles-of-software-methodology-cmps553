<?php
/**
 * Main forum listings page - logic layer.
 * @author Kevin Suir
 * @date Mar 14, 2010
 * @package forum
 * @require int $cat_id The id of the category being viewed.
 * @require array $breadcrumbs Session array of menu items.
 * @require dbinfo $db The dbinfo object.
 * @require int $sort_type The int representing the current sort option.
 * @get cat The category id.
 * @post sort The int representing the new sort option selected.
 */

//Standard page opening
$site_title="Forum";
/**
 * Include common functionality
 */
include_once 'include/forum-common.php';

//search
if(isset($_POST["search"]))
{
	$searchText = request("searchText");
	redirect(FORUM_SEARCH_LINK."?search=$searchText&titles=1&tags=1&body=1");
}

//get category id of current listings
$cat_id = get("cat");
if(empty($cat_id)) {
	$cat_id = 0;
}

//set breadcrumbs trail
$breadcrumbs = sessionGet("breadcrumbs");
if(!empty($breadcrumbs)) {
	if(!isset($breadcrumbs[$cat_id])) {
		$breadcrumbs[$cat_id] = array($cat_id,getCategoryName($db,$cat_id));
	}
	foreach($breadcrumbs as $crumb) {
		if($crumb[0] > $cat_id)
			unset($breadcrumbs[$crumb[0]]);
	}
}
else {
	$breadcrumbs[0] = array(0,"All Categories");
}
sessionSet("breadcrumbs",$breadcrumbs);

// set sorting options
$sort_options[] = array(ListingType::NORMAL,"Alphabetical");
$sort_options[] = array(ListingType::VIEWS,"Page Views");
//$sort_options[] = array(ListingType::LIKED,"Most Liked");
$sort_options[] = array(ListingType::RATING,"Highest Rating");
$sort_options[] = array(ListingType::RECENT_POST,"Recently Posted");
$sort_options[] = array(ListingType::RECENT_COMMENT,"Recently Commented On");


if(isset($_POST["sort"])) {
	$sort_type = post("sort");
	sessionSet("sort_type",$sort_type);
} else {
	$sort_type = sessionGet("sort_type");
	if(empty($sort_type)) {
		$sort_type = ListingType::NORMAL;
	}
}

switch($sort_type) {
	case ListingType::NORMAL: 
		$sorted_by = " (Alphabetical)";
		break;
	case ListingType::VIEWS: 
		$sorted_by = " (Page Views)";
		break;
	case ListingType::LIKED: 
		$sorted_by = " (Most Liked)";
		break;
	case ListingType::HELPFULNESS: 
		$sorted_by = " (Highest Rating)";
		break;
	case ListingType::RECENT_POST: 
		$sorted_by = " (Recently Posted)";
		break;
	case ListingType::RECENT_COMMENT: 
		$sorted_by = " (Recently Commented On)";
		break;
}

//set ordering
$sort_order = SortOrder::DESC;
if($sort_type == ListingType::NORMAL) {
	$sort_order = SortOrder::ASC;
}

//set paging info
$start = get("start");
if(strlen($start) > 0 && !is_numeric($start)) {
	$start = 0;
}
$base = ($start - 0);
$limit = 10;
$curr = $base + $limit;
$back = $base - $limit;
$next = $base + $limit;

$categories = forumGetCategories($db,$cat_id);
$threadCount = forumGetThreadCount($db,$cat_id);
$threads = forumGetThreads($db,$cat_id,$sort_type,$sort_order,$limit,$base);
if (!isMod())
{
	foreach ($threads as $i =>$thread)
	{
		if (!$thread['IsPublished'])	
			unset($threads[$i]);
	}
}
/**
 * Include presentation layer
 */
include_once HTML_PATH.'forum.php';
?>