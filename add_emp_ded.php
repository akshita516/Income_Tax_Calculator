<?php
   include('session.php');
?>
<!DOCTYPE html>

<html>
    <head>
        <title>Add IT Deduction Details for an Employee</title>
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

<br><br>
<div class="container">
    <h3>Add/Update Deduction Details</h3>

<form  method="post" action="">
    <input class="text_box" placeholder="Enter your employee ID: " type="text" name="emp_id" id="empid">
    <input class="submit_button" type="submit" name="submit21" value="Get Employee Details"> <br><br>


</form>
    

<?php 
if (isset($_POST['submit23'])) {
echo 'Cancelled successfully';
}

if (isset($_POST['submit22'])) {
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$link = mysqli_connect("localhost", "root", "areI@03tS", "sailorsandboats");

$query = "update emp set tot_ded=".$_POST['tot_ded'].",it=".$_POST['it_ded'].
" where emp_id=".$_POST['emp_id'];

$result = mysqli_query($link, $query);

if ($result) {
echo 'Employee Deduction Record Added/Updated successfully';}
else {
echo 'Unable to Add/Update Record';}
}

if (isset($_POST['submit21'])) {
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$link = mysqli_connect("localhost", "root", "areI@03tS", "sailorsandboats");
$v_emp_id = $_POST['emp_id'];

$query = "select emp_id, emp_name, dep_name,tot_ded,it from emp where emp_id=" . $v_emp_id;

$result = mysqli_execute_query($link, $query);



foreach ($result as $row) {
echo '<i><b>Employee Details</b></i><br>';
echo '<table><th>Emp ID</th><th>Emp Name</th><th>Dept Name</th><th>Total Deduction</th>';
echo '<th>IT Deducted</th>';
    printf("<tr><td>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr></table>", $row["emp_id"], $row["emp_name"], $row["dep_name"],$row["tot_ded"],$row["it"]);
$v_tot_ded = $row["tot_ded"];
$v_it_ded = $row["it"];
}
echo '<form  method="post" action="">';

echo '<label for="emp_id">Total Deduction:</label>';
echo '<input type="text" name="tot_ded" value="'.$v_tot_ded .'"> <br><br>';

echo '<label for="emp_id">IT Deducted:</label>';
echo '<input type="text" name="it_ded" value="'.$v_it_ded .'">  <br><br>';


echo '<input type="submit" name="submit22" value="Add/Update Employee Deduction">';
echo '<input type="submit" name="submit23" value="Cancel"><br><br>';
echo '<input type="hidden" name="emp_id" value="' . $v_emp_id . '">';
echo '</form>';

}
?>
</div>