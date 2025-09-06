<?php
   include('session.php');
?>
<!DOCTYPE html>

<html>
    <head>
        <title>Password Reset</title>
        <link rel="stylesheet" href="add_emp_sal.css">
    </head>
    
<header class="header_design">
<table class="table_design"><tr>
    <td><button class="home_button" onClick="func4()" name="submit2">Home</button></td>
    <td> <?php echo 'Welcome ' . $login_session;	 ?></td>
<form  class="form_design" method="post" action="logout.php">
<td><input class= "submit_button" style="float: right" type="submit" name="submit9" value="Logout"></td>
</form></tr></table>
</header>
<body>
   <script>
        function func4() {
            window.location.href = "home.php";
        }

</script>

<div class="container">
    <h3>Password Reset</h3>

<form  method="post" action="">
    <input class="text_box" placeholder="Enter Username " type="text" name="uname" id="uname">
    <input class="password_css" placeholder="Current Password " type="password" name="epasswd" id="epasswd">
    <input class="password_css" placeholder="New Password " type="password" name="npasswd" id="npasswd">
    <input class="password_css" placeholder="Confirm Password " type="password" name="cpasswd" id="cpasswd">
    <input class="submit_button" type="submit" name="submit61" value="Reset Password"> <br><br>
    <input class="submit_button" type="submit" name="submit62" value="Cancel" formaction="/home.php"> <br><br>
</form>
    

<?php 

if (isset($_POST['submit61'])) {
if  ($login_session != $_POST['uname']) {
  echo 'Username is incorrect';
  exit;
}

if ($_POST['epasswd'] == $_POST['cpasswd'])
{
  echo 'Old and New Password are same';
  exit;
}
if ($_POST['npasswd'] != $_POST['cpasswd'])
{
  echo 'New Password Mismatch';
  exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$link = mysqli_connect("localhost", "root", "areI@03tS", "sailorsandboats");

$query = "select passcode from my_admin where username='" . $_POST['uname']. "'";
$result = mysqli_query($link, $query);
foreach ($result as $row) {
if ($row['passcode'] != $_POST['epasswd']) {
echo 'Old Password is incorrect';
exit;
}
}
$query = "update my_admin set passcode='".$_POST['npasswd']."' where username='".$_POST['uname'] . "'";

$result = mysqli_query($link, $query);

if ($result) {
echo 'Password Reset successful';}
else {
echo 'Password Reset NOT successful';}
}

?>
</div>