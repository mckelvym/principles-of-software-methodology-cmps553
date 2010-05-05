<?php
/**
 * This page is for displaying the registration status to the user, either success or failure.
 * @author Mark McKelvy
 * @date Mar 4, 2010
 * @package registration
 * @require string $register_status This is the heading text to display to the user, such as "Error"
 * 	or "Success"
 * @require string $page_body This is the body text to the display to the user such as further 
 * 	instructions on what will happen.
 */ 
?>
<?php include_once('header.php'); ?>
<h1><?=$register_status?></h1>
<p><?=$page_body?></p>
<?php include_once('footer.php'); ?>