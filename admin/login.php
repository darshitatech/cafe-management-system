<?php
session_start();  

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "disha" && $password == "@2142"){
        $_SESSION['username'] = $username;
        header("Location: deshboard.php");
        exit();
    } else {
        echo "Invalid login";
    }
}
?>


<html>
    <head>
       <style>
        body {
  background-image:url("../images/back.jpg");
  height: 500px;
  margin: 0;
  display: flex;
  justify-content: center;
  align-items: center;
}


.fom {
  width: 300px;
  height:400px;
border-radius:15px;
overflow:hidden;
backdrop-filter:blur(4px);
  padding: 30px;
  margin-top:80px;
  border-top:2px solid #ffffff75;
border-left:2px solid #ffffff75;
box-shadow:5px 5px 12px #00000035;
  border-radius: 15px;
  background:#ffffff25;
  box-shadow: 0px 0px 20px rgb(158 160 224 / 20%)

}


.fom input,
.fom textarea {
  width: 100%;
  padding: 13px;
  border-radius: 8px;
  border: 1px solid  #ffcece;
  margin-top: 5px;
}

.fom label{

 font-family: Cambria;
 padding-top:18px;
 font-size:21px;
 color:black;

}


.floating-btn {
 background: linear-gradient(35deg, #b78833, #fffefe);
  color: #fff;
  border: none;
 padding:10px;

    border-radius: 13px;
   
   box-shadow: 0 10px 25px rgb(220 178 132 / 40%);;
    font-size: 20px;
align-items: center;
  font-weight: 600;
  cursor: pointer;
  font-family:Vijaya ;
  transition: all 0.3s ease;
  letter-spacing: 0.5px;
  margin-top:27px;
}
.floating-btn:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgb(220 178 132 / 40%);;
  background: linear-gradient(35deg, #fffefe, #b78833);
}

.floating-btn:active {
  transform: translateY(0);
 box-shadow: 0 10px 25px rgb(220 178 132 / 40%);


}
.fom h3
{
padding-bottom:20px;
font-family: Vijaya;
text-align: center;
justify-content: center;
font-size: 38px;

}

.fom a{

    text-decoration: none;
    color:white;
  
}

    
        </style>
    
    </head>
        <body>
          <form class="fom" action="login.php" method="POST">
  <h3>Login</h3>

  <label>Username</label>
  <input type="text" name="username" required>

  <label>Password</label>
  <input type="password" name="password" required>

  <br><br>

  <center>
    <button class="floating-btn" type="submit" name="login">
      LOGIN
    </button>
  </center>
</form>


</body>
    
</html>