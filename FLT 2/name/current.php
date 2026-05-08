<!DOCTYPE html>
<html>
<head>
    <title>Name Current</title>
</head>
<body>

<form method="post">
    Name:
    <input type="text" name="name">
    <input type="submit" value="Submit">
</form>

<?php
if(isset($_POST['name']))
{
    echo "Entered Name: " . $_POST['name'];
}
?>

</body>
</html>