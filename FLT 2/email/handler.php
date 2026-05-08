<!DOCTYPE html>
<html>
<head>
    <title>Email Handler</title>
</head>
<body>

<form method="post">

    Email:
    <input type="email" name="email">

    <input type="submit" value="Submit">

</form>

<?php
if(isset($_POST['email']))
{
    echo "Entered Email: " . $_POST['email'];
}
?>

</body>
</html>