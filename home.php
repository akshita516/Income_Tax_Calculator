<!DOCTYPE html>
<?php
   include('session.php');
?>

<html>
    <head>
        <title>Automation of Income Tax Calculation - Home</title>
	    <link rel="stylesheet" href="home.css">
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
<br>

<!--<div class="row">-->
<div class="form_design">
        <form  method="post" action="get_emp_sal.php">
            <input type="submit" name="submit1" value="Get Employee Income Tax Details">
        </form>
        <br><br>
        <form  method="post" action="get_dept_sal.php">
            <input type="submit" name="submit2" value="List Department Income Tax Details">
        </form>
        <br><br>
        <form  method="post" action="add_emp_sal.php">
            <input type="submit" name="submit3" value="Add Employee Salary Details">
        </form>
        <br><br>
        <form  method="post" action="add_emp_ded.php">
            <input type="submit" name="submit4" value="Add/Update Employee Deduction Details">
        </form>
        <br><br>
        <form  method="post" action="passwdreset.php">
            <input type="submit" name="submit5" value="Password Reset">
        </form>
    </div>


</body>
</html>