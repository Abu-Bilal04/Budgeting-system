<?php include '../db_connection.php'; 


$budget_year = $_GET['budget_year'];
$preyear = "SELECT * FROM budget ORDER BY id DESC LIMIT 2";
$preyear_sql = mysqli_query($dbcon,$preyear);
$num = mysqli_num_rows($preyear_sql);
while ($prerow = mysqli_fetch_assoc($preyear_sql)) {
	if ($prerow == $budget_year) {
		$pryb == "";
	}else{
		$pryb = $prerow['budget_year'];
	}
}

 ?>
<!DOCTYPE html>
<html>
<head>
	<title> BUDEGTING SYSTEM</title>
	<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="../css/style.css">
	<script type="text/javascript" src="../jquery/jquery.min.js"></script>
	<script type="text/javascript" src="../bootstrap/js/bootstrap.min.js"></script>
</head>
<body>
	<section id="header">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-1">
					<center><img src="../img/nilestu.png"></center>
				</div>
				<div class="col-md-11">
					<h3> BUDGETING SYSTEM</h3>
					<h5>Treasury Department </h5>
				</div>
			</div>
		</div>
	</section>
	<section id="main">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-2" id="side">
					<ul>
						<li><a href="index.php"><span class="glyphicon glyphicon-dashboard"></span> DASHBOARD</a></li>
						<li><a href="propose.php"><span class="glyphicon glyphicon-book"></span> PROPOSE BUDGET</a></li>
						<li><a href="view_budget.php"><span class="glyphicon glyphicon-eye-open"></span> VIEW BUDGET</a></li>
						<li><a href="analysis.php"><span class="glyphicon glyphicon-bookmark"></span> BUDGET ANALYSIS</a></li>
						<li><a href="settings.php"><span class="glyphicon glyphicon-cog"></span>  YEAR MANAGEMENT</a></li>
						<li><a href="soi.php"><span class="glyphicon glyphicon-cog"></span>  SOURCE OF INCOME</a></li>
						<li><a href="../index.php"><span class="glyphicon glyphicon-log-out"></span> LOGOUT</a></li>
					</ul>
				</div>
				<div class="col-md-10" id="intro">
					<h4>BUDGET INCOME FOR <?php echo $budget_year; ?></h4>
					<br><br>
					<div class='panel-body'>
                         <div class='table-responsive table-bordered'>
							<table class='table table-striped'>
					<tr>
						<td style="padding: 20px !important;font-size: 20px"><b>SOURCE OF INCOME</b></td>
						<td style="padding: 20px !important;font-size: 20px"><b><?php echo $pryb; ?> ESTIMATE</b></td>
						<td style="padding: 20px !important;font-size: 20px"><b><?php echo $pryb; ?> PERFORMANCE</b></td>
						<td style="padding: 20px !important;font-size: 20px"><b><?php echo $budget_year; ?> ESTIMATED</b></td>
				
					</tr>
					<?php
 						
 						

 						$sql = "SELECT * FROM budget WHERE budget_year = '$budget_year' ";
 						$run = mysqli_query($dbcon,$sql);
 						while ($rows=mysqli_fetch_assoc($run)) {


							//course code
								$income = $rows['income'];
							$incomec = explode(', ',$income);

							//course enroll
							$pre_estimate = $rows['pre_estimate'];
							$pre_estimatec = explode(', ',$pre_estimate);

							//carry over

							$pre_performance = $rows['pre_performance'];
							$pre_performancec = explode(', ',$pre_performance);

							//credit unit

							$year_estimate = $rows['year_estimate'];
							$year_estimatec = explode(', ',$year_estimate);

							$all = array($incomec);
							$all2 = array($pre_estimatec);
							$all3 = array($pre_performancec);
							$all4 = array($year_estimatec);
							$count = count($incomec);

							
							
							for ($i=0; $i < 1 ; $i++) { 
							for ($j=0; $j < $count ; $j++) { 
						 ?>
						 	<tr>
						
						<td style="padding: 20px !important;font-size: 20px;font-weight: 600">
							<?php
						echo $all[$i][$j];

							 ?>
								
							</td>
						<td style="padding: 20px !important;font-size: 20px">
							<?php 

							echo $all2[$i][$j];
							

							 ?>

						</td>
						<td style="padding: 20px !important;font-size: 20px">
							<?php
							
							echo $all3[$i][$j];
							

							 ?></td>
						<td style="padding: 20px !important;font-size: 20px">
							<?php 
							
							echo $all4[$i][$j];
							
						?></td>
						
						
					</tr>
					<?php } } }  ?>
				</table>
				

					</div>
				</div>




				<h4>EXPENDITURE FOR <?php echo $budget_year; ?></h4>
					<br><br>
					<div class='panel-body'>
                         <div class='table-responsive table-bordered'>
							<table class='table table-striped'>
					<tr>
						<td style="padding: 20px !important;font-size: 20px"><b>EXPENDITURE</b></td>
						<td style="padding: 20px !important;font-size: 20px"><b><?php echo $pryb; ?> ESTIMATE</b></td>
						<td style="padding: 20px !important;font-size: 20px"><b><?php echo $pryb; ?> PERFORMANCE</b></td>
						<td style="padding: 20px !important;font-size: 20px"><b><?php echo $budget_year; ?> ESTIMATED</b></td>
				
					</tr>
					<?php
 						
 						

 						$sql = "SELECT * FROM budget WHERE budget_year = '$budget_year' ";
 						$run = mysqli_query($dbcon,$sql);
 						while ($rows=mysqli_fetch_assoc($run)) {


							//course code
								$expenditure = $rows['expenditure'];
							$expenditurec = explode(', ',$expenditure);

							//course enroll
							$exp_estimate = $rows['exp_estimate'];
							$exp_estimatec = explode(', ',$exp_estimate);

							//carry over

							$exp_performance = $rows['exp_performance'];
							$exp_performancec = explode(', ',$exp_performance);

							//credit unit

							$estimated_exp = $rows['estimated_exp'];
							$estimated_expc = explode(', ',$estimated_exp);

							$alle = array($expenditurec);
							$all2e = array($exp_estimatec);
							$all3e = array($exp_performancec);
							$all4e = array($estimated_expc);
							$counte = count($expenditurec);


							
							for ($ie=0; $ie < 1 ; $ie++) { 
							for ($je=0; $je < $count ; $je++) { 
						 ?>
						 	<tr>
						
						<td style="padding: 20px !important;font-size: 20px;font-weight: 600">
							<?php
						echo $alle[$ie][$je];

							 ?>
								
							</td>
						<td style="padding: 20px !important;font-size: 20px">
							<?php 

							echo $all2e[$ie][$je];
							

							 ?>

						</td>
						<td style="padding: 20px !important;font-size: 20px">
							<?php
							
							echo $all3e[$ie][$je];
							

							 ?></td>
						<td style="padding: 20px !important;font-size: 20px">
							<?php 
							
							echo $all4e[$ie][$je];
							
						?></td>
						
						
					</tr>
					<?php } } } 

						

					 ?>

				</table>
				

					</div>
				</div>

				<center><table border="1" width="50%" >
					<tr>
						<td style="padding: 20px;font-size: 20px;font-weight: 600;color: green">Total Income: </td>
						<td style="padding: 20px;font-size: 20px;font-weight: 600;color: green">
							<?php 

								$sql1 = "SELECT * FROM budget WHERE budget_year = '$budget_year' ";
 						$run1 = mysqli_query($dbcon,$sql1);
 						while ($rows=mysqli_fetch_assoc($run1)) {


							//course code
								$tot = $rows['year_estimate'];
							$totc = explode(', ',$tot);
							$total = array($totc);
							echo array_sum($totc);
							
						}


						 ?> 
						</td>
					</tr>
					<tr>
						<td style="padding: 20px;font-size: 20px;font-weight: 600;color: green">Total Expenditure: </td>
						<td style="padding: 20px;font-size: 20px;font-weight: 600;color: green">
							
							<?php 

								$sql1e = "SELECT * FROM budget WHERE budget_year = '$budget_year' ";
 						$run1e = mysqli_query($dbcon,$sql1e);
 						while ($rowse=mysqli_fetch_assoc($run1e)) {


							//course code
								$tote = $rowse['estimated_exp'];
							$totce = explode(', ',$tote);
							$totale = array($totce);
							echo array_sum($totce);
							
						}
?>
						</td>
					</tr>
				</table></center>
<br><BR>
<center><button class="btn btn-default btn-lg" onclick="print()"><i class="glyphicon glyphicon-print"></i> PRINT</button></center>
<br><BR><BR><BR><BR><BR>
			</div>
		</div>
			</div>
		</div>
	</section>

</body>
</html>