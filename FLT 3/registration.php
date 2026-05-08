<?php
session_start();

if(isset($_POST['submit']))
{
    $user = [
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'username' => $_POST['username'],
        'password' => $_POST['password'],
        'gender' => $_POST['gender'],
        'dob' => $_POST['dob']
    ];

    $_SESSION['registered_user'] = $user;

    echo "Registration Successful!";
}
?>

<?php include('header.php'); ?>

<form method="post">

<fieldset>
<legend>REGISTRATION</legend>

Name:
<input type="text" name="name"><br><br>

Email:
<input type="email" name="email"><br><br>

User Name:
<input type="text" name="username"><br><br>

Password:
<input type="password" name="password"><br><br>

Confirm Password:
<input type="password" name="confirm"><br><br>

Gender:
<input type="radio" name="gender" value="Male">Male
<input type="radio" name="gender" value="Female">Female
<input type="radio" name="gender" value="Other">Other

<br><br>

Date of Birth:
<input type="date" name="dob">

<br><br>

<input type="submit" name="submit" value="Submit">

</fieldset>

</form>

<?php include('footer.php'); ?>