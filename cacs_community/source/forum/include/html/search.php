<?
/**
 * HTML for forum search page
 * Date: Apr 5, 2010
 * @author Mark McKelvy
 * @require string $script_name The name of the currently executing script
 * @require array $search_opts Array that is integer indexed, and for each value contains an array
 * 	with at least the following keys:
 * 	'GetVar' 	-- The get variable to submit
 * 	'Value'		-- The value to submit for the get variable
 * 	'Display'	-- The text to display to the users.
 * 	'Selected'	-- Boolean if the selection is checked
 * @require boolean $display_results Control whether or not there are results to be displayed
 * @require array $results
 * @require string $authority Authority of currently logged in user
 * @require string $search String searched for
 */
?>

<?php include HEADER_PATH ?>

<table class="tbl_std" id="search">
	<thead>
		<tr>
			<th colspan=3>Forum Search</th>
		</tr>
	</thead>
	<tbody>
	
	<tr>
		<form action="<?=$script_name?>" method="GET">
		<td>
			<input type="text" size="50" name="search" value="<?=$search?>" />
		</td>
		<td>
			<?php foreach ($search_opts as $opt) { ?>
			<input type="checkbox" <?=($opt['Selected'])? "checked" : ""?> name="<?=$opt['GetVar']?>" value="<?=$opt['Value']?>"><?=$opt['Display']?><br/>
			<?php } ?>
		</td>
		<td>
			<input type="submit" value="Search" />
		</td>
		</form>
		
	</tr>
	</tbody>
</table>

<!--'ContentID'-->
<!-- * 'Title'-->
<!-- * 'IsPublished'		-->
<!-- * 'RootID'-->
<!-- * 'RootTitle'-->
<!-- * 'AuthorID'-->
<!-- * 'AuthorFirst'-->
<!-- * 'AuthorLast'-->

<table class="tbl_std" id="search">
	<? if($display_results) { ?>
	<thead>
		<tr>
			<th>Title</th>
			<th>Author</th>
			<th>Created On</th>
			<? if (isMod()) { ?>
			<th>Published</th>
			<? } ?>
		</tr>
	</thead>
	<tbody>
	<? if (count($results) == 0) { ?>
		<tr>
			<td colspan=<?=(isMod())? 4 : 3 ?>>No results</td>
		</tr>
	<? } ?>
	<? foreach($results as $row) {
		if ($row['IsPublished'] || isMod()) { ?>
		<tr>
			<td>
				<a href="thread-view.php?thread-id=<?=$row['RootID']?>"><?=$row['Title']?>
			</td>
			
			<td>
				<a href="<?=PROFILE_LINK . "?id=" . $row['AuthorID']?>">
				<?=$row['AuthorFirst'] . " " . $row['AuthorLast']?>
				</a>
			</td>
			
			<td>
				<?=$row['CreateDate']?>
			</td>
			
			<? if (isMod()) { ?>
			<td>
				<?=($row['IsPublished'])? "Yes" : "No"?>
			</td>
			<? } ?>
		</tr>
	<? }} ?>
	</form>
	</tbody>
	<? } ?>
</table>


<?php include FOOTER_PATH ?>