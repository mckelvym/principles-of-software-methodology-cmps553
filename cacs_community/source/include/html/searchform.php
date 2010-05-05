<?
/**
 * HTML for unified search page
 * Date: Apr 5, 2010
 * @author Mark McKelvy
 * @require array $search_scripts Array containing arrays of ('ModuleName', 'Path') for search scripts.
 * @require string $script_name The name of the currently executing script
 * @return This will submit information via GET to $script_name
 * 	- m This is the module name chosen for the search
 */
?>

<?php include HEADER_PATH ?>

<table class="tbl_std" id="search">
	<thead>
		<tr>
			<th colspan=2>Search</th>
		</tr>
	</thead>
	<tbody>
	
	<form action="<?=$script_name?>" method="GET">
	<tr>		
		<td>
			<input type="text" size="50" name="search" value="<?=$search?>" />
		</td>		
		<td>
			<input type="submit" value="Search" />
		</td>		
	</tr>
	<?php foreach ($search_opts as $module => $opts) { ?>
	<tr>
		<td colspan=2>
			<?=ucfirst($module)?><br/>
			<?php foreach ($opts as $opt) { ?>
			<input type="checkbox" <?=($opt['Selected'])? "checked" : ""?> name="<?=$opt['GetVar']?>" value="<?=$opt['Value']?>"><?=$opt['Display'] ?>
			<?php } ?>
		</td>		
	</tr>
	<?php } ?>	
	</form>
	</tbody>
</table>
<br/>
<?php foreach ($search_results as $title => $d) { ?>
<table class="tbl_std">
	<thead class="tbl_std">
		<tr>
			<td colspan=<?=count($d[0])?>><?=$title?></td>
		</tr>
	</thead>
	<tbody>
		<tr>
		<?php foreach ($d[0] as $col => $ignore) { if ($ignore != "None.") { ?>
			<td><?=str_replace("_", " ", ucfirst($col))?></td>
		<?php }} ?>
		</tr>
		<?php foreach ($d as $row) { ?>
		<tr>
			<?php foreach ($row as $colInRow) { ?>
				<td><?=$colInRow?></td>
			<?php } ?>
		</tr>
		<?php } ?>
	</tbody>
</table>
<br/>
<?php } ?>

<?php include FOOTER_PATH ?>