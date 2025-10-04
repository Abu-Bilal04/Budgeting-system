<?php

include '../db_connection.php';

if(isset($_GET['budget_year'])){
	$sql = "DELETE FROM budget WHERE budget_year = '".$_GET['budget_year']."'";
	if (mysqli_query($dbcon,$sql)) {
		echo "<script>alert('Deleted Successfully!')</script>";
		echo "<script>window.open('view_budget.php','_self')</script>";
	}else{
		echo "<script>alert('Not Deleted Successfully!')</script>";
		echo "<script>window.open('view_budget.php','_self')</script>";
	}
}

?>