<!DOCTYPE html>

<html>
    <head>
        <title>Signup</title>
        <link rel="stylesheet" href="add_emp_sal.css">
    </head>
    
<header class="header_design">
<table class="table_design"><tr>
    <td><button class="home_button" onClick="func4()" name="submit2">Home</button></td>
    <td> <?php echo 'Welcome ' 	 ?></td>
</tr></table>
</header>
<body>
   <script>
        function func4() {
            window.location.href = "home.php";
        }

</script>

<br><br>

<div class="container">
    <h3 class="h3_design">Signup - Add New User</h3>
    <form  method="post" action="">
    <input class="password_css" type="text" placeholder="Enter Username: "name="uname" id="uname">
    <input class="password_css" type="password" placeholder="Enter Password: "name="passwd" id="passwd">
    <input class="password_css" type="password" placeholder="Confirm Password: "name="cpasswd" id="cpasswd">
    <input type="submit" name="submit51" value="Create User"> <br><br>
    <input type="submit" name="submit52" value="Cancel" formaction="/home.php"> <br><br>
    </form>

<?php 
if (isset($_POST['submit51'])) {

if ($_POST['passwd'] == $_POST['cpasswd'])
{
  try
  {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $link = new PDO("mysql:host=localhost;dbname=sailorsandboats","root", "areI@03tS");

    $query = $link->prepare("insert into my_admin values ('".$_POST['uname']."','".$_POST['passwd']."')");
    $query->execute();
    echo 'User created successfully';

    //$result = mysqli_query($link, $query);
  }
  catch (PDOException $err)
  {
    echo 'Unable to Add User: Duplicate username or other errors';
    //echo "Error = " . $err;
  }

}
else {
  echo 'Password did not match';}
}

?>
</div>