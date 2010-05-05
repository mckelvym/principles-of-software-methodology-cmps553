<?php
// Logout processing page
include_once ("include/common.php");
logout ($db);
redirect("index.php");
?>