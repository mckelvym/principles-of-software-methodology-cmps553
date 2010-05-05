<?php
/**
 * Common database query functions for the forum module.
 *
 * @author Mark McKelvy
 * @date Mar 10, 2010
 * @package forum
 */

/**
 * "Enum" type for listing type (usually for categories).
 * @author mark
 * @date Mar 11, 2010
 */
class ListingType {
/**
 * Alphabetical listing, or whatever is "default".
 * @var unknown_type
 */
    const NORMAL = 0;
    /**
     * By liked rating.
     * @var unknown_type
     */
    const LIKED = 1;
    /**
     * By number of views.
     * @var unknown_type
     */
    const VIEWS = 2;
    /**
     * By content rating.  Alias for HELPFULNESS
     * @var int
     */
    const RATING = 3;
    /**
     * By helpfulness rating.
     * @var unknown_type
     */
    const HELPFULNESS = 3;
    /**
     * By date of root post.
     * @var unknown_type
     */
    const RECENT_POST = 4;
    /**
     * By date of comment to a post, not including post.
     * @var unknown_type
     */
    const RECENT_COMMENT = 5;
    /**
     * Reverse order of normal (as in ASC vs. DESC)
     */
    const REVERSE_NORMAL = 6;
}

/**
 * Search parameters that should be bitwise ORed
 */
//TODO phpDoc comment these defines
define('SEARCH_TITLES' , 1);
define('SEARCH_TAGS' , SEARCH_TITLES <<2);
define('SEARCH_BODY' , SEARCH_TITLES <<3);
define('SEARCH_ALL' , SEARCH_TITLES | SEARCH_TAGS | SEARCH_BODY);

/**
 * Search for content in the database, used for search box.
 * @author Mark McKelvy
 * @date Apr 13, 2010
 * @param dbinfo $db Database abstraction object
 * @param string $search The string to search for.
 * @param bits $search_parameters Bitwise OR of search preferences. Defined at top of this file.
 * @return array An array that is integer indexed and for each value is an array containing at least
 * 	the following keys:
 * 	'Title'
 * 	'Author'
 * 	'Created on'
 */
function forumSearch($db, $search, $search_parameters = SEARCH_ALL)
{
	if ($search_parameters == 0)
		return array();
	
	$data = forumContentSearch($db, $search, $search_parameters);
	foreach ($data as $rowid => $row)
	{
		foreach ($row as $colid => $col)
		{
			if (is_numeric($colid))
				unset($data[$rowid][$colid]);
		}
		if (!isMod() && !$row['IsPublished'])
			unset($data[$rowid]);
		$root_id = $row['RootID'];
		$user_id = $row['AuthorID'];
		$title = $data[$rowid]['Title'];
		$author = $data[$rowid]['AuthorFirst'] . " " . $data[$rowid]['AuthorLast'];
		
		$data[$rowid]['Title'] = href("forum/thread-view.php?thread-id=" . $root_id, $title);
		$data[$rowid]['Author'] = href(PROFILE_LINK . "?id=" . $user_id, $author);
		$data[$rowid]['Created on'] = $data[$rowid]['CreateDate'];
		
		unset($data[$rowid]['ContentID']);
		unset($data[$rowid]['RootID']);
		unset($data[$rowid]['RootTitle']);
		unset($data[$rowid]['IsPublished']);
		unset($data[$rowid]['AuthorID']);
		unset($data[$rowid]['AuthorFirst']);
		unset($data[$rowid]['AuthorLast']);
		unset($data[$rowid]['CreateDate']);
	}
	
//	return forumContentSearch($db, $string, $options);
	return $data;
}

/**
 * Get the list of search options to display to the user.
 * @author Mark McKelvy
 * @date Apr 13, 2010
 * @return array An array of search options, integer indexed, where each value is a search option
 * 	and an array containing at least the following keys:
 * 	'GetVar'	-- get variable to use
 * 	'Value'		-- the value to submit
 * 	'Display'	-- the text to display to the user
 * 	'Selected'	-- is this option selected?
 * 	'Param'		-- bitwise search parameter corresponding to this option (will be bitwise ORed)
 */
function forumGetSearchOptions()
{
	$search_opts = array();
	$search_opts[] = array(
		'GetVar' => 'forumTs',
		'Value' => 1,
		'Display' => "Titles",
		'Selected' => 1,
		'Param' => SEARCH_TITLES
	);
	$search_opts[] = array(
		'GetVar' => 'forumTg',
		'Value' => 1,
		'Display' => "Tags",
		'Selected' => 1,
		'Param' => SEARCH_TAGS
	);
	$search_opts[] = array(
		'GetVar' => 'forumB',
		'Value' => 1,
		'Display' => "Body",
		'Selected' => 1,
		'Param' => SEARCH_BODY
	);
	
	return $search_opts;
}

/**
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @param dbinfo $db Database abstraction format.
 * @return array Data to be displayed on user's home page in the form of:
 * [0]:
 * 		array("Some title",
 *	 		array('Title 1', 'Title 2', ...),
 * 			array('r1d1', 'r1d2', ...),
 *			...
 *		)
 *	...
 */
