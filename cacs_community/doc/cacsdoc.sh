#!/bin/bash
doc="/home/charles/public_html/cacs_community/doc/"
path="$doc/API"

svn rm $path 

$doc/phpdoc/phpdoc -c cacs

chmod -R 777 $path 

svn add $path

svn -m "Regenerated Documentation" ci $path

