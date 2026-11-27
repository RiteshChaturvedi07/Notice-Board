<?php 

session_start();

if (isset($_SESSION['id']) && isset($_SESSION['user_name'])) {

 ?>
<?php
	// print_r($_POST);
	$id = $_POST['id'];
	$date = $_POST['date'];
	$notice_topic = $_POST['notice_topic'];
	$image = $_FILES['image']['name'];
	$target = "image/".basename($image);
	// print_r($notice_topic);
	// print_r($image);

	$db = mysqli_connect("localhost", "root", "", "notice");

	// $sql = "UPDATE 'notices' SET 'notice_topic'='$notice_topic', 'image'='$image' WHERE id=$id";
	$sql= "UPDATE `notices` SET `notice_topic`='$notice_topic',`image`='$image' WHERE id=$id";

	$update = mysqli_query($db, $sql);
	// if ($update){
	// 	header("Location: notice.php");
	// }
	if (move_uploaded_file($_FILES['image']['tmp_name'], $target)){
      $msg = "Image uploaded successfully";
    }else{
      $msg = " Failed to upload image";
    }
    echo $msg;
    header("Location: home.php");
?>
<?php 

}else{

     header("Location: index.php");

     exit();

}

 ?>