function forumGetRecent($db)
{
	$limit = 5;
	$data = array();
	
	$id = getUserID($db);
	if ($id != null)
	{		
		// bookmarks
		$bookmarks = getUsersBookmarkedContent($db, $id);
		$bkmk_data = array("Forum Bookmarks");
		foreach ($bookmarks as $bkmk)
		{
			if ($bkmk['Type'] != 'Comment' && $bkmk['Type'] != 'Question')
				continue;
			$bkmk_data[] = array(
				href(ROOT_URL . "forum/thread-view.php?thread-id=" . $bkmk['ContentID'], $bkmk['Title'])
			);
		}
		if (count($bkmk_data) - 1 > 0)
			$data[] = $bkmk_data;
		
		// subscriptions
		$subscriptions = getUsersForumSubscriptions($db, $id);
		$sub_data = array("Forum Subscriptions");
		foreach ($subscriptions as $sub)
		{
			$sub_data[] = array(
				href(ROOT_URL . "forum/thread-view.php?thread-id=" . $sub['ContentID'], $sub['Title'])
			);
		}
		if (count($sub_data) - 1 > 0)
			$data[] = $sub_data;
			
		// read history
		$reads = getReadHistoryForUser($db, $id);
		$read_data = array("Recently read in the forum");
		foreach ($reads as $read)
		{
			if (count($read_data) > $limit + 2)
				break;
			if ($read['Type'] != 'Comment' && $read['Type'] != 'Question')
				continue;
			$read_data[] = array(
				href(ROOT_URL . "forum/thread-view.php?thread-id=" . $read['ContentID'], $read['Title'])
			);
		}
		if (count($read_data) - 1 > 0)
			$data[] = $read_data;
		
	}	
	
	// Categories with most recent posts
	$recent_posts = forumGetCategories($db, 0, ListingType::RECENT_POST, SortOrder::DESC);
	$recent_posts_data = array("Categories with recent posts");
	for ($i = 0; $i < $limit && $i < count($recent_posts); $i++)
	{
		$recent_posts_data[] = array(
			href(FORUM_LINK . "?cat=" . $recent_posts[$i]['CategoryID'], $recent_posts[$i]['Name']));
	}
	$data[] = $recent_posts_data;
	
	// Threads that were recently posted
	$recent_posts = forumGetThreads($db, 0, ListingType::RECENT_POST, SortOrder::DESC);
	$recent_posts_data = array("Threads posted recently");
	$recent_posts_data[] = array("Title", "Categories", "Author");
	for ($i = 0; $i < $limit && $i < count($recent_posts); $i++)
	{
		if ($recent_posts[$i]['IsPublished'])
		{
			$category_list = getCategoriesOfContent($db, $recent_posts[$i]['ContentID']);
		 	$categories = "";
		 	foreach ($category_list as $cat)
		 	{
		 		if (!empty($categories))
		 			$categories = $categories . ", ";
		 		$categories = $categories . href(FORUM_LINK . "?cat=" . $cat['CategoryID'], 
		 			$cat['CategoryName']);
		 	}
			$recent_posts_data[] = array(
				href(ROOT_URL . "forum/thread-view.php?thread-id=" . $recent_posts[$i]['ContentID'], 
					$recent_posts[$i]['Title']),
				$categories,
				href(PROFILE_LINK . "?id=" . $recent_posts[$i]['AuthorID'], 
					$recent_posts[$i]['AuthorName'])
			);
		}
	}
	$data[] = $recent_posts_data;
	
	return $data;
}

/**
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @param dbinfo $db Database abstraction format.
 * @return array Data to be displayed on user's home page (who are moderators) in the form of:
 * [0]:
 * 		array("Some title",
 *	 		array('Title 1', 'Title 2', ...),
 * 			array('r1d1', 'r1d2', ...),
 *			...
 *		)
 *	...
 */
function forumModGetRecent($db)
{
	$data = array();
	return $data;
}

/**
 * Get the list of content ids that a user is subscribed to in the forum.
 * @author Mark McKelvy
 * @date Apr 5, 2010
 * @param dbinfo $db database abstraction object
 * @param int $user_id The id of the user to retrieve subscriptions for.
 * @return array An array that is integer indexed containing for each value an array with at least
 * 	the following keys:
 * 	'ContentID'		-- id of the content subscribed to
 * 	'Title'			-- title of the content subscribed to
 */
function getUsersForumSubscriptions($db, $user_id) 
{
    if (!uidExists($db, $user_id))
        return array();
    $q = "SELECT 
    content_id as ContentID,
    title as Title
	FROM user_subscribes_content, content
	WHERE
	user_id = ? AND
	content_id = content.id AND
	(content.type = 'Question' OR content.type = 'Comment')
	ORDER BY content_id";
    $stmt = $db->prepareStmt($q);
    if (!$stmt->execute(array($user_id)))
        return array();
    return $stmt->fetchAll();
}

/**
 * Mark the specified content as being deleted, and any children of the content if it is a question
 * type.
 * @param dbinfo $db The database abstraction object
 * @param int $content_id The content id to mark as deleted.
 * @return int The number of content items that were marked as deleted.
 */
