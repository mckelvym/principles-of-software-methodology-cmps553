<?
/**
 * Start a new thread - presentation layer.
 * @author Kevin Suir
 * @date Mar 14, 2010
 * @package forum
 * @allows $msg Success message with link to new thread.
 * @allows $errors array of errors in submission.
 * @require array $categories String array of main categories.
 * @require int $cat_id The id of the category for the thread to be in. May be zero for no category.
 * @require string $title The title of the post.
 * @require string $tags The tags associated to the post.
 * @require string $body The body of the post.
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
	<?php if (isset($msg)) { ?>
	  <?=$msg?>
	  <br /><a href="<?=FORUM_LINK?>">Return to forum</a>
	<?php } else { ?>
	  <?php if (!empty($errors)) { ?>
	  Errors detected:
	  <ul>
		<?php foreach ($errors as $error) { ?>
		<li><?=$error?></li>
		<?php } ?>
	  </ul>
	  <?php } ?>
	  <form action="thread-start.php?m=submit" method="post" accept-charset="UTF-8">
	  <table class="tbl_std">
	  <thead>
		<tr>
		  <td colspan="2">Start a New Thread</td>
		</tr>
	  </thead>
	  <tbody>
		<tr>
		  <td>Category:</td>
		  <td>
			<select id="cat_id" name="cat_id">
			<?php foreach($categories as $cat) { ?>
				<option <?=($cat[1]==$cat_id)? "selected=yes" : "" ?> value="<?=$cat[1]?>"><?=$cat[0]?></option>
			<?php } ?>
			</select>
		</td>
		</tr>
		<tr>
		  <td>Title:</td>
		  <td><input type="text" name="title"size="50" value="<?=$title?>" /></td>
		</tr>
		<tr>
		  <td>Tags:</td>
		  <td><input type="text" name="tags"size="50" value="<?=$tags?>" /></td>
		</tr>
		<tr>
		  <td>Body:</td>
		  <td><textarea name="body" rows="10" cols="50" value="<?=$body?>"></textarea></td>
		</tr>
		<!-- <tr>
		  <td>Published:</td>
		  <td>
		  	<input type="hidden" name="is_pub" value="0" />
		  	<input type="checkbox" name="is_pub" value="1" checked="checked" />
		  </td>
		</tr> -->
		<tr>
		  <td colspan="2" align="center">
			<input type="submit" name="submit" value="Submit" />
			<input type="submit" name="cancel" value="Cancel" />
		  </td>
		</tr>
	  </tbody>
	  </table>  
	  </form>
	<?php } ?>	
</div>


<?php
/**
 * Site's footer
 */
include_once FOOTER_PATH 
?>
