
<pre>
<?php
$url = $_GET["url"];
if ($url == "") {
  echo "Please give filename using 'url' parameter";
 } else {
   $raw = file_get_contents($url);
   echo htmlentities($raw);

 }

?>

</pre>