function forumDeleteContent($db, $content_id) 
{
    $type = getContentType($db, $content_id);

    $q = "UPDATE content
		SET 
		title = 'Deleted by Moderator.', 
		body = 'Deleted by Moderator.',
		tags = 'Deleted',
		published = 0
		WHERE 
		id = ?
		OR 
		(
			SELECT 
				COUNT(*) 
			FROM forum_content 
			WHERE
			forum_content.root_id = ? AND
			forum_content.content_id = content.id
		)";
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($content_id, $content_id));
    return ($stmt->rowCount());
}

// remove from authored, forum_content, content, content_category, 

/**
 * Used to search the content of the database related to the forum and return a listing of the
 * results.
 * @author Mark McKelvy
 * @date Mar 11, 2010
 * @param dbinfo $db The database abstraction object
 * @param string $search The string to search for.
 * @param bits $search_parameters Bitwise OR of search preferences. Defined at top of this file.
 * @return array An integer indexed array containing any matches for the search query, where each
 * 	value of the array is an array containing:
 * 'ContentID'
 * 'Title'
 * 'IsPublished'		-- 1 or 0
 * 'RootID'
 * 'RootTitle'
 * 'AuthorID'
 * 'AuthorFirst'
 * 'AuthorLast',
 * 'CreateDate'
 * Note: 'RootID' & 'RootTitle' will be the same as 'ContentID' and 'Title' if matched content
 *  is a question.
 */
function forumContentSearch($db, $search, $search_parameters = SEARCH_ALL) 
{
    $like_clauses = "";
    $tokens = explode(" ", $search);
 	foreach ($tokens as $key => $token)
 		$tokens[$key] = "%$token%";
 	$token_count = count($tokens);
    $num_clauses = 0;

    if (($search_parameters & SEARCH_TITLES) === SEARCH_TITLES) 
    {
        if (!empty($like_clauses))
            $like_clauses = $like_clauses . " OR\n ";
        $like_clauses = $like_clauses . makeLikeClauses("content.title", $token_count);
        $num_clauses++;
    }
    if (($search_parameters & SEARCH_TAGS) === SEARCH_TAGS) 
    {
        if (!empty($like_clauses))
            $like_clauses = $like_clauses . " OR\n ";
        $like_clauses = $like_clauses . makeLikeClauses("content.tags", $token_count);
        $num_clauses++;
    }
    if (($search_parameters & SEARCH_BODY) === SEARCH_BODY) 
    {
        if (!empty($like_clauses))
            $like_clauses = $like_clauses . " OR\n ";
        $like_clauses = $like_clauses . makeLikeClauses("content.body", $token_count);
        $num_clauses++;
    }

    $bind_array = array();
    for ($i = 0; $i < $num_clauses*2; $i++)
   		foreach ($tokens as $token)
    		$bind_array[] = $token;

    $q = "
	SELECT DISTINCT 
	content.id as ContentID,
	content.title as Title,
	content.published as IsPublished,
	c2.id as RootID,
	c2.title as RootTitle,
	authored.user_id as AuthorID,
	(
		SELECT firstname 
		FROM user 
		WHERE 
		id = authored.user_id
	) as AuthorFirst,
	(
		SELECT lastname 
		FROM user 
		WHERE 
		id = authored.user_id
	) as AuthorLast,
	content.create_date as CreateDate
	FROM
	content, content c2, authored, forum_content
	WHERE
	(
		(
			authored.content_id = content.id AND
			content.type = 'Comment' AND
			content.id = forum_content.content_id AND
			c2.id = forum_content.root_id AND
			($like_clauses)
		)
		OR
		(
			authored.content_id = content.id AND
			content.type = 'Question' AND
			content.id = c2.id AND 
			($like_clauses)
		)
	)";

    //	echo $q . "\n";
    $stmt = $db->prepareStmt($q);
    $stmt->execute($bind_array);

    return $stmt->fetchAll();
}

/**
 * Get a listing of forum categories from the database.
 * @author Mark McKelvy
 * @date Mar 11, 2010
 * @param dbinfo $db The database abstraction object
 * @param int $parent_category_id The parent category id should be specified if requesting sub
 * 	categories to a parent category. Use 0 if requesting top level categories.
 * @param ListingType $type The type of listing to fetch from the database.
 * @param SortOrder $order The sorting order of the fetch.
 * @return array An array that is integer indexed, whose values will be an array containing
 * 	(Name, Id). For example: array(array("No Category", -1)):
 * Array
 * (
 *	 [0] => Array
 *		 (
 *			 [0] => No Category
 *			'Name'
 *			 [1] => -1
 *			'CategoryID'
 *		 )
 * )
 */
