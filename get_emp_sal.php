<!DOCTYPE html>

<?php
   include 'session.php';
?>


<html>
    <head>
        <title>Get Income Tax Details for an Employee</title>
        <link rel="stylesheet" href="get_emp_sal.css">
    </head>
<body>
   <script>
        function func4() {
            window.location.href = "home.php";
        }

</script>

<header class="header_design">
<table class="table_design"><tr>
    <td><button class="home_button" onClick="func4()" name="submit2">Home   </button></td>
    <td> <?php echo 'Welcome ' . $login_session;	 ?></td>
<form  class="form_design" method="post" action="logout.php">
<td><input class= "submit_button" style="float: right" type="submit" name="submit9" value="Logout"></td>
</form></tr></table>
</header>


<br><br>
<table><tr><th>Salary upto 50000/- : No Tax</th>
<th>Salary from 50001 to 75000/- : 10% Tax</th>
<th>Salary from 75001 to 100000/- : 20% Tax</th>
<th>Salary Above 100000/- : 30% Tax</th></tr></table>


<form  class="form_design" method="post" action="">
    <label for="emp_id">Your Employee Id:</label>
    <input type="text" name="emp_id" id="empid">
    <br>
    <input class= "submit_button" type="submit" name="submit10" value="Get IT Details">
    <input class= "submit_button" type="submit" name="submit11" value="Cancel" formaction="/home.php"> 

</form>
<br><br> 


<?php 
if (isset($_POST['submit10'])) {
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$link = mysqli_connect("localhost", "root", "areI@03tS", "sailorsandboats");
$v_emp_id = $_POST['emp_id'];

$query = 'select y.emp_id, emp_name, dep_name, x.gross_sal as sal_paid, ' .
'(x.max_sal * (12-x.c)) as bal_sal, x.c, (12-x.c) bal, x.max_sal, y.tot_ded, y.it as it_ded '.
'from emp y, '.
'(select a.emp_id, sum(gross_sal) gross_sal, count(1) c, max(gross_sal) max_sal '.
'from emp a, sal b '.
'where a.emp_id=b.emp_id and a.emp_id=' .$v_emp_id . ' ' .
'group by a.emp_id) x '.
'where x.emp_id=y.emp_id and y.emp_id=' .$v_emp_id;

$result = mysqli_execute_query($link, $query);



foreach ($result as $row) {
echo '<i><b>Employee Details</b></i><br>';
echo '<table><th>Emp ID</th><th>Emp Name</th><th>Dept Name</th>';

    printf("<tr><td>%s</td><td>%s</td><td>%s</td></tr></table>", $row["emp_id"], $row["emp_name"], $row["dep_name"]);

echo '<br><br>';
echo '<i><b>Salary Details</b></i><br>';
echo '<table><th>Salary Paid till date</th>';
echo '<th>Salary Paid Months</th>';
echo '<th>Max salary paid in a month</th>';
echo '<th>Balance Months upto FY</th>';
echo '<th>Balance Salary upto FY</th>';
echo '<th>Projected Gross Salary</th>';
echo '<th>Total Deductions</th>';
echo '<th>Taxable Salary</th>';

echo "<tr><td>" . $row["sal_paid"] . "</td>";
echo "<td>" . $row["c"] . "</td>";
echo "<td>" . $row["max_sal"] . "</td>";
echo "<td>" . $row["bal"] . "</td>";
echo "<td>" . $row["bal_sal"] . "</td>";
$proj_sal = $row["sal_paid"] + $row["bal_sal"];
echo "<td>" . $proj_sal . "</td>";
echo "<td>" . $row["tot_ded"] . "</td>";
$tax_sal = $proj_sal - $row["tot_ded"];

echo "<td>" . $tax_sal . "</td></tr></table>";



$it = 0;
if ($tax_sal >= 50001 and $tax_sal <= 75000) {
  $it = ($tax_sal-50000) *0.1; }
if ($tax_sal >= 75001 and $tax_sal <= 100000) {
  $it = 2500 + ($tax_sal-75000) * 0.2; }
if ($tax_sal >= 100001) {
  $it = 7500 + ($tax_sal-100000) * 0.3; }

echo '<br><br>';
echo '<i><b>Income Tax Details</b></i><br>';

echo '<table><th>Income Tax</th>';
echo '<th>IT Deducted</th>';
echo '<th>IT to be Deducted</th>';
echo '<th>IT Per Month</th>';


echo "<tr><td>" .  $it . "</td>";

echo "<td>" .  $row["it_ded"] . "</td>";
$bal_it = $it - $row["it_ded"];
$it_per_mon = $bal_it /  $row["bal"];
echo "<td>" .  $bal_it . "</td>";
echo "<td>" . (int) $it_per_mon . "</td></tr></table>";



}
echo '</tr></table>';

}

?>




</body>
</html>        