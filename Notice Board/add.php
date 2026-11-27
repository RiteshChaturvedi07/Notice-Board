<?php 

session_start();

if (isset($_SESSION['id']) && isset($_SESSION['user_name'])) {

 ?>
 <?php
 	$date=date('Y-m-d');
 ?>

<!DOCTYPE html>

<html>

<head>

    <title>HOME</title>
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>

<!-- Popper JS -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>

     
     <div class="container">
		<h1 class="text-white bg-dark text-center">
			Hello, <?php echo $_SESSION['user_name']; ?> Upload Your Notice Here
		</h1>
		<div class="col-lg-8 m-auto d-block">
			<form action="add-php.php" method="post" enctype="multipart/form-data">
				<input type="hidden" name="date" value="<?php echo $date; ?>">
				<div class="form-group">
					<label for="ntopic"> Notice Topic: </label>
					<input type="text" name="notice_topic" id="ntopic" class="form-control">
				</div>
				<div class="form-group">
					<label for="file"> Notice Image: </label>
					<input type="file" name="image" id="file" class="form-control">
				</div>
				<input type="submit" name="submit" value="Submit" class="btn btn-success">
				<button type="button" class="btn btn-outline-primary"><a href="logout.php">Logout</a></button>
			</form>
		</div>
	</div>

</body>

</html>

<?php 

}else{

     header("Location: index.php");

     exit();

}

 ?>