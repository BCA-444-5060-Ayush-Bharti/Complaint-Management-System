<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0){
header('location:index.php');
exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<title>Admin | Closed Complaints</title>

<style>

body{
background:#f4f6f9;
font-family:Arial, Helvetica, sans-serif;
margin:0;
}

/* WRAPPER */
.wrapper{
margin-left:260px;
margin-top:80px;
padding:40px;
}

/* CARD */
.card{
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

/* TABLE */
.table{
width:100%;
border-collapse:collapse;
margin-top:10px;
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

/* STATUS */
.status{
background:#28a745;
color:white;
padding:5px 10px;
border-radius:5px;
font-size:12px;
}

/* BUTTON */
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

<h2>Closed Complaints</h2>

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

$query=mysqli_query($bd,"
SELECT * FROM tblcomplaints
WHERE LOWER(status)='closed'
");

while($row=mysqli_fetch_array($query))
{
?>

<tr>

<td><?php echo htmlentities($row['complaintNumber']); ?></td>

<td>
<?php 
// Short title (optional)
echo substr(htmlentities($row['noc']),0,60).'...'; 
?>
</td>

<td><?php echo htmlentities($row['regDate']); ?></td>

<td><span class="status">Closed</span></td>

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