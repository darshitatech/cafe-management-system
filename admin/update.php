<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php"); 
    exit();
}
?>

<?php
include("include/connection.php");

if(isset($_GET['uid'])){
    $id = $_GET['uid'];
    $sql = mysqli_query($con,"SELECT * FROM orders WHERE id='$id'");
    $row = mysqli_fetch_array($sql);
}

if(isset($_POST['id'])){
    $hid = intval($_POST['id']);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $item = $_POST['item'];
    $price = str_replace('₹','', $_POST['price']);

    $sql = mysqli_query($con,"UPDATE orders SET 
        name='$name',
        email='$email',
        contact='$contact',
        address='$address',
        city='$city',
        item='$item',
        price='$price'
        WHERE id='$hid'");

    if($sql){
        header("location:view.php");
        exit;
    } else {
        echo "Update Failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Order</title>

<link href="css/bootstrap.min.css" rel="stylesheet">
<script src="js/bootstrap.bundle.min.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">


<style>
body{
  background: #ffffff;
}

.update-box{
  background: white;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.update-title{
  color:#6f4e37;
  font-weight: bold;
}

.btn-coffee{
  background:#6f4e37;
  color:white;
}

.btn-coffee:hover{
  background:#5a3d2b;
}
</style>

</head>

<body>

<div class="container mt-5 d-flex justify-content-center">
  <div class="col-md-8 col-lg-6 update-box">

    <h2 class="text-center mb-4 update-title">Update Order</h2>

    <form action="update.php" method="POST" class="row g-3">

     <input type="hidden" name="id" value="<?php echo $row['id'] ?? ''; ?>">

<input type="text" name="name" class="form-control"
value="<?php echo $row['name'] ?? ''; ?>" required>

<input type="email" name="email" class="form-control"
value="<?php echo $row['email'] ?? ''; ?>" required>

<input type="tel" name="contact" class="form-control"
value="<?php echo $row['contact'] ?? ''; ?>" required>

<input type="text" name="city" class="form-control"
value="<?php echo $row['city'] ?? ''; ?>" required>

<textarea name="address" class="form-control" rows="3" required><?php echo $row['address'] ?? ''; ?></textarea>

<input type="text" name="item" class="form-control"
value="<?php echo $row['item'] ?? ''; ?>">

<input type="number" name="price" class="form-control"
value="<?php echo $row['price'] ?? ''; ?>">


  
    <button class="btn btn-coffee px-5">Update Order</button> 

    </form>

  </div>
</div>

</body>
</html>




