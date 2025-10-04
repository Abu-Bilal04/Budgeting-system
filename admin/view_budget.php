<?php include '../db_connection.php';  ?>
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
					<h4>SELECT THE BUDGET YEAR TO VIEW</h4>
					<br><br>
					<?php
 						
 						$sql = "SELECT budget_year FROM budget";
 						$run = mysqli_query($dbcon,$sql);
 						while ($row=mysqli_fetch_assoc($run)) {
 							echo "

 								<center><a href='view.php?budget_year=".$row['budget_year']."'><button class='btn btn-warning btn-lg' style='width: 70%'><i class='glyphicon glyphicon-eye-open'></i> ".$row['budget_year']."</button></a>
 								<a href='delete_byear.php?budget_year=".$row['budget_year']."'><button class='btn btn-danger btn-lg' style='width: '><i class='glyphicon glyphicon-trash'></i> </button><a></center><br><br>

 							";
 						}

					 ?>

					</div>
				</div>
			</div>
		</div>
	</section>

</body>
</html>