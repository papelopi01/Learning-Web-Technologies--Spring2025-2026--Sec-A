<!DOCTYPE html>
<html>
<head>
    <title>Email Retain</title>
</head>
<body>

<form method="post">

    Email:
    <input type="email" name="email"
    value="<?php if(isset($_POST['email'])) echo $_POST['email']; ?>">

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