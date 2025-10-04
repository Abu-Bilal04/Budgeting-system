<?php

$dbcon = mysqli_connect("localhost","root","") or die("Could not connect database");
mysqli_select_db($dbcon,"budget") or die("Could not select database");
?>