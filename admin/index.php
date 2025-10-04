<?php 
include '../db_connection.php';  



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
					
					<div class="col-md-4">
						<div class="dash">
						<center><span class="glyphicon glyphicon-refresh" id="move"></span></center>
						<h4>TOTAL BUDGET:</h4>
						<center><img src="../img/business.png"></center>
						<h5>
							<?php 


					$sql1 = "SELECT * FROM budget";
 						$run1 = mysqli_query($dbcon,$sql1);
 						while ($rows=mysqli_fetch_assoc($run1)) {
							//course code
								$tot = $rows['year_estimate'].", ";
								$exp = explode(', ', $tot);

								$sum =  array_sum($exp).", ";
								echo $sum;
						}

						$sql2 = "SELECT * FROM budget";
 						$run2 = mysqli_query($dbcon,$sql2);
 						echo "<br>(";
 						while ($rows1=mysqli_fetch_assoc($run2)) {
							//course code
								$tot1 = $rows1['budget_year'].", ";
								
								echo $tot1;
								
								
						}
						echo ")";
						


						?>

						</h5>
						</div>
					</div>
					<div class="col-md-4">
						<div class="dash">
						<center><span class="glyphicon glyphicon-list-alt" id="move"></span></center>
						<h4>PROPOSED BUDGET:</h4>
						<center><img src="../img/business.png"></center>
						<h5>
							<?php 


					$sql1c = "SELECT * FROM budget ORDER BY id DESC LIMIT 1";
 						$run1c = mysqli_query($dbcon,$sql1c);
 						while ($rowsc=mysqli_fetch_assoc($run1c)) {
							//course code
								$totc = $rowsc['year_estimate'];
								$expc = explode(', ', $totc);

								$sumc =  array_sum($expc);
								echo $sumc;
						}

						?> (For Current Year)</h5>
					</div>
					</div>
					<div class="col-md-4">
						<div class="dash"> 
						<center><span class="glyphicon glyphicon-bookmark" id="move"></span></center>
						<h4>ACHIEVEMENT:</h4>
						<center><img src="../img/business.png"></center>
						<h5>45% (Budget For 2019)</h5>
					</div>
					</div>
				</div>
			</div>
		</div>
	</section>

</body>
</html>