<?php

include '../db_connection.php';

if(isset($_GET['id'])){
	$sql = "DELETE FROM year_budget WHERE id = '".$_GET['id']."'";
	if (mysqli_query($dbcon,$sql)) {
		echo "<script>alert('Deleted Successfully!')</script>";
		echo "<script>window.open('settings.php','_self')</script>";
	}else{
		echo "<script>alert('Not Deleted Successfully!')</script>";
		echo "<script>window.open('settings.php','_self')</script>";
	}
}

?>