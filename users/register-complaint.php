<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login'])==0){ 
header('location:index.php');
exit();
}

if(isset($_POST['submit']))
{

$uid=$_SESSION['id'];
$category=$_POST['category'];
$subcat=$_POST['subcategory'];
$complaintype=$_POST['complaintype'];
$state=$_POST['state'];
$noc=$_POST['noc'];
$complaintdetials=$_POST['complaindetails'];

$compfile=$_FILES["compfile"]["name"];

if($compfile!=""){
move_uploaded_file($_FILES["compfile"]["tmp_name"],"complaintdocs/".$compfile);
}

$query=mysqli_query($bd,"INSERT INTO tblcomplaints
(userId,category,subcategory,complaintType,state,noc,complaintDetails,complaintFile)
VALUES
('$uid','$category','$subcat','$complaintype','$state','$noc','$complaintdetials','$compfile')");

$sql=mysqli_query($bd,"SELECT complaintNumber FROM tblcomplaints ORDER BY complaintNumber DESC LIMIT 1");
$row=mysqli_fetch_array($sql);

$complainno=$row['complaintNumber'];

echo "<script>alert('Complaint registered successfully. Your Complaint No: $complainno');</script>";

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<title>CMS | Register Complaint</title>

<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/style-responsive.css" rel="stylesheet">

<style>

.complaint-card{
background:white;
padding:40px 50px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
max-width:900px;
margin:50px auto;
}

.complaint-title{
font-size:26px;
font-weight:600;
margin-bottom:30px;
text-align:center;
color:#333;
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
}

textarea.form-control{
height:120px;
}

.form-control:focus{
border-color:#6a11cb;
box-shadow:0 0 5px rgba(106,17,203,0.3);
outline:none;
}

.btn-submit{
background:linear-gradient(45deg,#0992C2,#B500B2);
border:none;
color:white;
padding:12px 35px;
border-radius:8px;
font-size:16px;
transition:0.3s;
}

.btn-submit:hover{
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

.complaint-card{
margin:20px;
padding:25px;
}
}

</style>

<script src="assets/js/jquery.js"></script>

<script>

function getCat(val){

$.ajax({
type:"POST",
url:"getsubcat.php",
data:'catid='+val,
success:function(data){
$("#subcategory").html(data);
}
});

}

</script>

</head>

<body>

<section id="container">

<?php include("includes/header.php"); ?>
<?php include("includes/sidebar.php"); ?>

<section id="main-content">
<section class="wrapper">

<div class="complaint-card">

<div class="complaint-title">
<i class="fa fa-edit"></i> Register Complaint
</div>

<form method="post" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6">

<label>Category</label>

<select name="category" class="form-control" onChange="getCat(this.value);" required>

<option value="">Select Category</option>

<?php
$sql=mysqli_query($bd,"SELECT id,categoryName FROM category");
while($row=mysqli_fetch_array($sql))
{
?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['categoryName']; ?>
</option>

<?php } ?>

</select>

</div>


<div class="col-md-6">

<label>Sub Category</label>

<select name="subcategory" class="form-control" required>

<option value="">Select Subcategory</option>

<?php
$sql=mysqli_query($bd,"SELECT id,subcategory FROM subcategory");
while($row=mysqli_fetch_array($sql))
{
?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['subcategory']; ?>
</option>

<?php } ?>

</select>

</div>

</div>

<br>


<div class="row">

<div class="col-md-6">

<label>Complaint Type</label>

<select name="complaintype" class="form-control">

<option value="Complaint">Complaint</option>
<option value="General Query">General Query</option>
<option value="Request">Service Request</option>
<option value="Suggestion">Suggestion</option>
<option value="Feedback">Feedback</option>
<option value="Emergency">Emergency</option>
<option value="Maintenance">Maintenance Issue</option>
<option value="Billing">Billing Issue</option>
<option value="Technical">Technical Issue</option>

</select>

</div>


<div class="col-md-6">

<label>Area</label>

<select name="state" class="form-control" required>

<option value="">Select Area</option>

<?php
$sql=mysqli_query($bd,"SELECT areaName FROM area");
while($row=mysqli_fetch_array($sql))
{
?>

<option value="<?php echo $row['areaName']; ?>">
<?php echo $row['areaName']; ?>
</option>

<?php } ?>

</select>

</div>

</div>

<br>


<label>Nature of Complaint</label>

<input type="text" name="noc" class="form-control" required>

<br>


<label>Complaint Details</label>

<textarea name="complaindetails" rows="6" class="form-control" maxlength="2000" required></textarea>

<br>


<label>Complaint Related Document (optional)</label>

<input type="file" name="compfile" class="form-control">

<br><br>

<center>

<button type="submit" name="submit" class="btn btn-submit">
Submit Complaint
</button>

</center>

</form>

</div>

</section>
</section>

<?php include("includes/footer.php"); ?>

</section>

<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/common-scripts.js"></script>

</body>
</html>