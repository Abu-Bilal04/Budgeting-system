<?php include '../db_connection.php'; include '../server.php';  ?>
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
						<li><a href="settings.php"><span class="glyphicon glyphicon-cog"></span> YEAR MANAGEMENT</a></li>
						<li><a href="soi.php"><span class="glyphicon glyphicon-cog"></span>  SOURCE OF INCOME</a></li>
						<li><a href="../index.php"><span class="glyphicon glyphicon-log-out"></span> LOGOUT</a></li>
					</ul>
				</div>
				<div class="col-md-10" id="year">
					<h3 align="center">ADD BUDGET YEAR</h3>
					<br>
					<div class="col-md-2">
						
					</div>
					<div class="col-md-8">
						<br>
					<?php include '../errors.php'; ?>
					<br>
						<form action="settings.php" method="POST">
						<label>Add Budget Year</label>
						<input type="text" name="bud_year" placeholder="Enter Budget Year" class="form-control"><br>
						<button name="add_year" class="btn btn-warning"><i class="glyphicon glyphicon-plus-sign"></i> ADD</button>
					</form>

					<br><br>
					<h3 align="center">AVAILABLE BUDGET YEAR</h3>
					<br><br>        
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Year</th>
        <th>Action</th>
      </tr>
    </thead>
  


    						<?php

    						$sql = "SELECT * FROM year_budget";
    						$run = mysqli_query($dbcon,$sql);
    						if (mysqli_num_rows($run)>0) {
    							while ($row=mysqli_fetch_assoc($run)) {
    								echo "
    									  <tbody>
      <tr>
        <td>".$row['id']."</td>
        <td>".$row['budget_year']."</td>
        <td><a href='delete_year.php?id=".$row['id']."'><button class='btn btn-danger btn-sm'><i class='glyphicon glyphicon-trash'></i> Delete</button></a></td>
      </tr>

    </tbody>

    								";
    							}
    						}else{
    							echo "<h3 align='center'>NO RECORDS FOUND</h3>";
    						}

    						?>

  </table>


					</div>
					<div class="col-md-2">
						
					</div>
				</div>
			</div>
		</div>
	</section>

</body>
</html>