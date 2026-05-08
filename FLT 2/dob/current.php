<!DOCTYPE html>
<html>
<head>
    <title>DOB Current</title>
</head>
<body>

<form method="post">

    Day:
    <input type="text" name="day">

    Month:
    <input type="text" name="month">

    Year:
    <input type="text" name="year">

    <input type="submit" value="Submit">

</form>

<?php

if(isset($_POST['day']))
{
    echo "DOB: "
    . $_POST['day'] . "/"
    . $_POST['month'] . "/"
    . $_POST['year'];
}

?>

</body>
</html>