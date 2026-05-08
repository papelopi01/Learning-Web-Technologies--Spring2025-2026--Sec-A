<?php
include('auth.php');

if(isset($_POST['submit']))
{
    $_SESSION['user']['name'] = $_POST['name'];
    $_SESSION['user']['email'] = $_POST['email'];
    $_SESSION['user']['gender'] = $_POST['gender'];
    $_SESSION['user']['dob'] = $_POST['dob'];

    echo "Profile Updated!";
}

$user = $_SESSION['user'];

include('header.php');
?>

<form method="post">

Name:
<input type="text" name="name"
value="<?php echo $user['name']; ?>">

<br><br>

Email:
<input type="email" name="email"
value="<?php echo $user['email']; ?>">

<br><br>

Gender:
<input type="radio" name="gender" value="Male">Male
<input type="radio" name="gender" value="Female">Female

<br><br>

DOB:
<input type="date" name="dob"
value="<?php echo $user['dob']; ?>">

<br><br>

<input type="submit" name="submit" value="Submit">

</form>

<?php include('footer.php'); ?>