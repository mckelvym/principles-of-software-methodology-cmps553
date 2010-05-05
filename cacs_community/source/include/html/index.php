<?
/**
 * HTML file for the main page
 * Date: Apr 5, 2010
 * @author Mark McKelvy
 * @package core 
 * @require array $data This data looks like the following, for example:
 * 	[0]:
 * 		array("Some title",
 *	 		array('Title 1', 'Title 2', ...),
 * 			array('r1d1', 'r1d2', ...),
 *			...
 *		)
 *	...
 */
?>

<?php include 'header.php' ?>

<?php foreach ($data as $d) { ?>
<table class="tbl_std">
	<thead class="tbl_std">
		<tr>
			<td colspan=<?=count($d[1])?>><?=$d[0]?></td>
		</tr>
	</thead>
	<tbody>
		<?php for ($i = 1; $i < count($d); $i++) { $row = $d[$i]; ?>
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

<?php include 'footer.php' ?>
