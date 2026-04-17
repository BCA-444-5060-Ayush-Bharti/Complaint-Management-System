<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0){
header('location:index.php');
exit();
}

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('d-m-Y h:i:s A');

if(isset($_POST['submit'])){

$sql=mysqli_query($bd,"SELECT password FROM admin 
WHERE password='".md5($_POST['password'])."' 
AND username='".$_SESSION['alogin']."'");

$num=mysqli_fetch_array($sql);

if($num>0){

mysqli_query($bd,"UPDATE admin SET 
password='".md5($_POST['newpassword'])."',
updationDate='$currentTime'
WHERE username='".$_SESSION['alogin']."'");

$msg="Password Changed Successfully !!";

}else{
$msg="Old Password not match !!";
}
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin | Change Password</title>

<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="images/icons/css/font-awesome.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
font-family:Arial, Helvetica, sans-serif;
}

/* PAGE CONTENT */

.page-content{
margin-left:260px;
margin-top:80px;
padding:40px;
}

/* CARD */

.card{
background:white;
padding:35px;
border-radius:12px;
box-shadow:0 8px 25px rgba(0,0,0,0.08);
max-width:500px;
}

/* TITLE */

.card h3{
margin-bottom:25px;
font-weight:600;
}

/* FORM */

.form-group{
margin-bottom:18px;
}

.form-group label{
display:block;
font-weight:600;
margin-bottom:6px;
}

/* INPUT */

.form-control{
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:6px;
outline:none;
transition:0.3s;
}

.form-control:focus{
border-color:#0992C2;
box-shadow:0 0 5px rgba(9,146,194,0.3);
}

/* BUTTON */

.btn-update{
background:linear-gradient(90deg,#0992C2,#B500B2);
border:none;
color:white;
padding:10px 22px;
border-radius:6px;
cursor:pointer;
font-size:14px;
}

.btn-update:hover{
opacity:0.9;
}

/* ALERT */

.alert{
background:#e8f5e9;
padding:10px 15px;
border-radius:6px;
margin-bottom:20px;
color:#2e7d32;
}

</style>


<script>

function valid(){

if(document.chngpwd.password.value==""){
alert("Current Password Field is Empty");
return false;
}

if(document.chngpwd.newpassword.value==""){
alert("New Password Field is Empty");
return false;
}

if(document.chngpwd.confirmpassword.value==""){
alert("Confirm Password Field is Empty");
return false;
}

if(document.chngpwd.newpassword.value!=document.chngpwd.confirmpassword.value){
alert("Password and Confirm Password do not match");
return false;
}

return true;

}

</script>

</head>


<body>

<?php include('include/header.php'); ?>
<?php include('include/sidebar.php'); ?>


<div class="page-content">

<div class="card">

<h3>Admin Change Password</h3>

<?php if(isset($msg)){ ?>

<div class="alert alert-info">
<?php echo $msg; ?>
</div>

<?php } ?>


<form name="chngpwd" method="post" onSubmit="return valid();">

<div class="form-group">

<label>Current Password</label>

<input type="password" name="password" class="form-control" required>

</div>


<div class="form-group">

<label>New Password</label>

<input type="password" name="newpassword" class="form-control" required>

</div>


<div class="form-group">

<label>Confirm Password</label>

<input type="password" name="confirmpassword" class="form-control" required>

</div>


<button type="submit" name="submit" class="btn-update">
Update Password
</button>

</form>

</div>

</div>


<?php include('include/footer.php'); ?>

</body>
</html>