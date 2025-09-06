<!DOCTYPE html>

<?php
   include 'session.php';
?>


<html>
    <head>
        <title>Get Department Income Tax Details </title>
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

<br>
<table><tr><th>Salary upto 50000/- : No Tax</th>
<th>Salary from 50001 to 75000/- : 10% Tax</th>
<th>Salary from 75001 to 100000/- : 20% Tax</th>
<th>Salary Above 100000/- : 30% Tax</th></tr></table>


<form  class="form_design" method="post" action="">
    <label for="emp_id">Your Department Name:</label>
    <input type="text" name="dname" id="dname">
    <br>
    <input class= "submit_button" type="submit" name="submit71" value="Get IT Details">
    <input class= "submit_button" type="submit" name="submit72" value="Cancel" formaction="/home.php"> 
</form>
<br><br> 


<?php 
if (isset($_POST['submit71'])) {
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$link = mysqli_connect("localhost", "root", "areI@03tS", "sailorsandboats");
$v_dname = $_POST['dname'];

$query = 'select y.emp_id, emp_name, dep_name, x.gross_sal as sal_paid, ' .
'(x.max_sal * (12-x.c)) as bal_sal, x.c, (12-x.c) bal, x.max_sal, y.tot_ded, y.it as it_ded '.
'from emp y, '.
'(select a.emp_id, sum(gross_sal) gross_sal, count(1) c, max(gross_sal) max_sal '.
'from emp a, sal b '.
"where a.emp_id=b.emp_id and a.dep_name='" .$v_dname . "' " .
'group by a.emp_id) x '.
"where x.emp_id=y.emp_id and y.dep_name='" .$v_dname . "'";

//echo $query;

$result = mysqli_execute_query($link, $query);

echo "<i><b>Employee Details of Department " . $v_dname . '</b></i><br>';
echo '<table><th>Emp ID</th><th>Emp Name</th><th>Salary Paid</th><th>Sal Paid Mon</th>' .
  '<th>Bal Mon Sal</th><th>Proj Gross Sal</th><th>Tot Ded</th>' .
  '<th>Taxable Sal</th><th>IT</th><th>IT Deducted</th>' .
  '<th>Bal IT</th><th>IT Per Month</th>';


foreach ($result as $row) {
    $proj_sal = $row["sal_paid"] + $row["bal_sal"];
    $tax_sal = $proj_sal - $row["tot_ded"];
    $it = 0;
    if ($tax_sal >= 50001 and $tax_sal <= 75000) {
      $it = ($tax_sal-50000) *0.1; }
    if ($tax_sal >= 75001 and $tax_sal <= 100000) {
      $it = 2500 + ($tax_sal-75000) * 0.2; }
    if ($tax_sal >= 100001) {
      $it = 7500 + ($tax_sal-100000) * 0.3; }
    $bal_it = $it - $row["it_ded"];
    $it_per_mon = $bal_it /  $row["bal"];

    printf("<tr><td>%s</td><td>%s</td><td>%s</td><td>%s</td>".
    "<td>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td>".
    "<td>%s</td><td>%s</td><td>%s</td></tr>",
    $row["emp_id"], $row["emp_name"], $row["sal_paid"], $row["c"],
    $row["bal_sal"], $proj_sal,$row["tot_ded"],$tax_sal,$it,$row["it_ded"],
    $bal_it, $it_per_mon);

//echo '<br><br>';
//echo '<i><b>Salary Details</b></i><br>';
//echo '<table><th>Salary Paid till date</th>';
//echo '<th>Salary Paid Months</th>';
//echo '<th>Max salary paid in a month</th>';
//echo '<th>Balance Months upto FY</th>';
//echo '<th>Balance Salary upto FY</th>';
//echo '<th>Projected Gross Salary</th>';
//echo '<th>Total Deductions</th>';
//echo '<th>Taxable Salary</th>';

//echo "<tr><td>" . $row["sal_paid"] . "</td>";
//echo "<td>" . $row["c"] . "</td>";
//echo "<td>" . $row["max_sal"] . "</td>";
//echo "<td>" . $row["bal"] . "</td>";
//echo "<td>" . $row["bal_sal"] . "</td>";
//$proj_sal = $row["sal_paid"] + $row["bal_sal"];
//echo "<td>" . $proj_sal . "</td>";
//echo "<td>" . $row["tot_ded"] . "</td>";

//echo "<td>" . $tax_sal . "</td></tr></table>";




//echo '<br><br>';
//echo '<i><b>Income Tax Details</b></i><br>';

//echo '<table><th>Income Tax</th>';
//echo '<th>IT Deducted</th>';
//echo '<th>IT to be Deducted</th>';
//echo '<th>IT Per Month</th>';


//echo "<tr><td>" .  $it . "</td>";

//echo "<td>" .  $row["it_ded"] . "</td>";
//echo "<td>" .  $bal_it . "</td>";
//echo "<td>" . (int) $it_per_mon . "</td></tr></table>";



}
echo '</table>';

}

?>




</body>
</html>        