<?php 
include '../db_connection.php';
include '../server.php';  

$year = "SELECT * FROM year_budget ORDER BY id DESC LIMIT 1";
$year_sql = mysqli_query($dbcon,$year);
$row = mysqli_fetch_assoc($year_sql);
$yb = $row['budget_year'];

$preyear = "SELECT * FROM year_budget ORDER BY id DESC LIMIT 2";
$preyear_sql = mysqli_query($dbcon,$preyear);
$num = mysqli_num_rows($preyear_sql);
while ($prerow = mysqli_fetch_array($preyear_sql)) {
	if ($prerow == $yb) {
		$pryb == "";
	}else{
		$pryb = $prerow['budget_year'];
	}
}
?>



<!DOCTYPE html>
<html>
<head>
	<title> BUDEGTING SYSTEM <?php echo $pryb; ?></title>
	<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="../css/style.css">
	<script type="text/javascript" src="../jquery/jquery.min.js"></script>
	<script type="text/javascript" src="../bootstrap/js/bootstrap.min.js"></script>
	<style type="text/css">
		td{
			padding: 10px;
			font-weight: 600;

		}
		button{
			padding: 20px !important;
			width: 50%;
		}
	</style>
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
				<div class="col-md-10">
					<div class="propose">
					<h3>NIGERIAN INSTITUTE OF LEATHER AND SCIENCE TECHNOLOGY<br> SAMARU, ZARIA</h3>
					<h4>SECTION A: BUDGET INCOME FOR  <?php echo $yb; ?></h4> 
					<br>

					<?php include '../errors.php'; ?>
					<br>
						<form action="propose.php" method="POST">


							<?php

						$course = "SELECT * FROM budget WHERE budget_year = '$pryb'";
						$course_run = mysqli_query($dbcon,$course);
						while ($rows=mysqli_fetch_assoc($course_run)) {


							//course code
								$pre_est = $rows['estimated_exp'];
							$pre_estc = explode(', ',$pre_est);

							//course enroll
							$pre_per = $rows['pre_performance'];
							$pre_perc = explode(', ',$pre_per);

							//carry over

							$exp_est = $rows['exp_estimate'];
							$exp_estc = explode(', ',$exp_est);

							//credit unit

							$exp_per = $rows['exp_performance'];
							$exp_perc = explode(', ',$exp_per);

							$all = array($pre_estc);
							$all2 = array($pre_perc);
							$all3 = array($exp_estc);
							$all4 = array($exp_perc);
							$count = count($pre_estc);
							}
							
						 ?>

							<!--- COMPLETE DEFAULT INCOME SECTION -->
							<input type="hidden" name="byear" value="<?php echo $yb; ?>">
						<div class="form-group">
							<div class="col-md-3">
								<label>Source of Income</label>
								<input type="text" name="income[]" class="form-control" readonly value="GOVERNMENT">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $pryb; ?> Estimated</label>
								<input type="text" name="income_est[]" class="form-control" readonly value="<?php print_r($all[0][0]); ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label>Performance</label>
								<input type="text" name="income_per[]" class="form-control" readonly value="<?php print_r($all2[0][0]); ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $yb; ?> Estimated</label>
								<input type="text" name="estimated[]" class="form-control" placeholder="Enter Estimate for <?php echo $yb; ?>" required>
							</div>
						</div>

					<!--- END OF DEFAULT INCOME SECTION -->

						<!--- COMPLETE DEFAULT INCOME SECTION -->

						<div class="form-group">
							<div class="col-md-3">
								<label>Source of Income</label>
								<input type="text" name="income[]" class="form-control" readonly value="FOOTWEAR PRODUCTION">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $pryb; ?> Estimated</label>
								<input type="text" name="income_est[]" class="form-control" readonly value="<?php print_r($all[0][1]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label>Performance</label>
								<input type="text" name="income_per[]" class="form-control" readonly value="<?php print_r($all2[0][1]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $yb; ?> Estimated</label>
								<input type="text" name="estimated[]" class="form-control" placeholder="Enter Estimate for <?php echo $yb; ?>" required>
							</div>
						</div>

					<!--- END OF DEFAULT INCOME SECTION -->


					<!--- COMPLETE DEFAULT INCOME SECTION -->

						<div class="form-group">
							<div class="col-md-3">
								<label>Source of Income</label>
								<input type="text" name="income[]" class="form-control" readonly value="LEATHER PRODUCTION">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $pryb; ?> Estimated</label>
								<input type="text" name="income_est[]" class="form-control" readonly value="<?php print_r($all[0][2]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label>Performance</label>
								<input type="text" name="income_per[]" class="form-control" readonly value="<?php print_r($all2[0][2]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $yb; ?> Estimated</label>
								<input type="text" name="estimated[]" class="form-control" placeholder="Enter Estimate for <?php echo $yb; ?>" required>
							</div>
						</div>

					<!--- END OF DEFAULT INCOME SECTION -->

						<!--- COMPLETE DEFAULT INCOME SECTION -->

						<div class="form-group">
							<div class="col-md-3">
								<label>Source of Income</label>
								<input type="text" name="income[]" class="form-control" readonly value="OTHERS">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $pryb; ?> Estimated</label>
								<input type="text" name="income_est[]" class="form-control" readonly value="<?php print_r($all[0][3]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label>Performance</label>
								<input type="text" name="income_per[]" class="form-control" readonly value="<?php print_r($all2[0][3]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $yb; ?> Estimated</label>
								<input type="text" name="estimated[]" class="form-control" placeholder="Enter Estimate for <?php echo $yb; ?>" required>
							</div>
						</div>

					<!--- END OF DEFAULT INCOME SECTION -->