function forumGetCategories($db, $parent_category_id = 0, $type = ListingType::NORMAL, 
    $order = SortOrder::ASC) 
{
    $categories = array();
    $stmt = null;
    $order_by = "";

    if ($order == SortOrder::ASC) 
    {
        $order_by = "asc";
    }
    else if ($order == SortOrder::DESC) 
    {
            $order_by = "desc";
	}

    $parent_selector = "";
    $array = null;
    $q = "";

    if ($parent_category_id == 0) 
    {
        $parent_selector = "IS NULL";
    }
    else 
    {
        $parent_selector = "= ?";
        $array = array($parent_category_id);
    }

    // Alphabetical listing of categories
    if ($type == ListingType::NORMAL) 
    {
        $q = "SELECT id, name
			FROM category 
			WHERE parent_id $parent_selector 
			ORDER BY name $order_by";
    }
    // Aggregate number of likes/dislikes for questions in each category (depends on sort order)
    else if ($type == ListingType::LIKED) 
    {
            $q = "SELECT c.id, c.name
		FROM category c 
		WHERE c.parent_id $parent_selector
		ORDER BY
		(
			SELECT count(*) as count 
			FROM content, content_category, category, user_likes_content 
			WHERE
			content.type = 'Question' AND
			content.id = content_category.content_id AND
			category.id = content_category.category_id AND
			user_likes_content.content_id = content.id AND
			user_likes_content.likes = 1 AND
			category.id = c.id
		) $order_by";			
	}
    // Aggregate number of views for questions in each category.
    else if ($type == ListingType::VIEWS) 
    {
		$q = "SELECT c.id, c.name
		FROM category c 
		WHERE c.parent_id $parent_selector
		ORDER BY
		(
			SELECT count(*) as count 
			FROM content, content_category, category, read 
			WHERE
			content.type = 'Question' AND
			content.id = content_category.content_id AND
			category.id = content_category.category_id AND
			read.content_id = content.id AND
			category.id = c.id
		) $order_by";
	}
	// Aggregate helpfulness for questions in each category.
	else if ($type == ListingType::HELPFULNESS) 
	{
		$q = "SELECT c.id, c.name
		FROM category c 
		WHERE c.parent_id $parent_selector
		ORDER BY
		(
			SELECT SUM(helpfulness) 
			FROM content, content_category, category 
			WHERE
			content.type = 'Question' AND
			content.id = content_category.content_id AND
			category.id = content_category.category_id AND
			category.id = c.id
		) $order_by";
	}
	// Listed by the category with the most recent question posted.
	else if ($type == ListingType::RECENT_POST)
	{
		$q = "SELECT c.id, c.name
		FROM category c 
		WHERE c.parent_id $parent_selector
		ORDER BY
		(
			SELECT MAX(content.create_date) 
			FROM content, content_category, category 
			WHERE
			content.type = 'Question' AND
			content.id = content_category.content_id AND
			category.id = content_category.category_id AND
			category.id = c.id
		) $order_by";
	}
	// Listed by the category with the most recent comment posted.
	else if ($type == ListingType::RECENT_COMMENT) 
	{
		$q = "SELECT c.id, c.name
		FROM category c 
		WHERE c.parent_id $parent_selector
		ORDER BY
		(
			SELECT MAX(comment.create_date) 
			FROM content comment, content question, 
			forum_content, content_category, category 
			WHERE
			comment.type = 'Comment' AND
			comment.id = forum_content.content_id AND
			forum_content.root_id = question.id AND
			question.id = content_category.content_id AND
			category.id = content_category.category_id AND
			category.id = c.id
		) $order_by";
	}

    $stmt = $db->prepareStmt($q);
    $stmt->execute($array);

    while ($row = $stmt->fetch()) 
    {
        $categories[] = array($row['name'], $row['id'], 
        	'Name' => $row['name'], 'CategoryID' => $row['id']);
    }
    return $categories;
}

/**
 * Get a listing of thread topics from the database for a given category.
 * @author Mark McKelvy
 * @date Mar 11, 2010
 * @param dbinfo $db The database abstraction object
 * @param int $category_id The parent category ID from which to retrieve threads from.
 * @param ListingType $type The type of listing to fetch from the database.
 * @param SortOrder $order The sorting order of the fetch.
 * @param int $limit Give an explicit limit to the number of entries returned.
 * @return array An array that is integer indexed, whose values will each be an array containing
 * 	'ContentID'
 * 	'Title'
 * 	'AuthorID'
 * 	'AuthorName'
 * 	'CreateDate'
 * 	'Helpfulness'
 * 	'Likes'
 * 	'Dislikes'
 * 	'Views'
 * 	'IsPublished'	-- 1 or 0
 */
