<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}
?>


<html>
    <head>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <style>




.center
{
      width:1240px;
      height:590px;
      border:1px solid black;
	   float:left;

}
#center1{

       width:240px;
       height:590px;
       border:1px solid black;
       float:left;
  background-color: rgb(54 31 7);
 

}

#center2{

       width:600spx;
       height:590px;
       border:1px solid black;
       float:left;
	 background-color:rgb(98 50 0) ;

}

h2{

    font-family:Vijaya;
    text-align: center;
    padding-top:20px;
    
}
p{
	font-weight:2%;
	font-size:25px;
	font-family:Times new roman;
	color:#DBBF43;
	
	
}
h5{
      font-family: 'Pacifico', cursive;
    font-size: 34px;
    color: #ffffff;
}

        </style>

    </head>
    <body>
        
         
        <div class="center">
            <div id="center1">
                                  <div class="d-flex">

  <nav class=" text-white p-3" style="width: 240px; height:590px;">
    <ul class="nav flex-column">
	<center><img src="../images/user1.png" style="width:200px; height:150px;"><p>Admin Panel</p></center><br><br>
	
      <li class="nav-item">
        <a class="nav-link text-white" href="http://localhost/cafe/admin/deshboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-white" href="http://localhost/cafe/view.php"><i class="bi bi-table"></i> table</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-white" href="http://localhost/cafe/admin/login.php"><i class="bi bi-box-arrow-in-right"></i> login</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-white" href="http://localhost/cafe/admin/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
      </li>
	  
	  <br><br><br><br><br>
	  <h5>Café Delight</h5>
    </ul>

  </nav>
            </div></div>
              <div id="center2">
			 <img src="../images/dash.png" style="width:997px;  height:590px;">
			  
			  
			  
</div>

		
		
       
        
        
    </body>
</html>