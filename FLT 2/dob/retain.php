<!DOCTYPE html>
<html>
<head>
    <title>DOB Retain</title>
</head>
<body>

<form method="post">

    Day:
    <input type="text" name="day"
    value="<?php if(isset($_POST['day'])) echo $_POST['day']; ?>">

    Month:
    <input type="text" name="month"
    value="<?php if(isset($_POST['month'])) echo $_POST['month']; ?>">

    Year:
    <input type="text" name="year"
    value="<?php if(isset($_POST['year'])) echo $_POST['year']; ?>">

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