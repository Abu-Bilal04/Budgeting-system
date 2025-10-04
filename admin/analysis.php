<?php 
include '../db_connection.php';  
?>
<!DOCTYPE html>
<html>
<head>
	<title>BUDGETING SYSTEM</title>
	<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="../css/style.css">
	<link rel="stylesheet" href="dist/compact-chart.css">
	<script type="text/javascript" src="../jquery/jquery.min.js"></script>
	<script type="text/javascript" src="../bootstrap/js/bootstrap.min.js"></script>
	<script src="dist/compact-chart.umd.js"></script>
</head>
<style type="text/css">
	.text-center {
		text-align: center;
	}
	.button {
		border-radius: 4px;
		color: white;
		background: #00A1DF;
		padding: 0.25rem 0.75rem;
		text-decoration: none;
		margin: 0px 0.25rem;
	}
	.flex-grid {
		display: flex;
		flex-flow: row wrap;
		justify-content: space-between;
		margin-top: 48px;
	}
	.chart-elem {
		flex: 1;
		margin: 20px;
		height: 300px;
		min-width: 400px;
	}
</style>
<body>
	<section id="header">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-1">
					<center><img src="../img/nilestu.png"></center>
				</div>
				<div class="col-md-11">
					<h3>BUDGETING SYSTEM</h3>
					<h5>Treasury Department</h5>
					<a href="index.php" style="color: #fff"><span class="glyphicon glyphicon-chevron-left"></span> Home</a>
				</div>
			</div>
		</div>
	</section>

	<section id="main">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-12">
					<h2 align="center" style="background-color: #000;color: orange;padding: 10px;font-weight: 600">BUDGET ANALYSIS</h2>
					
					<center>
						<ul class="nav nav-tabs">
							<?php
							$sql = "SELECT * FROM year_budget";
							$run = mysqli_query($dbcon, $sql);
							$current_year = isset($_GET['year']) ? $_GET['year'] : '';

							if (mysqli_num_rows($run) > 0) {
								while ($row = mysqli_fetch_assoc($run)) {
									$year = $row['budget_year'];
									$active = ($year == $current_year) ? 'class="active"' : '';
									?>
									<li <?php echo $active; ?>>
										<a style="font-size: 18px;color: #000" href="other.php?year=<?php echo $year; ?>">
											<?php echo $year; ?> Analysis
										</a>
									</li>
									<?php
								}
							}
							?>
						</ul>
					</center>

					<?php if (isset($_GET['year'])) { ?>
						<h3 id="pie-charts" style="text-align: center;font-weight: 600;">
							INCOME ANALYSIS FOR <?php echo $_GET['year']; ?>
						</h3>
						<center>
							<div class="flex-grid" style="max-width: 1000px !important">
								<compact-chart data-chart="grouped-bar-chart" class="chart-elem" style="height: 100vh"></compact-chart>
							</div>
						</center>

						<br><br><br>
						<h3 id="pie-charts" style="text-align: center;font-weight: 600;">
							EXPENDITURE ANALYSIS FOR <?php echo $_GET['year']; ?>
						</h3>
						<center>
							<div class="flex-grid" style="max-width: 1000px !important">
								<compact-chart data-chart="stacked-bar-chart-percentage" class="chart-elem" style="height: 100vh"></compact-chart>
							</div>
						</center>
					<?php } else { ?>
						<h3 style="text-align: center; margin-top: 40px; color: gray;">
							Please select a year above to view budget analysis.
						</h3>
					<?php } ?>
				</div>
			</div>
		</div>
	</section>

	<script type="text/javascript">
		async function fetch_json(p) {
			let pr = fetch(p);
			const resp = await pr;
			if (!resp.ok) throw res.status;
			const res = await resp.json();
			return res;
		};

		const chart_defs = {
			"grouped-bar-chart": {
				type: "bar-chart",
				category_axis_column: 0,
				size: "large",
				title: { label: "Grouped vertical bar chart" },
				xaxis: { label: "x-axis" },
				yaxis: { range: "auto-0", label: "y-axis" },
				labels: { display: true },
				data: {
					"cols": [
						{ "name": "x-val" },
						{ "name": "PREVIOUS ESTIMATE" },
						{ "name": "PREVIOUS PERFORMANCE" },
						{ "name": "CURRENT ESTIMATE" }
					],
					"data": [
						<?php
						if (isset($_GET['year'])) {
							$sqlsgh = "SELECT * FROM budget WHERE budget_year = '" . $_GET['year'] . "' ";
							$runsgh = mysqli_query($dbcon, $sqlsgh);
							while ($rowsgh = mysqli_fetch_assoc($runsgh)) {
								$income = $rowsgh['income'];
								$incomec = explode(', ', $income);
								$year_estimatecegh = explode(', ', $rowsgh['pre_estimate']);
								$year_estimatecgh  = explode(', ', $rowsgh['pre_performance']);
								$pre_performancec  = explode(', ', $rowsgh['year_estimate']);

								$count = count($incomec);
								for ($j = 0; $j < $count; $j++) {
									?>
									["<?php echo $incomec[$j]; ?>", <?php echo $year_estimatecegh[$j]; ?>, <?php echo $year_estimatecgh[$j]; ?>, <?php echo $pre_performancec[$j]; ?>],
									<?php
								}
							}
						}
						?>
					]
				}
			},

			"stacked-bar-chart-percentage": {
				type: "bar-chart",
				stacked: true,
				percentage_values: true,
				category_axis_column: 0,
				title: { label: "Stacked vertical bar chart with percentage values" },
				labels: { display: true, label: "percentage" },
				data: {
					"cols": [
						{ "name": "x-val" },
						{ "name": "PREVIOUS ESTIMATE" },
						{ "name": "PREVIOUS PERFORMANCE" },
						{ "name": "CURRENT ESTIMATE" }
					],
					"data": [
						<?php
						if (isset($_GET['year'])) {
							$sqlsgh = "SELECT * FROM budget WHERE budget_year = '" . $_GET['year'] . "' ";
							$runsgh = mysqli_query($dbcon, $sqlsgh);
							while ($rowsgh = mysqli_fetch_assoc($runsgh)) {
								$income = $rowsgh['income'];
								$incomec = explode(', ', $income);
								$year_estimatecegh = explode(', ', $rowsgh['exp_estimate']);
								$year_estimatecgh  = explode(', ', $rowsgh['exp_performance']);
								$pre_performancec  = explode(', ', $rowsgh['estimated_exp']);

								$count = count($incomec);
								for ($j = 0; $j < $count; $j++) {
									?>
									["<?php echo $incomec[$j]; ?>", <?php echo $year_estimatecegh[$j]; ?>, <?php echo $year_estimatecgh[$j]; ?>, <?php echo $pre_performancec[$j]; ?>],
									<?php
								}
							}
						}
						?>
					]
				}
			}
		};

		document.querySelectorAll("[data-chart]").forEach(e => {
			const format = chart_defs[e.getAttribute("data-chart")];
			if (format) e.format = format;
		});
	</script>

	<br><br><br><br>
	<footer style="background-color: #000;padding: 10px;color: orange">
		<h3 align="center">&copy; BUDGETING SYSTEM</h3>
	</footer>
</body>
</html>
