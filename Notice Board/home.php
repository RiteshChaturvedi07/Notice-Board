<?php 

session_start();

include "db_conn.php";

if (isset($_SESSION['id']) && isset($_SESSION['user_name'])) {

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

     

     

     <?php
  $db = mysqli_connect("localhost", "root", "", "notice");
  $msg="";
  $result= mysqli_query($db, "SELECT * FROM notices order by id desc");
  ?>
  <div class="container">
    <h1 class="text-center text-white bg-dark">Hello, <?php echo $_SESSION['user_name']; ?> This is your Notice Panel</h1>
    <p><a href="add.php"><button type='button' class='btn btn-outline-success'>Add</button></a>
    <a href="logout.php"><button type='button' class='btn btn-outline-danger'>Logout</button></a></p>

    <div class="table-resposive">
      <table class="table table-border table-striped table-hover text-center">
        <thead>
          <th>ID</th>
          <th>Date</th>
          <th>Notice Topic</th>
          <th>Notice Image</th>
          <th>View</th>
          <th>Edit</th>
          <th>Delete</th>
        </thead>
        <tbody>
          <?php
            while($row = mysqli_fetch_array($result)){
              $id = $row['id'];
              ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo $row['notice_topic']; ?></td>
                <td><?php echo "<img src='image/".$row['image']."' width='100px' height='100px'>"; ?></td>
                <td><?php echo "<a href='view.php?id=$id'<button type='button' class='btn btn-info'>View</button></a>"?></td>
                <td><?php echo "<a href='edit.php?id=$id'<button type='button' class='btn btn-warning'>Edit</button></a>"?></td>
                <td><?php echo "<a href='delete.php?id=$id'<button type='button' class='btn btn-danger'>Delete</button></a>"?></td>
              </tr>
              <?php
            }
              ?>
              </tbody>
      </table>  
    </div>
  </div>
</body>
</html>

</body>

</html>

<?php 

}else{

     header("Location: index.php");

     exit();

}

 ?>