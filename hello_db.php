<!DOCTYPE html>
<html>
    <head>
        <title>PHP Test</title>
    </head>
    <body>
        <?php echo '<p>Hello World</p>'; ?>

<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$link = mysqli_connect("localhost", "root", "areI@03tS", "sailorsandboats");

$query = 'SELECT bid, bname, color FROM boats WHERE bname=? ORDER BY bid LIMIT 5';
$result = mysqli_execute_query($link, $query, ['Interlake']);
echo '<table><th>Boat ID</th><th>Boat Name</th><th>Boat Color</th>';
foreach ($result as $row) {
    printf("<tr><td>%s</td><td>%s</td><td>%s</td></tr>\n", $row["bid"], $row["bname"], $row["color"]);
}
echo '</table>';

?>

        <?php echo phpinfo(); ?>
    </body>
</html>