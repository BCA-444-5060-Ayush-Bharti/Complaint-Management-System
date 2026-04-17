<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0){
header('location:index.php');
exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin | Pending Complaints</title>

<style>

body{
background:#f4f6f9;
font-family:Arial;
margin:0;
}

.wrapper{
margin-left:260px;
margin-top:80px;
padding:40px;
}

.card{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

.table th{
background:#0992C2;
color:white;
padding:12px;
text-align:left;
}

.table td{
padding:10px;
border-bottom:1px solid #ddd;
}

.table tr:hover{
background:#f5f5f5;
}

.status{
background:#ff4d4d;
color:white;
padding:4px 10px;
border-radius:5px;
font-size:13px;
}

.view-btn{
background:#B500B2;
color:white;
padding:6px 12px;
border-radius:5px;
text-decoration:none;
}

.view-btn:hover{
background:#870087;
}

</style>

</head>

<body>

<?php include('include/header.php'); ?>
<?php include('include/sidebar.php'); ?>

<div class="wrapper">

<div class="card">

<h2>Pending Complaints</h2>

<table class="table">

<thead>

<tr>
<th>Complaint No</th>
<th>Complaint Title</th>
<th>Reg Date</th>
<th>Status</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php

// ✅ SIMPLE & WORKING QUERY
$query=mysqli_query($bd,"SELECT * FROM tblcomplaints WHERE status IS NULL OR status=''");

while($row=mysqli_fetch_array($query))
{
?>

<tr>

<td><?php echo htmlentities($row['complaintNumber']); ?></td>

<td>
<?php echo htmlentities($row['noc']); ?>
</td>

<td><?php echo htmlentities($row['regDate']); ?></td>

<td><span class="status">Not Process Yet</span></td>

<td>
<a class="view-btn" href="complaint-details.php?cid=<?php echo htmlentities($row['complaintNumber']); ?>">
View Details
</a>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php include('include/footer.php'); ?>

</body>

</html>