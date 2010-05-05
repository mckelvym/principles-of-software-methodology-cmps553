<?
/**
 * Html for replying to a forum thread
 * @author Charles LeDoux
 * @date Mar 15, 2010
 * @require array $user The data for the user who is being replied to.
 * Not required if $reply_only == true
 * @require array $post The data for the post being replied to
 * Not required if $reply_only == true
 * @require int $parent_id The id of the thread being replied to.
 * @require $title Title of the reply. "" for empty
 * @require $body Body of the reply. "" for empty
 * @allows $reply_only If set to true, will only display the reply form
 * @package forum
 */
?>


<?php
/**
 * Site's header
 */
include_once HEADER_PATH;
?>
<!-- Style information for displaying post -->
<link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>thread-view.css" />
<!-- Style information for the rest of the thread -->
<link rel="stylesheet" type="text/css" href="<?=CSS_PATH?>thread-reply.css" />

<? if (!isset($reply_only) || !$reply_only) { ?>
<!-- Display the post replying to -->
<div class="thread" id="top">
	<div class="user-info">
		<!-- Unordered list of user data.  Format specified by css -->
		<ul>
			<?php
			//Build list for display based on keys passed in
			$labels = array("Rating", "Posts");
			foreach($user as $key=>$value) { ?>
			<li>
					<? //Add whitelist of labels to display
					if(in_array($key, $labels)) {
						echo $key.": ";
					}?>
					<?=$value?>
			</li>
			<? } unset($labels);?>
		</ul>
	</div>
	<div class="body">
		<h2 id="title">
			<?=$post["Title"];?>
		</h2>
		<p id="body">
			<?=$post["Body"]?>
		</p>
		<?  //Allow for looping later
		unset($post["Title"]);
		unset($post["Body"]);
		?>
	</div>
	<div class="post-info">
		<ul>
			<?php
			//Build list for display based on keys passed in
			foreach($post as $key=>$value) { ?>
			<li>
					<? //Add whitelist of labels to display
					$labels = array("Rating");
					if(in_array($key, $labels)) {
						echo $key.": ";
					}?>
					<?=$value?>
			</li>
			<? } ?>
		</ul>
	</div>
</div>
<? } ?>


<!-- REPLY FORM -->
<div class="form-container">
	<div class="form-header">
	</div>
	<form action="<?=MODULE_URL."thread-reply.php"?>" method="POST">
	<input type="hidden" name="parent-id" value="<?=$parent_id?>" />
	<input type="hidden" name="root-id" value="<?=$root_id?>" />
	<div class="form-title">
	<label for="text">Title (Optional):</label>
	<input type="text" name="title" value="<?=$title?>" id="input-title"/><br />
	</div>
	<div class="form-body">
	<label for="body">Body:</label>
	<textarea name="body" cols="10" rows="10" id="input-body"><?=$body?></textarea>
	</div>
	<div class="form-organization">
	<!--TODO Add on behalf of org dropdown box with user's organizations -->
	</div>
	<div class="form-submit">
	<input type="submit" name="submit" value="Reply" />
	</div>
	</form>
</div>

<?php
/**
 * Site's footer
 */
if (isset($reply_only) && !$reply_only) {
    include_once FOOTER_PATH;
}
?>