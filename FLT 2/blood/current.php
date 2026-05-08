<!DOCTYPE html>
<html>
<head>
    <title>Blood Group Current</title>
</head>
<body>

<form method="post">

<select name="blood">

<option value="">Select</option>
<option value="A+">A+</option>
<option value="B+">B+</option>
<option value="O+">O+</option>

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