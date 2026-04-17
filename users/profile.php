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

$fname=$_POST['fullname'];
$contactno=$_POST['contactno'];
$address=$_POST['address'];
$state=$_POST['state'];
$country=$_POST['country'];
$pincode=$_POST['pincode'];

$query=mysqli_query($bd,"UPDATE users SET 
fullName='$fname',
contactNo='$contactno',
address='$address',
State='$state',
country='$country',
pincode='$pincode',
updationDate='$currentTime'
WHERE userEmail='".$_SESSION['login']."'");

if($query)
{
$successmsg="Profile Updated Successfully !!";
}
else
{
$errormsg="Something went wrong !!";
}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<title>CMS | User Profile</title>

<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/style-responsive.css" rel="stylesheet">

<style>

.profile-card{
background:#fff;
padding:40px 50px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
max-width:900px;
margin:50px auto;
}

.profile-title{
font-size:26px;
font-weight:600;
margin-bottom:30px;
text-align:center;
color:#333;
}

.profile-title i{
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

textarea.form-control{
height:100px;
}

.form-control:focus{
border-color:#6a11cb;
box-shadow:0 0 5px rgba(106,17,203,0.3);
outline:none;
}

.btn-update{
background:linear-gradient(45deg,#0992C2,#B500B2);
border:none;
color:white;
padding:12px 40px;
border-radius:8px;
font-size:16px;
transition:0.3s;
}

.btn-update:hover{
opacity:0.9;
transform:scale(1.03);
}

/* Layout Fix */
#main-content {
margin-left: 210px;
padding: 20px;
}

/* Mobile Fix */
@media (max-width:768px){
#main-content {
margin-left:0;
}

.profile-card{
margin:20px;
padding:25px;
}
}

</style>

</head>

<body>

<section id="container">

<?php include("includes/header.php"); ?>
<?php include("includes/sidebar.php"); ?>

<section id="main-content">
<section class="wrapper">

<div class="profile-card">

<div class="profile-title">
<i class="fa fa-user"></i> User Profile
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


<?php
$query=mysqli_query($bd,"SELECT * FROM users WHERE userEmail='".$_SESSION['login']."'");
while($row=mysqli_fetch_array($query))
{
?>


<form method="post">

<div class="row">

<div class="col-md-6">
<label>Full Name</label>
<input type="text" name="fullname"
value="<?php echo htmlentities($row['fullName']); ?>"
class="form-control">
</div>

<div class="col-md-6">
<label>Email</label>
<input type="email"
value="<?php echo htmlentities($row['userEmail']); ?>"
class="form-control" readonly>
</div>

</div>

<br>

<div class="row">

<div class="col-md-6">
<label>Contact</label>
<input type="text" name="contactno"
value="<?php echo htmlentities($row['contactNo']); ?>"
class="form-control">
</div>

<div class="col-md-6">
<label>Pincode</label>
<input type="text" name="pincode"
value="<?php echo htmlentities($row['pincode']); ?>"
class="form-control">
</div>

</div>

<br>

<div class="row">

<div class="col-md-6">
<label>State</label>

<select name="state" class="form-control">

<option value="<?php echo htmlentities($row['State']); ?>">
<?php echo htmlentities($row['State']); ?>
</option>

<?php
$sql=mysqli_query($bd,"SELECT stateName FROM state");
while($rw=mysqli_fetch_array($sql))
{

if($rw['stateName']==$row['State'])
{
continue;
}

?>

<option value="<?php echo htmlentities($rw['stateName']); ?>">
<?php echo htmlentities($rw['stateName']); ?>
</option>

<?php } ?>

</select>

</div>

<div class="col-md-6">
<label>Country</label>
<input type="text" name="country"
value="<?php echo htmlentities($row['country']); ?>"
class="form-control">
</div>

</div>

<br>

<label>Address</label>

<textarea name="address" class="form-control">
<?php echo htmlentities($row['address']); ?>
</textarea>

<br><br>

<center>

<button type="submit" name="submit" class="btn btn-update">
Update Profile
</button>

</center>

</form>

<?php } ?>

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