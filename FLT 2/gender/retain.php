<!DOCTYPE html>
<html>
<head>
    <title>Gender Retain</title>
</head>
<body>

<form method="post">

<input type="radio" name="gender" value="Male"
<?php if(isset($_POST['gender']) && $_POST['gender']=="Male") echo "checked"; ?>>
Male

<input type="radio" name="gender" value="Female"
<?php if(isset($_POST['gender']) && $_POST['gender']=="Female") echo "checked"; ?>>
Female

<input type="radio" name="gender" value="Other"
<?php if(isset($_POST['gender']) && $_POST['gender']=="Other") echo "checked"; ?>>
Other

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