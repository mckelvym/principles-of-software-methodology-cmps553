<pre>
<?php
$myFile = $_GET["name"];
if ($myFile == "") {
  echo "Please give filename using 'name' parameter";
 } else {
  if (!file_exists($myFile)) {
    echo "No file with name: " . htmlentities($myFile);
  } else if (filesize($myFile) == 0) {
    echo "File " . htmlentities($myFile) . " is empty";
  } else {
    $fh = fopen($myFile, 'r');
    $theData = fread($fh, filesize($myFile));
    fclose($fh);
#echo urlencode($theData);
    echo htmlentities($theData);
  }
 }

?>
</pre>
