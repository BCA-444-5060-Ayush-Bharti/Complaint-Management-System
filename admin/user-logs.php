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

<title>Admin | User Logs</title>

<style>

body{
background:#f4f6f9;
font-family:Arial;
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
padding:25px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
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

.success{
color:green;
font-weight:bold;
}

.failed{
color:red;
font-weight:bold;
}

</style>

</head>

<body>

<?php include('include/header.php'); ?>
<?php include('include/sidebar.php'); ?>


<div class="wrapper">

<div class="card">

<h2>User Login Logs</h2>

<table class="table">

<thead>

<tr>
<th>#</th>
<th>User Email</th>
<th>User IP</th>
<th>Login Time</th>
<th>Logout Time</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php

$query=mysqli_query($bd,"SELECT * FROM userlog");

$cnt=1;

while($row=mysqli_fetch_array($query))
{

?>

<tr>

<td><?php echo $cnt; ?></td>

<td><?php echo $row['username']; ?></td>

<td><?php echo $row['userip']; ?></td>

<td><?php echo $row['loginTime']; ?></td>

<td><?php echo $row['logout']; ?></td>

<td>

<?php
if($row['status']==1){
echo "<span class='success'>Successful</span>";
}else{
echo "<span class='failed'>Failed</span>";
}
?>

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