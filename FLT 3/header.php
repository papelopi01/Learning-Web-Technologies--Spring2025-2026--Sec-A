<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>XCompany</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h2>XCompany</h2>

    <?php
    if(isset($_SESSION['user']))
    {
        echo "Logged in as ".$_SESSION['user']['username'];
        echo ' | <a href="logout.php">Logout</a>';
    }
    else
    {
        echo '
        <a href="publicHome.php">Home</a> |
        <a href="login.php">Login</a> |
        <a href="registration.php">Registration</a>';
    }
    ?>
</div>
<hr>