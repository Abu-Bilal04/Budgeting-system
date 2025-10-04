<?php include 'server.php';  ?>
<!DOCTYPE html>
<html>
<head>
	<title>BUDEGTING SYSTEM</title>
	<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<script type="text/javascript" src="jquery/jquery.min.js"></script>
	<script type="text/javascript" src="bootstrap/js/bootstrap.min.js"></script>
	<style type="text/css">
		body{
			background-image: url('img/gadgets.jpg');
			background-size: cover;
		}
	</style>
</head>
<body>
	<section id="login">
		<center><img src="img/nilestu.png"></center>
		<h4>BUDGETING SYSTEM</h4>
		<?php include 'errors.php'; ?>
		<form action="index.php" method="POST">
			<label>Username</label>
			<input type="text" name="uname" placeholder="Enter Username" class="form-control"><br>
			<label>Password</label>
			<input type="password" name="pword" placeholder="Enter Password" class="form-control"><br>
			<button class="btn btn-warning btn-sm" name="login"><span class="glyphicon glyphicon-log-in"></span> LOGIN</button>
		</form>
	</section>
</body>
</html>