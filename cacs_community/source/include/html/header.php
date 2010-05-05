<?php
/**
 * This is the default included header part of each page. This page sets up the document type,
 * references the main CSS file, sets up the status bar and the navigation bar.
 * @author Mark McKelvy
 * @date Mar 4, 2010
 * @package core
 * @require dbinfo $db This is the database handle.
 * @require string $page_title This is the title of the current page. This must be set.
 * @require string $site_title This is the title of the site to display prominently on the page. This
 * 	must be set.
 * @require array navigation This is returned from the navigation($db) method, which contains
 * 	list($navtitle, $links). $links is itself an array of hrefs.
 */
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title><?=$page_title?></title>
        <link href="<?=ROOT_CSS?>style.css" rel="stylesheet" type="text/css" />

<!-- IE hover fix -->
<!--[if IE]>
<style type="text/css" media="screen">
body {
behavior: url(csshover.htc);
font-size: 100%;
}

div.status-bar ul li {width: 100%;}
div.status-bar ul li a {height: 1%;}

</style>
<![endif]-->


    </head>

    <body>
        <div class="container">
            <div class="header-container">
                <div class="site-header"><?=$site_title?></div>
                <div class="status-bar">
                    <? $nav = menu($db); ?>
                    <ul>
                        <? foreach($nav[0] as $key => $value) {
                            if(is_array($value)) {
                                reset($value);
                                $first_val = key($value);?>
                        <li><a href="<?=$value[$first_val]?>"><?=$first_val?></a>
                                    <? unset($value[$first_val]); ?>
                            <ul>
                                        <? foreach($value as $inner_key => $inner_value) { ?>
                                <li><a href="<?=$inner_value?>"><?=$inner_key?></a></li>
                                        <? } ?>
                            </ul>
                        </li>
                            <?
                            }
                            else {
                                ?>
                        <li><a href="<?=$value?>"><?=$key?></a></li>
                            <?  }
                        } ?>
                        <? foreach($nav[1] as $key => $value) { ?>
                        <li><a href="<?=$value?>" class="user-link"><?=$key?></a></li>
                        <? } ?>
                    </ul>
                </div>
            </div>
            <div class="body-container">

                <!-- END HEADER -->
