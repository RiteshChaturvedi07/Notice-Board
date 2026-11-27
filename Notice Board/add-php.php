<?php 

session_start();

if (isset($_SESSION['id']) && isset($_SESSION['user_name'])) {

 ?>
 <?php
  $db = mysqli_connect("localhost", "root", "", "notice");
  $msg="";
    $date = $_POST['date'];
    $image = $_FILES['image']['name'];
    $notice_topic = mysqli_real_escape_string($db, $_POST['notice_topic']);
    $target = "image/".basename($image);
    // $sql = "INSERT INTO notices ('date', image, notice_topic) VALUES ('$date', '$image', '$notice_topic')";
    $sql = "INSERT INTO `notices`(`date`, `notice_topic`, `image`) VALUES ('$date', '$notice_topic', '$image')";
    mysqli_query($db, $sql);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)){
      $msg = "Image uploaded successfully";
    }else{
      $msg = " Failed to upload image";
    }
  
  $result= mysqli_query($db, "SELECT * FROM notices order by id desc");
  echo $msg;
  header("Location: home.php");
?>
 <?php
}else{
    header("Location: index.php");
    exit();
}
 ?>