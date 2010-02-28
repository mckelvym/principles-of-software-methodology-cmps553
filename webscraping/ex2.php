<?php

$url = $_GET["url"];
$show = $_GET["show"];

if ($url == "") {
  echo "Please give filename using 'url' parameter";
 } else {
   $raw = file_get_contents($url);

   if ($show == 1) {
     echo "Show html";
     echo htmlentities($raw);
   } else if ($show == 2) {
     echo "Display page";
       echo $raw;
   }

$regex = '/<title>(.+?)<\/title>/';
preg_match($regex,$raw,$match);
var_dump($match);
echo $match[1];
 }
?>
