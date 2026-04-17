<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0){ 
header('location:index.php');
exit();
}

if(isset($_POST['update'])){
$complaintnumber=$_GET['cid'];
$status=$_POST['status'];
$remark=$_POST['remark'];

mysqli_query($bd, "INSERT INTO complaintremark(complaintNumber,status,remark) VALUES('$complaintnumber','$status','$remark')");
mysqli_query($bd, "UPDATE tblcomplaints SET status='$status' WHERE complaintNumber='$complaintnumber'");

echo "<script>alert('Complaint details updated successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Take Action</title>

<style>

body{
background:#f4f6f9;
font-family:Arial;
margin:0;
}

/* CARD */

.container{
max-width:500px;
margin:80px auto;
}

.card{
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 8px 25px rgba(0,0,0,0.1);
}

/* TITLE */

.card h2{
text-align:center;
margin-bottom:25px;
}

/* FORM */

.form-group{
margin-bottom:20px;
}

label{
display:block;
font-weight:500;
margin-bottom:6px;
}

.form-control{
width:100%;
padding:10px;
border-radius:6px;
border:1px solid #ccc;
font-size:14px;
}

textarea.form-control{
height:100px;
resize:none;
}

/* BUTTON */

.btn{
width:100%;
padding:12px;
background:linear-gradient(45deg,#0992C2,#B500B2);
border:none;
color:white;
border-radius:6px;
font-size:16px;
cursor:pointer;
transition:0.3s;
}

.btn:hover{
opacity:0.9;
transform:scale(1.02);
}

/* CLOSE BUTTON */

.close-btn{
margin-top:10px;
background:#777;
}

</style>

<script>
function closeWindow(){
window.close();
}
</script>

</head>

<body>

<div class="container">
<div class="card">

<h2>Take Action</h2>

<form method="post">

<div class="form-group">
<label>Complaint Number</label>
<input type="text" class="form-control" value="<?php echo htmlentities($_GET['cid']); ?>" readonly>
</div>

<div class="form-group">
<label>Status</label>
<select name="status" class="form-control" required>
<option value="">Select Status</option>
<option value="in process">In Process</option>
<option value="closed">Closed</option>
</select>
</div>

<div class="form-group">
<label>Remark</label>
<textarea name="remark" class="form-control" required></textarea>
</div>

<button type="submit" name="update" class="btn">Update Complaint</button>

<button type="button" class="btn close-btn" onclick="closeWindow()">Close</button>

</form>

</div>
</div>

</body>
</html>