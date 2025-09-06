<?php
   session_start();
   $error='';
   if($_SERVER["REQUEST_METHOD"] == "POST") {
      define('DB_SERVER', 'localhost');
      define('DB_USERNAME', 'root');
      define('DB_PASSWORD', 'areI@03tS');
      define('DB_DATABASE', 'sailorsandboats');
      $db = mysqli_connect(DB_SERVER,DB_USERNAME,DB_PASSWORD,DB_DATABASE);

      // username and password sent from form 
      $myusername = mysqli_real_escape_string($db,$_POST['username']);
      $mypassword = mysqli_real_escape_string($db,$_POST['password']); 

      $sql = "SELECT * FROM my_admin WHERE username = '$myusername' and passcode = '$mypassword'";

      $result = mysqli_query($db,$sql);      
      $row = mysqli_num_rows($result);      
      $count = mysqli_num_rows($result);

      if($count == 1) {
	  
         // session_register("myusername");
         $_SESSION['login_user'] = $myusername;
         header("location: home.php");
      } else {
         $error = "Your Login Name or Password is invalid";
      }
   }
?>
<html>
<head>
   <title>Login Page</title>
   <link rel="stylesheet" href="login.css">
</head>
<!--<header class="header_design">AUTOMATION OF INCOME TAX CALCULATION</header>-->
<body>
   <div style = "align:center">
      <div class="login-container" style = "width:300px; border: solid 1px #333333; align = left">
         <div class = "login_bar"><b>Login Details</b></div>
         <div style = "margin:30px">
            <form action = "" method = "post">
               <input class="input_box" placeholder="Enter Your UserName " type = "text" name = "username" class = "box"/>
               <input class="input_box" placeholder="Enter Your Password" type = "password" name = "password" class = "box" /><br/><br />
               <input class="submit_design" type = "submit" value = " Submit ">
               <br>
               <h5> Don't have an account? </h5>
               <input class="sign_up" type = "submit" value = " Sign Up " name="signup" formaction="/signup.php" /><br />
            </form>
            <div style = "font-size:11px; color:#cc0000; margin-top:10px"><?php echo $error; ?></div>
         </div>
      </div>
   </div>
</body>
</html>