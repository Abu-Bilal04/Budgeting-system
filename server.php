<?php 
include 'db_connection.php';
$errors = array();
if (isset($_POST['login'])) {
	$uname = $_POST['uname'];
	$pword = $_POST['pword'];
	if (empty($uname)) {
         array_push($errors, "<div class='alert alert-warning fade in'> <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Username is required</div> "); 
       }
    if (empty($pword)) {
         array_push($errors, "<div class='alert alert-warning fade in'> <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Password is required</div> "); 
       }
    if (empty($errors)) {
    	$sql = "SELECT * FROM admin WHERE uname = '$uname' AND pword = '$pword' ";
    	$run = mysqli_query($dbcon,$sql);
    	if (mysqli_num_rows($run)) {
    		header('Location: admin/index.php');
    	}
    	else{
    		 array_push($errors, "<div class='alert alert-warning fade in'> <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Wrong Login Details</div> "); 
    	}
    }
}

if (isset($_POST['create'])) {
	
	$income = $_POST['income'];
	$income_est = $_POST['income_est'];
	$income_per = $_POST['income_per'];
	$estimated = $_POST['estimated'];
	$expenditure = $_POST['expenditure'];
	$pre_estimated = $_POST['pre_estimated'];
	$exp_performance = $_POST['exp_performance'];
	$exp_estimate = $_POST['exp_estimate'];
	$yb = $_POST['byear'];

	$incomes=implode(', ', $income);
	$income_ests=implode(', ', $income_est);
	$income_pers=implode(', ', $income_per);
	$estimateds=implode(', ', $estimated);
	$expenditures=implode(', ', $expenditure);
	$pre_estimateds=implode(', ', $pre_estimated);
	$exp_performances=implode(', ', $exp_performance);
	$exp_estimates=implode(', ', $exp_estimate);

	$budget = "INSERT INTO budget (income,pre_estimate,pre_performance,year_estimate,expenditure,exp_estimate,exp_performance,estimated_exp,budget_year) VALUES ('$incomes','$income_ests','$income_pers','$estimateds','$expenditures','$pre_estimateds','$exp_performances','$exp_estimates','$yb')";
	if (mysqli_query($dbcon,$budget)) {
	 		 array_push($errors, "<div class='alert alert-info fade in'> <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Budget Created Successfully</div> "); 
	 }
	 else{
	 	array_push($errors, "<div class='alert alert-warning fade in'> <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Budget not Created Successfully</div> "); 
	 } 
}

if (isset($_POST['add_year'])) {
	$bud_year = $_POST['bud_year'];

	if (empty($bud_year)) {
			array_push($errors, "<div class='alert alert-warning fade in'> <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Please Enter Budget Year</div> "); 
		}	
	if (empty($errors)) {
		$year = "INSERT INTO year_budget (budget_year) VALUES ('$bud_year')";
		if (mysqli_query($dbcon,$year)) {
			array_push($errors, "<div class='alert alert-warning fade in'> <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Budget Year Added Successfully</div> "); 
		}else{
			array_push($errors, "<div class='alert alert-warning fade in'> <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Error while adding Budget Year</div> "); 
		}
	}
}
if (isset($_POST['soic'])) {
	$soi = $_POST['soi'];

	if (empty($soi)) {
			array_push($errors, "<div class='alert alert-warning fade in'> <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Please Enter Source of Income</div> "); 
		}	
	if (empty($errors)) {
		$year = "INSERT INTO income_source (income) VALUES ('$soi')";
		if (mysqli_query($dbcon,$year)) {
			array_push($errors, "<div class='alert alert-warning fade in'> <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Source of Income Added Successfully</div> "); 
		}else{
			array_push($errors, "<div class='alert alert-warning fade in'> <a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>Error while adding Source of Income</div> "); 
		}
	}
}


?>