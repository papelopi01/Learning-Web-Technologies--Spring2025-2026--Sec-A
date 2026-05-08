<!DOCTYPE html>
<html>
<head>
    <title>Gender Current</title>
</head>
<body>

<form method="post">

<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
<input type="radio" name="gender" value="Other"> Other

<br><br>

<input type="submit" value="Submit">

</form>

<?php

if(isset($_POST['gender']))
{
    echo "Selected Gender: " . $_POST['gender'];
}

?>

</body>
</html>