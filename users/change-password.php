<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login'])==0)
{ 
header('location:index.php');
}
else{

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('d-m-Y h:i:s A', time());

if(isset($_POST['submit']))
{

$password = md5($_POST['password']);
$newpassword = md5($_POST['newpassword']);
$email = $_SESSION['login'];

$sql=mysqli_query($bd,"SELECT password FROM users WHERE password='$password' AND userEmail='$email'");
$row=mysqli_num_rows($sql);

if($row>0)
{
mysqli_query($bd,"UPDATE users SET password='$newpassword', updationDate='$currentTime' WHERE userEmail='$email'");
$successmsg="Password Changed Successfully !!";
}
else
{
$errormsg="Old Password not match !!";
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">
<title>CMS | Change Password</title>

<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/style-responsive.css" rel="stylesheet">

<style>

.change-card{
background:white;
max-width:500px;
width:100%;
padding:35px 40px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
margin:60px auto;
}

.card-title{
text-align:center;
font-size:26px;
font-weight:600;
margin-bottom:25px;
color:#333;
}

.card-title i{
color:#6a11cb;
margin-right:8px;
}

.form-group{
margin-bottom:20px;
}

.form-group label{
font-weight:500;
margin-bottom:6px;
display:block;
}

.form-control{
width:100%;
height:45px;
border-radius:8px;
border:1px solid #ccc;
padding:10px;
transition:0.3s;
}

.form-control:focus{
border-color:#6a11cb;
box-shadow:0 0 5px rgba(106,17,203,0.3);
outline:none;
}

.btn-update{
width:100%;
background:linear-gradient(45deg,#0992C2,#B500B2);
border:none;
color:white;
padding:12px;
font-size:16px;
border-radius:8px;
transition:0.3s;
}

.btn-update:hover{
opacity:0.9;
transform:scale(1.02);
}

</style>

<script>

function valid()
{

if(document.chngpwd.password.value=="")
{
alert("Current Password Field is Empty");
document.chngpwd.password.focus();
return false;
}

if(document.chngpwd.newpassword.value=="")
{
alert("New Password Field is Empty");
document.chngpwd.newpassword.focus();
return false;
}

if(document.chngpwd.confirmpassword.value=="")
{
alert("Confirm Password Field is Empty");
document.chngpwd.confirmpassword.focus();
return false;
}

if(document.chngpwd.newpassword.value != document.chngpwd.confirmpassword.value)
{
alert("Password and Confirm Password do not match");
document.chngpwd.confirmpassword.focus();
return false;
}

return true;

}

</script>

</head>

<body>

<section id="container">

<?php include("includes/header.php"); ?>
<?php include("includes/sidebar.php"); ?>

<section id="main-content">
<section class="wrapper">

<!-- <h3><i class="fa fa-lock"></i> Change Password</h3> -->

<div class="row mt">
<div class="col-lg-12">

<div class="change-card">

<div class="card-title">
<i class="fa fa-lock"></i> Change Password
</div>

<?php if($successmsg){ ?>

<div class="alert alert-success">
<?php echo htmlentities($successmsg); ?>
</div>

<?php } ?>

<?php if($errormsg){ ?>

<div class="alert alert-danger">
<?php echo htmlentities($errormsg); ?>
</div>

<?php } ?>

<form method="post" name="chngpwd" onSubmit="return valid();">

<div class="form-group">
<label>Current Password</label>
<input type="password" name="password" class="form-control" placeholder="Enter current password">
</div>

<div class="form-group">
<label>New Password</label>
<input type="password" name="newpassword" class="form-control" placeholder="Enter new password">
</div>

<div class="form-group">
<label>Confirm Password</label>
<input type="password" name="confirmpassword" class="form-control" placeholder="Confirm new password">
</div>

<br>

<button type="submit" name="submit" class="btn btn-update">
Update Password
</button>

</form>

</div>

</div>
</div>

</section>
</section>

<?php include("includes/footer.php"); ?>

</section>

<script src="assets/js/jquery.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/common-scripts.js"></script>

</body>
</html>

<?php } ?>