<?php 
/**
 * Contains footer code belonging at the end of the page.
 *
 * @author Mark McKelvy
 * @date Feb 11, 2010
 * @require string $script_name The name of the logic script including this file.
 * Set in site wide common.php
 * @package core
 */
?>

<!-- FOOTER -->
</div><!-- End body-container -->
<div class="footer-container">
<div class="site-footer">

<a href="mailto:kevin.suir@example.com,kyle.nunez@example.com,charles.ledoux@example.com,jmm0468@louisiana.edu" id="mail-link">
© 2010 CMPS 553 TEAM A
</a>
<form action='source.php' method="GET" id="source-form">
<input type=hidden name=file value="<?=$script_name?>">
<input type=submit value="View Source">

</form>
</div> <!-- End site-footer -->
</div> <!-- End footer-container -->
</div> <!-- End container -->
</body>
</html>