<?php

$url = 'http://search.msn.com/results.aspx?q=site%3Afroogle.com';
$data = file_get_contents($url);

#   echo htmlentities($data);

$regex = '/>\d.+ of (.+?) results/';
preg_match($regex,$data,$match);
var_dump($match);
echo $match[1];
?>
