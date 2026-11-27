<?php 
	$id = $_GET['id'];
	// echo $id;

	$db = mysqli_connect("localhost", "root", "", "notice");
	
	$sql = "SELECT * FROM notices WHERE id=$id";
	$result = mysqli_query($db, $sql);
	$row = mysqli_fetch_assoc($result);
	
	$notice_topic = $row['notice_topic'];
	$image = $row['image'];
	// print_r($row);
	// echo $notice_topic;
	// echo "<br>";
	// echo "<img src='image/".$row['image']."' width='1000px' height='700px'>";
 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<title>Notice View Page</title>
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
 		<h1 class="text-center text-white bg-dark"><?php echo $notice_topic; ?></h1>
 		<marquee behaviour="scroll" direction="up"><?php echo "<img src='image/".$row['image']."' width='1100px' height='700px'>"; ?></marquee>
 	</div>
 </body>
 </html>