function forumGetThreads($db, $category_id = 0, $type = ListingType::NORMAL, $order = SortOrder::ASC,
    $limit = 25, $offset = 0) 
{
    $threads = array();
    $stmt = null;
    $order_by = "";

    if ($order == SortOrder::ASC) 
    {
        $order_by = "asc";
    }
    else if ($order == SortOrder::DESC) 
    {
            $order_by = "desc";
	}

    $limit_by = "LIMIT $limit OFFSET $offset";

    $category_selector = "";
    $array = null;
    $q = "";

    if ($category_id != 0) 
    {
        $category_selector = "AND content_category.category_id = ?";
        $array = array($category_id);
    }
    // Alphabetical listing
    if ($type == ListingType::NORMAL) 
    {
        $order_by = "Title COLLATE NOCASE $order_by";
    }
    // Number of users who liked/disliked (depends on sort order)
    else if ($type == ListingType::LIKED) 
	{
		$order_by = "Likes $order_by";
	}
	    // Number of views
	else if ($type == ListingType::VIEWS) 
	{
		$order_by = "Views $order_by";
	}
	// Helpfulness rating
	else if ($type == ListingType::HELPFULNESS) 
	{
		$order_by = "Helpfulness $order_by";
	}
	// By posting date (creation)
	else if ($type == ListingType::RECENT_POST)
	{
		$order_by = "CreateDate $order_by";
	}
	// By comment
	else if ($type == ListingType::RECENT_COMMENT) 
	{
		$order_by = "
		(
			SELECT MAX(comments.create_date) 
			FROM content comments, forum_content
			WHERE
			content.id = forum_content.root_id AND
			forum_content.content_id = comments.id
		) $order_by";
	}

    $q = "SELECT DISTINCT
	id as ContentID, 
	title as Title, 
	published as IsPublished,
	(
		SELECT user_id 
		FROM authored 
		WHERE 
		authored.content_id = content.id 
		LIMIT 1
	) as AuthorID,
	(
		SELECT firstname 
		FROM authored, user
		WHERE 
		authored.content_id = content.id AND
		authored.user_id = user.id
		LIMIT 1
	) as Firstname,
	(
		SELECT lastname 
		FROM authored, user
		WHERE 
		authored.content_id = content.id AND
		authored.user_id = user.id
		LIMIT 1
	) as Lastname,
	create_date as CreateDate, 
	helpfulness as Helpfulness, 
	(
		SELECT count(*) 
		FROM user_likes_content 
		WHERE 
		user_likes_content.content_id = content.id AND
		user_likes_content.likes = 1
	) as Likes,
	(
		SELECT count(*) 
		FROM user_likes_content 
		WHERE 
		user_likes_content.content_id = content.id AND
		user_likes_content.likes = 0
	) as Dislikes,
	(	
		SELECT count(*)
		FROM read
		WHERE
		read.content_id = content.id
	) as Views
	FROM content, content_category
	WHERE 
	content.type = 'Question' AND
	content.id = content_category.content_id
        $category_selector
	ORDER BY
        $order_by
        $limit_by";

    $stmt = $db->prepareStmt($q);
    $stmt->execute($array);

    while ($row = $stmt->fetch()) 
    {
        $threads[] = array(
            'ContentID' => $row['ContentID'],
            'Title' => $row['Title'],
            'AuthorID' => $row['AuthorID'],
            'AuthorName' => $row['Firstname'] . " " . $row['Lastname'],
            'CreateDate' => $row['CreateDate'],
            'Helpfulness' => $row['Helpfulness'],
            'Likes' => $row['Likes'],
            'Dislikes' => $row['Dislikes'],
            'Views' => $row['Views'],
        	'IsPublished' => $row['IsPublished']
        );
    }
    return $threads;
}
/**
 * @author Kevin Suir
 * @date Apr 11, 2010
 * @param dbinfo $db The database abstraction object
 * @param int $category_id The parent category ID from which to count threads.
 * return int The number of threads within a category.
 */
function forumGetThreadCount($db, $category_id = 0)
{
	$category_selector = "";
    $array = null;
	if($category_id > 0) {		
        $category_selector = "AND content_category.category_id = ?";
        $array = array($category_id);
	}
	
    $q = "SELECT COUNT(*) FROM content, content_category
		WHERE content.type = 'Question' AND
		content.id = content_category.content_id
        $category_selector";

    $stmt = $db->prepareStmt($q);
    $stmt->execute($array);
    return $stmt->fetchColumn();
}

/**
 * Post a new question / start a new thread in the forum.
 * @author Mark McKelvy
 * @date Mar 11, 2010
 * @param dbinfo $db The database abstraction object
 * @param array $post_data An array containing at least the following keys:
 * 	(
 * 		'CategoryID',
 * 		'AuthorID',
 * 		'Title',
 * 		'Tags',
 * 		'Body',
 * 		'IsPublished' (0 or 1)
 * 	)
 * @return int ID of inserted content or 0 if unsuccessful.
 */
function forumAddThread($db, $post_data) 
{
    if (!categoryIdExists($db, $post_data['CategoryID']) ||
        !uidExists($db, $post_data['AuthorID'])) 
	{
		if ($db->debug()) 
		{
            cout("Either category does not exist or user id does not exist.");
        }
        return 0;
    }

    $q_content = "INSERT INTO content (type, helpfulness, published, title, tags, body) " .
        "VALUES ('Question', 0, :published, :title, :tags, :body)";

    $q_content_id = "SELECT id
		FROM content 
		WHERE 
		type = :type AND 
		helpfulness = :helpfulness AND
		published = :published AND
		title = :title AND
		tags = :tags AND
		body = :body";

    $q_content_category = "INSERT INTO content_category (content_id, category_id) VALUES (?, ?)";

    $q_authored = "INSERT INTO authored (user_id, content_id) VALUES (?, ?)";

    $stmt = $db->prepareStmt($q_content);

    // do initial insert into content table
    if (!$stmt->execute(array(
    ':published' => $post_data['IsPublished'],
    ':title' => $post_data['Title'],
    ':tags' => $post_data['Tags'],
    ':body' => $post_data['Body']
    ))) 
    {
        if ($db->debug()) 
        {
            cout("Couldn't do insert into content table.");
        }
        return 0;
    }

    // get content id.
    $stmt = $db->prepareStmt($q_content_id);
    if (!$stmt->execute(array(
    ':type' => 'Question',
    ':helpfulness' => 0,
    ':published' => $post_data['IsPublished'],
    ':title' => $post_data['Title'],
    ':tags' => $post_data['Tags'],
    ':body' => $post_data['Body']
    ))) 
    {
        if ($db->debug()) 
        {
            cout("Couldn't get content id after insert.");
        }
        return 0;
    }

    $post_data['ContentID'] = $stmt->fetchColumn();

    // do insert into content category
    $stmt = $db->prepareStmt($q_content_category);
    if (!$stmt->execute(array($post_data['ContentID'], $post_data['CategoryID']))) 
    {
        if ($db->debug()) 
        {
            cout("Couldn't insert into content category table.");
        }
        return 0;
    }

    // do insert into authored table.
    $stmt = $db->prepareStmt($q_authored);
    if (!$stmt->execute(array($post_data['AuthorID'], $post_data['ContentID']))) 
    {
        if ($db->debug()) 
        {
            cout("Couldn't insert into authored table.");
        }
        return 0;
    }
   
    $data = getUserData($db, $post_data['AuthorID']);
    if (!updateUser($db, $post_data['AuthorID'], array('num_posts' => $data['num_posts']+1)))
        return 0;

    return $post_data['ContentID'];
}

