<?
/**
 * Main forum listings page - presentation layer.
 * @author Kevin Suir
 * @date Mar 14, 2010
 * @package forum
 * @require array breadcrumbs list of pages for breadcrumbs menu.
 * @require array categories list of categories.
 * @require int $cat_id The id of the category being viewed.
 * @require string $sorted_by How the threads are sorted.
 * @require array $sort_options The list of options to sort the threads.
 * @require int $sort_type The integer value of the sort_options selection.
 * @require array $threads The list of threads available.
 */
?>

<?php
/**
 * Site's header
 */
include_once HEADER_PATH;
?>

<!-- Page specific css file -->
<link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>forum.css" />

<div id="wrapper">
	<h3 style="margin-top:0px;">Forum</h3>
	<div id="actions" class="clearfix">
		<div class="left">
			<ul class="breadcrumbs">
				<li><a href="<?=HOME_LINK?>">Home</a></li>
				<?php foreach($breadcrumbs as $crumb) { ?>
				<li>&#187;&nbsp;<a href="forum.php?cat=<?=$crumb[0]?>"><?=$crumb[1]?></a></li>
			<?php } ?>
			</ul>
			<?php if (!empty($categories)) { ?>
			<div id="chooseCat">
				<form action="forum.php" method="get">
					&#187;&nbsp;
					<select id="cat" name="cat">
					<?php foreach($categories as $cat) { ?>
						<option value="<?=$cat[1]?>"><?=$cat[0]?></option>
					<?php } ?>
					</select>
					<input type="submit" id="submitCat" value="Choose" />
				</form>
			</div>
			<?php } ?>
			<br />
			<div id="newThread">
				<a href="thread-start.php?cat_id=<?=$cat_id?>">Start a new thread</a>
			</div>
		</div>
		<div id="searchThreads">
			<div style="background-color:#BCBCBC;font-weight:bold;border-bottom:1px solid #666;width:100%;text-align:left;">&nbsp;Search</div>
			<form action="forum.php" method="post">
				<input type="text" name="searchText" size="20" />
				<input type="submit" name="search" value="Search" />
			</form>
			<a href="search.php" style="font-size:12px;">Advanced Search</a><br />
		</div>
	</div>
	<hr/>
	<div id="threadsHead" class="clearfix">
		<div id="sortTypeTitle"><b>Threads</b><?=$sorted_by?></div>
		<div id="sortForm">
		<form action="forum.php?cat=<?=$cat_id?>" method="post">
			Sort by:
			<select id="sort" name="sort">
			<?php foreach($sort_options as $option) { ?>
				<option value="<?=$option[0]?>"
				<?php if($option[0] == $sort_type) { ?> selected="selected" <?php } ?>
				><?=$option[1]?></option>
			<?php } ?>
			</select>
			<input type="submit" id="submitSort" value="Submit" />
		</form>
		</div>
	</div>
	<div id="threadsList">
		<ul class="listings">
		<?php foreach($threads as $thread) { ?>
			<li class="main clearfix">
				<span class="threadTitle">
					<a href="thread-view.php?thread-id=<?=$thread['ContentID']?>">
					<?=$thread["Title"]?></a>
				</span>
				<span class="threadAuthor">
					<a href="<?=PROFILE_LINK . "?id=" . $thread['AuthorID']?>">
					<?=$thread['AuthorName']?></a>&nbsp;
				</span>
			</li>
			<li class="sub">
				Date: <?=$thread['CreateDate']?>&nbsp;
				Helpfulness: <?=$thread['Helpfulness']?>&nbsp;
				Likes: <?=$thread['Likes']?>&nbsp;
				Dislikes: <?=$thread['Dislikes']?>&nbsp;
				Views: <?=$thread['Views']?>&nbsp;
			</li>
		<?php } ?>
		</ul>
	</div>
	<?php if($threadCount > $limit) { ?>
		<div id="paging">
			<?php if($back >= 0) { ?>
				<a href="forum.php?cat=<?=$cat_id?>&start=<?=$back?>">PREV</a>
			<?php } else { ?>
				<span style="font-family:sans-serif;font-variant:small-caps;">PREV</span>
			<?php } ?>
			&nbsp;&nbsp;<?=($base+1)?>-<?=($next <= $threadCount) ? $next : $threadCount ?> 
			of <?=$threadCount?>&nbsp;&nbsp;
			<?php if($next < $threadCount) { ?>
				<a href="forum.php?cat=<?=$cat_id?>&start=<?=$next?>">NEXT</a>
			<?php } else { ?>
				<span style="font-family:sans-serif;font-variant:small-caps;">NEXT</span>
			<?php } ?>
		</div>
	<?php } ?>
</div>


<?php
/**
 * Site's footer
 */
include_once FOOTER_PATH 
?>
