<!DOCTYPE html>
<html>
<head>
    <title>Blood Group</title>
</head>
<body>

<form method="post">

<select name="blood">

<option value="">Select</option>

<option value="A+"
<?php if(isset($_POST['blood']) && $_POST['blood']=="A+") echo "selected"; ?>>
A+
</option>

<option value="B+"
<?php if(isset($_POST['blood']) && $_POST['blood']=="B+") echo "selected"; ?>>
B+
</option>

<option value="O+"
<?php if(isset($_POST['blood']) && $_POST['blood']=="O+") echo "selected"; ?>>
O+
</option>

</select>

<br><br>

<input type="submit" value="Submit">

</form>

<?php
if(isset($_POST['blood']))
{
    echo "Blood Group: " . $_POST['blood'];
}
?>

</body>
</html>