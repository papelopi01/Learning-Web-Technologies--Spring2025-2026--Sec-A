<?php
include('auth.php');

$message = "";

if(isset($_POST['submit']))
{
    $current = $_POST['current'];
    $new = $_POST['new'];
    $retype = $_POST['retype'];

    if($current == $_SESSION['user']['password'])
    {
        if($new == $retype)
        {
            $_SESSION['user']['password'] = $new;
            $message = "Password Changed Successfully!";
        }
        else
        {
            $message = "New Passwords do not match!";
        }
    }
    else
    {
        $message = "Current Password Incorrect!";
    }
}

include('header.php');
?>

<form method="post">

Current Password:
<input type="password" name="current">

<br><br>

New Password:
<input type="password" name="new">

<br><br>

Retype New Password:
<input type="password" name="retype">

<br><br>

<input type="submit" name="submit" value="Submit">

</form>

<?php echo $message; ?>

<?php include('footer.php'); ?>