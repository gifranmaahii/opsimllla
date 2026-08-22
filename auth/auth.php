<?php 
	session_start();
	//Check login status
	if (isset($_SESSION['status'])) {
		$role = strtolower($_SESSION['role'] ?? '');
		if ($role === 'admin') {
			header("location: /views/admin/home.php?page=home");
		} else {
			$division = strtolower($_SESSION['division'] ?? '');
			header("location: /views/user/{$division}/home.php?page=home");
		}
		exit;
	}
?>