/**
 * @author Kyle Nunez
 * Get all children content information of a given parent content id
 * @deprecated 3/27/2010 just use getPosts
 * @param dbinfo $db
 * @param ListingType $p_order_by  how the forum will be ordered (can only be normal or helpful)
 * @param SortType $p_order whether the data will be sorted ascending or descending
 * @return 2D array   list of rows of every child of given content_id
 * 	  //returns 0 if orderby is is out of range
 **/


function getContentChildren($db,$p_parent_content_id, $p_order_by=ListingType::NORMAL, $p_order = SortOrder::ASC) {
    $q = "SELECT firstname, lastname, email, authority, user.helpfulness as user_helpfulness, num_posts, content.id  , parent_id , content.helpfulness as content_helpfulness, create_date, body, title, for_org
		FROM content, user, authored 
		WHERE parent_id= ? and content.id = authored.content_id and user.id = authored.user_id 
		order by ";
    if ($p_order == SortOrder::ASC)
        $o = " asc";
    else
        $o = " desc";
    if ($p_order_by == ListingType::NORMAL || $p_order_by == ListingType::REVERSE_NORMAL)
        $q.= "create_date";
    else if ($p_order_by == ListingType::HELPFULNESS)
            $q .= "content_helpfulness";
        else
            $q.= "create_date"; //TODO make this this is appropriate error-handling
    $q .= $o;
    $statement = $db->prepareStmt($q);
    $statement-> execute(array($p_parent_content_id));
    return $statement -> fetchAll();
}

/**

 * //if show_email is false, then email will be an empty string already
 * // if nest_level is 0, then it is a comment, if it is 1 then it is a subcomment
 **/
/*function getPosts($db,$p_parent_id ,$p_order_by=ListingType::NORMAL, $p_order = SortOrder::ASC) {
//get all posts that are direct responses to question
	$posts = getContentChildren($db,$p_parent_id,$p_order_by,$p_order);

	//mark these posts as direct responses
	for ($k =0;$k<sizeof($posts);$k++)
		$posts[$k]["nest_level"] = 0;

	//add children of each of those posts to the queue
	for ($i=0;$i<sizeof($posts);$i++) {

		//check if this thread has any children
		$output = getContentChildren($db,$posts[$i]['id'],$p_order_by,$p_order);
		if ($output != false) {
			if (sizeof($output) > 0) {
			//mark that each new posts is a subcomment
				for ($k =0;$k<sizeof($output);$k++)
					$output[$k]["nest_level"] = 1;
				//add posts to the queue to be displayed
				array_splice($posts,$i+1,0,$output);
			//$i += sizeof($output); //we do not need to check children for grandchildren because we are only allowing one generation of subcomments
			}
		}

	}

	return $posts;


}
*/

/*
 *  * @author Kyle Nunez
 * @param dbinfo $db
 * @param int $p_parent_id   the thread's id
 * @param ListingType  $p_order_by  how the data is ordered (either normal (by date) or by helpfulness)
 * @param SortOrder  $p_order  whether we should order ascending or descending
 *
 * @return array of entries with the following keys
 * 	user_id, firstname, lastname, email,show_email authority,  user_helpfulness, num_posts, id  , parent_id,  content_helpfulness, create_date, body, for_org, nest_level
 *
 */

