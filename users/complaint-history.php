<?php 
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login'])==0)
{ 
header('location:index.php');
exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<title>CMS | Complaint History</title>

<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/style-responsive.css" rel="stylesheet">

<style>

/* CARD CONTAINER */

.history-card{
background:white;
padding:35px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
margin-top:20px;
}


/* TABLE HEADER GRADIENT */

.table thead{
background:linear-gradient(45deg,#0992C2,#B500B2);
color:white;
}


/* ROW HOVER */

.table tbody tr{
transition:0.25s;
}

.table tbody tr:hover{
background:#f9fbff;
transform:scale(1.01);
}


/* STATUS BADGES */

.status-badge{
padding:6px 14px;
border-radius:20px;
font-size:12px;
font-weight:600;
}

.pending{
background:#ffe5e5;
color:#ff4d4d;
}

.process{
background:#fff4e5;
color:#f39c12;
}

.closed{
background:#e5fff1;
color:#2ecc71;
}


/* VIEW BUTTON */

.btn-view{
background:linear-gradient(45deg,#0992C2,#B500B2);
border:none;
color:white;
padding:6px 16px;
border-radius:6px;
font-size:13px;
transition:0.3s;
}

.btn-view:hover{
opacity:0.9;
transform:translateY(-1px);
}

</style>

</head>

<body>

<section id="container">

<?php include("includes/header.php"); ?>
<?php include("includes/sidebar.php"); ?>

<section id="main-content">
<section class="wrapper">

<h3><i class="fa fa-history"></i> Complaint History</h3>

<div class="history-card">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>Complaint No</th>
<th>Registered Date</th>
<th>Last Updated</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php 

$query=mysqli_query($bd,"SELECT * FROM tblcomplaints 
WHERE userId='".$_SESSION['id']."' 
ORDER BY complaintNumber DESC");

while($row=mysqli_fetch_array($query))
{

$status=$row['status'];

?>

<tr>

<td><?php echo htmlentities($row['complaintNumber']); ?></td>

<td><?php echo htmlentities($row['regDate']); ?></td>

<td><?php echo htmlentities($row['lastUpdationDate']); ?></td>

<td>

<?php

if($status=="" || $status=="NULL")
{
echo "<span class='badge-status status-pending'>Not Processed</span>";
}

elseif($status=="in process")
{
echo "<span class='badge-status status-process'>In Process</span>";
}

else
{
echo "<span class='badge-status status-closed'>Closed</span>";
}

?>

</td>

<td>

<a href="complaint-details.php?cid=<?php echo $row['complaintNumber']; ?>">

<button class="btn-view">
View Details
</button>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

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