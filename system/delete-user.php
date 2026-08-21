<?php 
	session_start();
	include "../config/conn.php";

	$user_id = $_GET['id'];

	
	try {
		//set the PDD error ode to exception
		$dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$row = ("DELETE FROM user WHERE user_id='$user_id'");
	//use exec() because no results are returned
		$dbconnect->exec($row);
		echo "New record created succesfully";
		header("location:../views/admin/user.php?page=1A");
	}	catch(PDDException $e) {
		echo $row . "<br>" . $e->getMessage();
	}
	
	$dbconnect = null;
	?>