function getPosts($db,$p_parent_id ,$p_order_by=ListingType::NORMAL, $p_order = SortOrder::ASC) {

// First, get all direct children and sort them appropriately
    $select = "SELECT user.id as user_id, firstname, lastname, email,show_email, authority, user.helpfulness as user_helpfulness, num_posts, content.id  , parent_id , content.helpfulness as content_helpfulness, create_date, body, title, for_org";
    $q = $select.
        " FROM content, user, authored
		WHERE parent_id= ? and content.id = authored.content_id and user.id = authored.user_id 
		order by ";
    if ($p_order == SortOrder::ASC)
        $o = " asc";
    else
        $o = " desc";
    if ($p_order_by == ListingType::NORMAL || $p_order_by == ListingType::REVERSE_NORMAL)
        $q.= "create_date";
    else if ($p_order_by == ListingType::HELPFULNESS)
            $q .= "content_helpfulness";
        else
            $q.= "create_date"; //TODO make this this is appropriate error-handling
    $q .= $o;

    $statement = $db->prepareStmt($q);
    $statement-> execute(array($p_parent_id));

    $returnedArray =  $statement -> fetchAll();

    for ($g =0;$g<sizeof($returnedArray);$g++)
        $returnedArray[$g]["nest_level"] = 0; //mark these as parents

    //now get all children and grandchildren.  What we really want is the grandchildren sorted by date.  Then we will
    //insert them into the array above
    $q2 = $select.
        " FROM content, user, authored
		WHERE content.id = authored.content_id and user.id = authored.user_id and content.id in (select content_id from forum_content where root_id = ?)
		order by create_date ASC";

    $statement = $db->prepareStmt($q2);
    $statement-> execute(array($p_parent_id));
    $offspring = $statement-> fetchAll(); //array containing all grandchildren and children



    for ($g =0;$g<sizeof($offspring);$g++)
        $offspring[$g]["nest_level"] = 1; //mark these as grandchildren.  Even though there are some non-grandchildren,
    //it does not matter because they will not be returned (that is, they wont be inserted into the returnedArray)

    //comments are sorted by the parameters (the first query)
    //subcomments are sorted by date (the second query)
    //Now we will combine two arrays by putting subcomments of $offspring underneath correct comment in $returnedArray

    for($i=0;$i<count($offspring);$i++) {
        if ($offspring[$i]['parent_id'] != $p_parent_id) {

        //we are cycling through all grandchildren
            for ($k=0;$k<count($returnedArray);$k++) {
            //we are finding the parent of this grandchild
                if ($returnedArray[$k]['id'] == $offspring[$i]['parent_id']) {

                //now push this grandchild underneath the parent comment or the last subcomment
                    if ($k == count($returnedArray)-1) {
                        
                        array_push($returnedArray,$offspring[$i]); //append to the end
                        break;
                    }
                    else {
                        for ($z = $k+1;$z<count($returnedArray);$z++) {
                            if($returnedArray[$z]['parent_id'] ==$p_parent_id) //does $z point to the next parent?
                            {
                            //$z is pointing to the comment to procedes its parent
                                array_splice($returnedArray,$z,0,array($offspring[$i]));

                                break;
                            }
                            if ($z == count($returnedArray)-1) {

                                array_push($returnedArray,$offspring[$i]); //append to the end
                                break;
                            }
                        }

                    }

                    break;
                }
            }

        }

    }


    for ($g =0;$g<count($returnedArray);$g++)
        if(!$returnedArray[$g]["show_email"])
            $returnedArray[$g]["email"] = "";


    return $returnedArray;



}

/**
 * @author Kyle Nunez
 * Add appropriate information to database for adding a post in forum
 * @param dbinfo $db The database abstraction object
 * @param array $post_data An array containing at least the following keys:
 * 	(
 * 		'AuthorID', 		-- the person who made the post
 *   	'RootContentID',	-- the id of the thread (the question)
 *   	'ParentContentID',	-- the id of the contents parent.  Same as root_id if it is a direct response.
 *   						-- if it is a comment about a comment then the parent should be the comment's id.
 *   	'Title',			-- title of the comment
 *   	'Body' => $body,	-- the body of the post as a string
 *   	'IsPublished' (0 or 1)
 * 	)
 * @param boolean $autosubscribe where the author will be automatically subscribed to the content
 * @return boolean True if successful, false if unsuccessful.
 */

function addPost($db, $post_data, $autoSubscribe = true) {
//Add body to content table
    $q = "
	INSERT INTO content
	(type, parent_id, title, body, published, helpfulness) 
	VALUES 
   	(:type, :parent_id, :title, :body, :published, :helpfulness)";
    $statement = $db->prepareStmt($q);
    if ($statement-> execute(array(
    ':type' => "Comment",
    ':parent_id' => $post_data['ParentContentID'],
    ':title' => $post_data['Title'],
    ':body' => $post_data['Body'],
    ':published' => $post_data['IsPublished'],
    ':helpfulness' => 0
    ))) { 
    //ugly way to get id  //TODO fix?
        $q = "select MAX(id) from content";
        $stm = $db->prepareStmt($q);
        $stm -> execute();
        $content_id = $stm->fetch();
        //var_dump($content_id);
        $content_id = $content_id[0];

        //insert the author-content pair
        $q = "insert into authored(user_id,content_id) values (?,?)";
        $s2 = $db->prepareStmt($q);
        $x = $s2-> execute(array(
            $post_data['AuthorID'],
            $content_id
        ));

        //insert the thread-post pair
        $q = "insert into forum_content(root_id,content_id) values (?,?)";
        $s3 = $db->prepareStmt($q);
        $y = $s3-> execute(array(
            $post_data['RootContentID'],
            $content_id
        ));
		 
        if ($autoSubscribe) //autosubscribe user to content when he adds a post
        	   (userSubscribesContent($db,$post_data['AuthorID'], $post_data['RootContentID'], true));
        	     
        
        if ($x  && $y)
	{
		$data = getUserData($db, $post_data['AuthorID']);
		if (!updateUser($db, $post_data['AuthorID'], array('num_posts' => $data['num_posts']+1)))
			return 0;
       		return 1;
	}
        return 0;

    }
    else
        return 0;


}


