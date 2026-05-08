<?php
include('auth.php');

if(isset($_POST['submit']))
{
    $filename = $_FILES['photo']['name'];
    $tmpname = $_FILES['photo']['tmp_name'];

    move_uploaded_file($tmpname,
    "uploads/".$filename);

    $_SESSION['user']['photo'] = $filename;

    echo "Profile Picture Updated!";
}

include('header.php');
?>

<form method="post" enctype="multipart/form-data">

<input type="file" name="photo">

<br><br>

<input type="submit" name="submit" value="Submit">

</form>

<?php include('footer.php'); ?>