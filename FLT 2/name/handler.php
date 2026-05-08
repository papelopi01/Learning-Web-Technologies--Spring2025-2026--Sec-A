<!DOCTYPE html>
<html>
<head>
    <title>Name Handler</title>
</head>
<body>

<form method="post" action="">
    Name:
    <input type="text" name="name">
    <input type="submit" value="Submit">
</form>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = $_POST['name'];
    echo "Entered Name: " . $name;
}
?>

</body>
</html>