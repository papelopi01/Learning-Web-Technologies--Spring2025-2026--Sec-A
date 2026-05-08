<?php
session_start();

$message = "";

if(isset($_POST['submit']))
{
    $email = $_POST['email'];

    if($email == $_SESSION['registered_user']['email'])
    {
        $message = "Your password is: ".
        $_SESSION['registered_user']['password'];
    }
    else
    {
        $message = "Email not found!";
    }
}
?>

<?php include('header.php'); ?>

<form method="post">

<fieldset>
<legend>FORGOT PASSWORD</legend>

Enter Email:
<input type="email" name="email">

<br><br>

<input type="submit" name="submit" value="Submit">

</fieldset>

</form>

<?php echo $message; ?>

<?php include('footer.php'); ?>