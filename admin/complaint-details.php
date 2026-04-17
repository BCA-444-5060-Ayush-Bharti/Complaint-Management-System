<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0){
header('location:index.php');
exit();
}

$cid = intval($_GET['cid']);
?>

<!DOCTYPE html>
<html>
<head>
<title>Complaint Details</title>

<style>
.main-content{
margin-left:260px;
padding:40px;
margin-top:70px;
}
.card{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
}
table{
width:100%;
border-collapse:collapse;
}
table td{
padding:12px;
border-bottom:1px solid #eee;
}
.btn{
padding:8px 15px;
border:none;
background:linear-gradient(90deg,#0992C2,#B500B2);
color:white;
border-radius:6px;
cursor:pointer;
}
</style>
</head>

<body>

<?php include('include/header.php');?>
<?php include('include/sidebar.php');?>

<div class="main-content">
<div class="card">

<h2>Complaint Details</h2>

<table>

<?php
$query=mysqli_query($bd,"SELECT tblcomplaints.*, users.fullName as name, category.categoryName as catname 
FROM tblcomplaints
LEFT JOIN users ON users.id=tblcomplaints.userId
LEFT JOIN category ON category.id=tblcomplaints.category
WHERE tblcomplaints.complaintNumber='$cid'");

while($row=mysqli_fetch_array($query))
{
?>

<tr>
<td><b>Complaint Number</b></td>
<td><?php echo $row['complaintNumber']; ?></td>

<td><b>Complainant Name</b></td>
<td><?php echo ($row['name']) ? $row['name'] : 'User Not Found'; ?></td>
</tr>

<tr>
<td><b>Category</b></td>
<td><?php echo $row['catname']; ?></td>

<td><b>SubCategory</b></td>
<td><?php echo $row['subcategory']; ?></td>
</tr>

<tr>
<td><b>Complaint Type</b></td>
<td><?php echo $row['complaintType']; ?></td>

<td><b>Area</b></td>
<td><?php echo $row['state']; ?></td>
</tr>

<tr>
<td><b>Nature of Complaint</b></td>
<td colspan="3"><?php echo $row['noc']; ?></td>
</tr>

<tr>
<td><b>Complaint Details</b></td>
<td colspan="3"><?php echo $row['complaintDetails']; ?></td>
</tr>

<tr>
<td><b>Status</b></td>
<td colspan="3">
<?php echo ($row['status']=="") ? "Not Process Yet" : $row['status']; ?>
</td>
</tr>

<tr>
<td>
<?php if($row['status']!="Closed"){ ?>
<a href="updatecomplaint.php?cid=<?php echo $row['complaintNumber']; ?>">
<button class="btn">Take Action</button>
</a>
<?php } ?>
</td>
</tr>

<?php } ?>

</table>

</div>
</div>

<?php include('include/footer.php');?>

</body>
</html>