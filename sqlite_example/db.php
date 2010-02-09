<?php
	// open the connection
	$handle = new PDO('sqlite:mydb') or die("Could not open database"); 

	$sql = "INSERT INTO User(name, password, userID) VALUES ('bill', 'secret', 33)";
	$count = $handle->exec($sql);

	$sql = "SELECT * from User";
	foreach ($handle->query($sql) as $row)
	{
		print 'ID = ' . $row['userID'] . ', User = ' . $row['name'] . ', password = ' . $row['password'] . '<br/>';
	}

	$sql = "SELECT * from Post";
	foreach ($handle->query($sql) as $row)
	{
		print 'ID = ' . $row['content'] . ', Author = ' . $row['author'] . '<br/>';
	}


	// close the connection
	$handle = null;
?>
