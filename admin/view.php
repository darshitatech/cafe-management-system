
<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php"); // path check karo
    exit();
}
?>

<?php
include("include/connection.php");
if(isset($_GET['did'])){
	
	$a=$_GET['did'];
	mysqli_query($con, "DELETE FROM orders WHERE id='$a'");
	header("location:view.php");
  exit;
	
}


	
else{
	
$sql = mysqli_query($con,"SELECT * FROM orders");
	$count=mysqli_num_rows($sql);
	$row=mysqli_fetch_array($sql);
	
}
?>

<html>
    <head>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	
        <style>
		body{
  background:#f5f5f5;
}

.table-box{
  background:white;
  padding:20px;
  border-radius:10px;
  box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.table thead{
  background:#6f4e37;
  color:white;
}

.action-btn a{
  text-decoration:none;
  padding:6px 10px;
  border-radius:5px;
  color:white;
  font-size:14px;
}

.btn-update{
  background:#4caf50;
}

.btn-delete{
  background:#e53935;
}

.btn-update:hover{background:#388e3c;}
.btn-delete:hover{background:#c62828;}

</style>
<body>


			 
			  <div class="container mt-5">
  <h2 class="text-center mb-4" style="color:#6f4e37;">Customer Orders</h2>

  <div class="table-box table-responsive">

    <table class="table table-bordered table-hover text-center align-middle">

      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>Address</th>
          <th>City</th>
          <th>Item</th>
          <th>Price</th>
          <th>Action</th>
        </tr>
      </thead>

     <tbody>

<?php
if($count > 0){	
$i = 1;

while($row = mysqli_fetch_array($sql)){
?>

<tr>
<td><?php echo $i; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['contact']; ?></td>
<td><?php echo $row['address']; ?></td>
<td><?php echo $row['city']; ?></td>
<td><?php echo $row['item']; ?></td>
<td>₹<?php echo $row['price']; ?></td>


<td>
<a href="view.php?did=<?php echo $row['id'];?>" class="btn-delete">DELETE</a>
<a href="update.php?uid=<?php echo $row['id'];?>" class="btn-update">UPDATE</a>
</td>

</tr>

<?php
$i++;
}
}
?>

</tbody>
</table> 
</body>
</html>

