<!DOCTYPE html>
<?php
   include('session.php');
?>

<html>
    <head>
        <title>Add Salary Details for an Employee</title>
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
    <h3 class="h3_design">Add Employee salary</h3>
    <form  method="post" action="">
    <input type="text" placeholder="Enter your employee ID: "name="emp_id" id="empid">
    <input type="submit" name="submit11" value="Get Employee Details"> <br><br>
    </form>

<?php 
if (isset($_POST['submit13'])) {
echo 'Cancelled successfully';
}

if (isset($_POST['submit12'])) {
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$link = mysqli_connect("localhost", "root", "areI@03tS", "sailorsandboats");

$query = "insert into sal values (".$_POST['emp_id'].",'".$_POST['sal_mm'].$_POST['sal_yy'];
$query = $query ."',".$_POST['gross_sal'] . ")";

$result = mysqli_query($link, $query);

if ($result) {
echo 'Salary Record Added successfully';}
else {
echo 'Unable to Add Record';}
}

if (isset($_POST['submit11'])) {
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$link = mysqli_connect("localhost", "root", "areI@03tS", "sailorsandboats");
$v_emp_id = $_POST['emp_id'];

$query = "select emp_id, emp_name, dep_name from emp where emp_id=" . $v_emp_id;

$result = mysqli_execute_query($link, $query);



foreach ($result as $row) {
echo '<i><b>Employee Details</b></i><br>';
echo '<table><th>Emp ID</th><th>Emp Name</th><th>Dept Name</th>';

    printf("<tr><td>%s</td><td>%s</td><td>%s</td></tr></table>", $row["emp_id"], $row["emp_name"], $row["dep_name"]);
}
echo '<form  method="post" action="">';
echo '<label name="emp_id">Month:</label>';
echo '<input type="text" name="sal_mm"> <br><br>';

echo '<label for="emp_id">Year:</label>';
echo '<input type="text" name="sal_yy"> <br><br>';

echo '<label for="emp_id">Gross Salary:</label>';
echo '<input type="text" name="gross_sal"> <br><br>';

echo '<input type="submit" name="submit12" value="Add Salary Details">';
echo '<input type="submit" name="submit13" value="Cancel"><br><br>';
echo '<input type="hidden" name="emp_id" value="' . $v_emp_id . '">';
echo '</form>';

}
?>
</div>