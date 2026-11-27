<?php 

session_start();

if (isset($_SESSION['id']) && isset($_SESSION['user_name'])) {

 ?>
<?php
	// print_r($_POST);
	$id = $_GET['id'];
	// $notice_topic = $_POST['notice_topic'];
	// $image = $_FILES['image'];
	// print_r($notice_topic);
	// print_r($image);

	$db = mysqli_connect("localhost", "root", "", "notice");
	// $sql = "UPDATE 'notices' SET 'notice_topic'='$notice_topic', 'image'='$image' WHERE id=$id";
	// $sql= "UPDATE `notices` SET `notice_topic`='$notice_topic',`image`='$image' WHERE id=$id";
	$sql = "DELETE FROM `notices` WHERE id=$id";
	$delete = mysqli_query($db, $sql);
	if ($delete){
		header("Location: home.php");
	}
?>
<?php 

}else{

     header("Location: index.php");

     exit();

}

 ?>