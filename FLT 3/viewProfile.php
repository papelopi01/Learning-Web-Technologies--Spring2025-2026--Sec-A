<?php
include('auth.php');
include('header.php');

$user = $_SESSION['user'];
?>

<h2>PROFILE</h2>

Name: <?php echo $user['name']; ?><br><br>
Email: <?php echo $user['email']; ?><br><br>
Gender: <?php echo $user['gender']; ?><br><br>
DOB: <?php echo $user['dob']; ?><br><br>

<?php include('footer.php'); ?>