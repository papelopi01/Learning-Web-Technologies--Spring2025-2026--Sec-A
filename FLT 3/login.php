<?php
session_start();

$error = "";

if(isset($_POST['submit']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(isset($_SESSION['registered_user']))
    {
        $user = $_SESSION['registered_user'];

        if($username == $user['username'] &&
           $password == $user['password'])
        {
            $_SESSION['user'] = $user;

            if(isset($_POST['remember']))
            {
                setcookie("username", $username, time()+3600);
            }

            header("location: dashboard.php");
        }
        else
        {
            $error = "Invalid Username or Password";
        }
    }
}
?>

<?php include('header.php'); ?>

<form method="post">

<fieldset>
<legend>LOGIN</legend>

User Name:
<input type="text" name="username"
value="<?php
if(isset($_COOKIE['username']))
{
    echo $_COOKIE['username'];
}
?>">

<br><br>

Password:
<input type="password" name="password">

<br><br>

<input type="checkbox" name="remember">Remember Me

<br><br>

<input type="submit" name="submit" value="Submit">

<a href="forgotPassword.php">Forgot Password?</a>

<br><br>

<?php echo $error; ?>

</fieldset>

</form>

<?php include('footer.php'); ?>