<div style="clear: both;"></div>
						
						<h4>SECTION B: BUDGET EXPENDITURE FOR <?php echo $yb; ?></h4>
					<br><br>






					<!--- COMPLETE DEFAULT INCOME SECTION -->

						<div class="form-group">
							<div class="col-md-3">
								<label>Expenditure</label>
								<input type="text" name="expenditure[]" class="form-control" readonly value="RENOVATION">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $pryb; ?> Estimated</label>
								<input type="text" name="pre_estimated[]" class="form-control" readonly value="<?php print_r($all3[0][0]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label>Performance</label>
								<input type="text" name="exp_performance[]" class="form-control" readonly value="<?php print_r($all4[0][0]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $yb; ?> Estimated</label>
								<input type="text" name="exp_estimate[]" class="form-control" placeholder="Enter Estimate for <?php echo $yb; ?>" required>
							</div>
						</div>

					<!--- END OF DEFAULT INCOME SECTION -->

					<!--- COMPLETE DEFAULT INCOME SECTION -->

						<div class="form-group">
							<div class="col-md-3">
								<label>Expenditure</label>
								<input type="text" name="expenditure[]" class="form-control" readonly value="SALARY">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $pryb; ?> Estimated</label>
								<input type="text" name="pre_estimated[]" class="form-control" readonly value="<?php print_r($all3[0][1]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label>Performance</label>
								<input type="text" name="exp_performance[]" class="form-control" readonly value="<?php print_r($all4[0][1]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $yb; ?> Estimated</label>
								<input type="text" name="exp_estimate[]" class="form-control" placeholder="Enter Estimate for <?php echo $yb; ?>" required>
							</div>
						</div>

					<!--- END OF DEFAULT INCOME SECTION -->


					<!--- COMPLETE DEFAULT INCOME SECTION -->

						<div class="form-group">
							<div class="col-md-3">
								<label>Expenditure</label>
								<input type="text" name="expenditure[]" class="form-control" readonly value="RENOVATION">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $pryb; ?> Estimated</label>
								<input type="text" name="pre_estimated[]" class="form-control" readonly value="<?php print_r($all3[0][2]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label>Performance</label>
								<input type="text" name="exp_performance[]" class="form-control" readonly value="<?php print_r($all4[0][2]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $yb; ?> Estimated</label>
								<input type="text" name="exp_estimate[]" class="form-control" placeholder="Enter Estimate for <?php echo $yb; ?>" required>
							</div>
						</div>

					<!--- END OF DEFAULT INCOME SECTION -->

					<!--- COMPLETE DEFAULT INCOME SECTION -->

						<div class="form-group">
							<div class="col-md-3">
								<label>Expenditure</label>
								<input type="text" name="expenditure[]" class="form-control" readonly value="RENOVATION">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $pryb; ?> Estimated</label>
								<input type="text" name="pre_estimated[]" class="form-control" readonly value="<?php print_r($all3[0][3]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label>Performance</label>
								<input type="text" name="exp_performance[]" class="form-control" readonly value="<?php print_r($all4[0][3]) ?>">
							</div>
						</div>

						<div class="form-group">
							<div class="col-md-3">
								<label><?php echo $yb; ?> Estimated</label>
								<input type="text" name="exp_estimate[]" class="form-control" placeholder="Enter Estimate for <?php echo $yb; ?>" required>
							</div>
						</div>

					<!--- END OF DEFAULT INCOME SECTION -->
								<br><br><bR><br><br><br><bR><br><br><br><bR><br><br><br><bR><br><br><br><br>
						
					<br><br>
					<div class="form-group">
							<div class="col-md-12">
						
							<center><table border="0" width="50%" >
							<tr>
								<td align="center"><img src="../img/sign.jpg" style="width: 15%"><br>TREASURER</td>
								
							</tr>

											
						</table></center>
					</div>
				</div>

						<div class="form-group">
							<div class="col-md-12">
								<br><br>
								<center><button class="btn btn-warning" name="create">CREATE BUDGET</button></center>
								<br><br>
								<br><br>
							</div>
						</div>


					</form>	
<br><br>

				
					
<br><br>

				</div>
			</div>
			</div>
		</div>
	</section>
<script src="../jquery/script.js"></script>
</body>
</html>