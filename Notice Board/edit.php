<?php 

session_start();

if (isset($_SESSION['id']) && isset($_SESSION['user_name'])) {

 ?>
<?php 
	$id = $_GET['id'];
	// echo $id;

	$db = mysqli_connect("localhost", "root", "", "notice");
	
	$sql = "SELECT * FROM notices WHERE id=$id";
	$result = mysqli_query($db, $sql);
	$row = mysqli_fetch_assoc($result);
	
	$notice_topic = $row['notice_topic'];
	$image = $row['image'];
	$date = $row['date'];
	// print_r($row);
	// echo $notice_topic;
	// echo "<br>";
	// echo "<img src='image/".$row['image']."' width='1000px' height='700px'>";
 ?>
 <?php
 	$date = date('Y-m-d');
 ?>
<!DOCTYPE html>
<html>
<head>
	<title>File Upload</title>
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
			Update your notice here
		</h1>
		<div class="col-lg-8 m-auto d-block">
			<form action="edit-php.php" method="post" enctype="multipart/form-data">
				<div class="form-group">
					<input type="hidden" name="id" value="<?php echo $id; ?>">
					<input type="hidden" name="date" value="<?php echo $date; ?>">
					<label for="ntopic"> Notice Topic: </label>
					<input type="text" name="notice_topic" id="ntopic" class="form-control">
				</div>
				<div class="form-group">
					<label for="file"> Notice Image: </label>
					<input type="file" name="image" id="file" class="form-control">
				</div>
				<input type="submit" name="submit" value="Update" class="btn btn-success">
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