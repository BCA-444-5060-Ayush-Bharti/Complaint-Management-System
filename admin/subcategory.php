<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0){
header('location:index.php');
exit();
}

if(isset($_POST['submit'])){
$category=$_POST['category'];
$subcat=$_POST['subcategory'];

mysqli_query($bd,"INSERT INTO subcategory(categoryid,subcategory)
VALUES('$category','$subcat')");

$_SESSION['msg']="SubCategory Created !!";
}

if(isset($_GET['del'])){
mysqli_query($bd,"DELETE FROM subcategory WHERE id='".$_GET['id']."'");
$_SESSION['delmsg']="SubCategory deleted !!";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin | Sub Category</title>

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
margin-bottom:30px;
}

/* FORM */

.form-group{
margin-bottom:15px;
}

.form-group label{
display:block;
font-weight:600;
margin-bottom:5px;
}

.form-control{
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:6px;
}

/* BUTTON */

.btn{
background:linear-gradient(90deg,#0992C2,#B500B2);
border:none;
color:white;
padding:10px 20px;
border-radius:6px;
cursor:pointer;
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

/* ALERT */

.alert{
background:#e8f5e9;
padding:10px;
border-radius:6px;
margin-bottom:15px;
}

.action a{
margin-right:10px;
text-decoration:none;
color:#0992C2;
font-weight:bold;
}

</style>

</head>

<body>

<?php include('include/header.php'); ?>
<?php include('include/sidebar.php'); ?>

<div class="wrapper">

<div class="card">

<h2>Add Sub Category</h2>

<?php if(isset($_SESSION['msg'])){ ?>
<div class="alert">
<?php echo $_SESSION['msg']; $_SESSION['msg']=""; ?>
</div>
<?php } ?>

<form method="post">

<div class="form-group">

<label>Category</label>

<select name="category" class="form-control" required>

<option value="">Select Category</option>

<?php
$query=mysqli_query($bd,"SELECT * FROM category");
while($row=mysqli_fetch_array($query))
{
?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['categoryName']; ?>
</option>

<?php } ?>

</select>

</div>


<div class="form-group">

<label>Sub Category Name</label>

<input type="text" name="subcategory" class="form-control" required>

</div>

<button type="submit" name="submit" class="btn">
Create
</button>

</form>

</div>



<div class="card">

<h2>Manage Sub Categories</h2>

<table class="table">

<thead>

<tr>
<th>#</th>
<th>Category</th>
<th>SubCategory</th>
<th>Creation Date</th>
<th>Last Updated</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php

$query=mysqli_query($bd,"
SELECT subcategory.id,
category.categoryName,
subcategory.subcategory,
subcategory.creationDate,
subcategory.updationDate
FROM subcategory
JOIN category ON category.id=subcategory.categoryid
");

$cnt=1;

while($row=mysqli_fetch_array($query))
{

?>

<tr>

<td><?php echo $cnt; ?></td>

<td><?php echo $row['categoryName']; ?></td>

<td><?php echo $row['subcategory']; ?></td>

<td><?php echo $row['creationDate']; ?></td>

<td><?php echo $row['updationDate']; ?></td>

<td class="action">

<a href="edit-subcategory.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="subcategory.php?id=<?php echo $row['id']; ?>&del=delete"
onclick="return confirm('Delete this subcategory?')">
Delete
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