/**
 * @author Kyle Nunez
 *	Get information about a thread (title, question, etc)
 * @param dbinfo $db
 * @param int $p_thread_id is the id of the thread (question) being queried
 
 * @return associative array:  user_id,firstname, lastname, email, authority, user.helpfulness as user_helpfulness, num_posts, content.id as id  , parent_id, content.helpfulness as content_helpfulness, create_date, body, for_org,tags,title
 *
 **/

function getThread($db, $p_thread_id) {
    $q= "SELECT user.id as user_id,firstname, lastname, email,show_email, authority, user.helpfulness as user_helpfulness, num_posts, content.id as id  , parent_id, content.helpfulness as content_helpfulness, create_date, body, for_org,tags,title
		 FROM content, user, authored	
		 WHERE content.id = authored.content_id and user.id = authored.user_id and content.id = ?";	
    $statement = $db->prepareStmt($q);
    $noError = $statement-> execute(array($p_thread_id));
    if ($noError)
    {
    	$thread = $statement ->fetch(PDO::FETCH_BOTH);
    	if ($thread['show_email'] == 0)
    		$thread['email'] = "";
        return $thread;
    }
    else
        return false;
}

/**
 * Get the categories a thread is in.
 *
 * @author Charles LeDoux
 * @param dbinfo $db The database link
 * @param int $p_id Id of the thread.
 * @return array An array of all categories the thread is in, sorted by parent
 */
function getThreadCategory($db, $p_id) {
    $q = "SELECT id, name FROM category, content_category
          WHERE id = category_id
          AND content_id = ?
          ORDER BY parent_id"; //TODO Make this query do what it's supposed to
    $stmt = $db->prepareStmt($q);
    $stmt->execute(array($p_id));
    return $stmt->fetchall(PDO::FETCH_ASSOC);
}

/**
 * Check if a thread has been closed.  If so, more replies are allowed.
 * @author Mark McKelvy
 * @date Mar. 27, 2010
 * @param dbinfo $db The database link
 * @param int $thread_content_id The id of the thread checking
 * @return True if the thread has been closed.
 */
function isClosed($db, $thread_content_id)
{
	$q = "SELECT count(*) FROM closed_threads WHERE content_id = ?";
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($thread_content_id));
	return ($stmt->fetchColumn() == 1)? true : false;
}

/**
 * Set a specific content node to be published.
 * All children of the content node are set as well.
 * @author Mark McKelvy
 * @date Mar. 27, 2010
 * @param dbinfo $db The database link
 * @param int $thread_content_id The id of the thread editing
 * @param boolean $is_closed Flag whether the content should be closed or not.
 * @return boolean True if successful, false otherwise.
 */
function setClosed($db, $thread_content_id, $is_closed)
{
	if (	($is_closed && isClosed($db, $thread_content_id)) ||
			(!$is_closed && !isClosed($db, $thread_content_id))		)  
		return true;

	if (!contentIDExists($db, $thread_content_id))
		return false;
		
	$q = "INSERT INTO closed_threads (content_id) VALUES (?)";
	if (!$is_closed)
		$q = "DELETE FROM closed_threads WHERE content_id = ?";
	
	$stmt = $db->prepareStmt($q);
	$stmt->execute(array($thread_content_id));
	
	//now do the same for all of the thread's children
	if ($is_closed)
		$q = "INSERT INTO closed_threads (content_id)
		      SELECT content_id from   forum_content
		      WHERE content_id not in (
		      					SELECT content_id FROM closed_threads)
		      		AND forum_content.root_id = ? ";
	else
		$q = "DELETE FROM closed_threads
			  WHERE content_id in(
			  					SELECT content_id from forum_content
			  					WHERE root_id = ?)";
	$stmt2 = $db->prepareStmt($q);
	$stmt2->execute(array($thread_content_id));
	
	return ($stmt->rowCount() == 1)? true : false;
}
/**
 * Set "published" field of a content thread and all posts under that thread

 * @author Kyle Nunez
 * @date Mar. 30, 2010
 * @param dbinfo $db The database link
 * @param int $content_id The id of the thread editing
 * @param boolean $is_published Flag whether the content should be set as published or not published
 * @return boolean True if successful, false otherwise.
 * 
 * //this is tested in ForumCloseThreadTest
 */
function setForumContentPublished($db,$content_id,$is_published)
{
  if ($is_published)
  	$bool = 1;
  else
  	$bool = 0;
  	
  $q = "UPDATE content
  	  SET published = ?
	  WHERE id in (
	      			SELECT content_id
	      			FROM forum_content
	      			WHERE root_id = ?)
	 OR id = ?";
  
  $stmt = $db->prepareStmt($q);
  return $stmt->execute(array($bool,$content_id,$content_id));
  	
  	
}


?>
