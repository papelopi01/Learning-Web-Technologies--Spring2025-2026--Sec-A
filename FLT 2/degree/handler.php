<!DOCTYPE html>
<html>
<head>
    <title>Degree Handler</title>
</head>
<body>

<form method="post">

<input type="checkbox" name="degree[]" value="SSC"> SSC
<input type="checkbox" name="degree[]" value="HSC"> HSC
<input type="checkbox" name="degree[]" value="BSc"> BSc
<input type="checkbox" name="degree[]" value="MSc"> MSc

<br><br>

<input type="submit" value="Submit">

</form>

<?php

if(isset($_POST['degree']))
{
    echo "Selected Degrees:<br>";

    foreach($_POST['degree'] as $d)
    {
        echo $d . "<br>";
    }
}

?>

</body>
</html>