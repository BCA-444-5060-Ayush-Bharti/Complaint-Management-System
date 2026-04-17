<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0){
header('location:index.php');
exit();
}

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('d-m-Y h:i:s A');
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<title>Admin | Manage Users</title>

<style>

body{
background:#f4f6f9;
font-family:Arial, Helvetica, sans-serif;
margin:0;
}

/* PAGE WRAPPER */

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

/* TITLE */

.card h2{
margin-bottom:20px;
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

/* BUTTON */

.view-btn{
background:#0992C2;
color:white;
border:none;
padding:6px 12px;
border-radius:5px;
cursor:pointer;
font-size:13px;
text-decoration:none;
}

.view-btn:hover{
background:#077aa1;
}

</style>

<script>

function popUpWindow(url){
window.open(url,'popup','width=600,height=600,scrollbars=yes');
}

</script>

</head>

<body>

<?php include('include/header.php'); ?>
<?php include('include/sidebar.php'); ?>


<div class="wrapper">

<div class="card">

<h2>Manage Users</h2>

<table class="table">

<thead>

<tr>
<th>#</th>
<th>Name</th>
<th>Email</th>
<th>Contact No</th>
<th>Reg Date</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php 

$query=mysqli_query($bd,"SELECT * FROM users");

$cnt=1;

while($row=mysqli_fetch_array($query))
{

?>

<tr>

<td><?php echo htmlentities($cnt); ?></td>

<td><?php echo htmlentities($row['fullName']); ?></td>

<td><?php echo htmlentities($row['userEmail']); ?></td>

<td><?php echo htmlentities($row['contactNo']); ?></td>

<td><?php echo htmlentities($row['regDate']); ?></td>

<td>

<a class="view-btn"
onclick="popUpWindow('userprofile.php?uid=<?php echo htmlentities($row['id']); ?>')">
View Details
</a>

</td>

</tr>

<?php $cnt++; } ?>

</tbody>

</table>

</div>

</div>

<?php include('include/footer.php'); ?>

</body>
</html>