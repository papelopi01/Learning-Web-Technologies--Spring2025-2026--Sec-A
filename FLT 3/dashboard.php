<?php
include('auth.php');
include('header.php');
?>

<table border="1" width="100%">

<tr>
<td width="20%">

<h3>Account</h3>

<ul>
<li><a href="dashboard.php">Dashboard</a></li>
<li><a href="viewProfile.php">View Profile</a></li>
<li><a href="editProfile.php">Edit Profile</a></li>
<li><a href="changeProfilePicture.php">Change Profile Picture</a></li>
<li><a href="changePassword.php">Change Password</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>

</td>

<td>

<h2>Welcome <?php echo $_SESSION['user']['name']; ?></h2>

</td>
</tr>

</table>

<?php include('footer.php'); ?>