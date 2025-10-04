<?php

include '../db_connection.php';

if(isset($_GET['id'])){
	$sql = "DELETE FROM income_source WHERE id = '".$_GET['id']."'";
	if (mysqli_query($dbcon,$sql)) {
		echo "<script>alert('Deleted Successfully!')</script>";
		echo "<script>window.open('soi.php','_self')</script>";
	}else{
		echo "<script>alert('Not Deleted Successfully!')</script>";
		echo "<script>window.open('soi.php','_self')</script>";
	}
}

?>