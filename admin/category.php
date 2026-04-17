<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0){
header('location:index.php');
exit();
}

if(isset($_POST['submit']))
{
$category=$_POST['category'];
$description=$_POST['description'];

mysqli_query($bd,"INSERT INTO category(categoryName,categoryDescription)
VALUES('$category','$description')");

$_SESSION['msg']="Category Created !!";
}

if(isset($_GET['del']))
{
mysqli_query($bd,"DELETE FROM category WHERE id='".$_GET['id']."'");
$_SESSION['delmsg']="Category deleted !!";
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin | Category</title>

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
font-weight:600;
display:block;
margin-bottom:5px;
}

.form-control{
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:6px;
}

textarea{
resize:none;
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

.alert-success{
background:#e8f5e9;
padding:10px;
border-radius:6px;
margin-bottom:15px;
}

.alert-danger{
background:#fdecea;
padding:10px;
border-radius:6px;
margin-bottom:15px;
}

.action a{
margin-right:10px;
text-decoration:none;
font-weight:bold;
color:#0992C2;
}

</style>

</head>

<body>

<?php include('include/header.php'); ?>
<?php include('include/sidebar.php'); ?>


<div class="wrapper">

<div class="card">

<h2>Add Category</h2>

<?php if(isset($_SESSION['msg'])){ ?>
<div class="alert-success">
<?php echo $_SESSION['msg']; $_SESSION['msg']=""; ?>
</div>
<?php } ?>

<form method="post">

<div class="form-group">

<label>Category Name</label>

<input type="text" name="category" class="form-control" required>

</div>

<div class="form-group">

<label>Description</label>

<textarea name="description" class="form-control" rows="4"></textarea>

</div>

<button type="submit" name="submit" class="btn">
Create
</button>

</form>

</div>


<div class="card">

<h2>Manage Categories</h2>

<table class="table">

<thead>

<tr>
<th>#</th>
<th>Category</th>
<th>Description</th>
<th>Creation Date</th>
<th>Last Updated</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php

$query=mysqli_query($bd,"SELECT * FROM category");

$cnt=1;

while($row=mysqli_fetch_array($query))
{

?>

<tr>

<td><?php echo $cnt; ?></td>

<td><?php echo $row['categoryName']; ?></td>

<td><?php echo $row['categoryDescription']; ?></td>

<td><?php echo $row['creationDate']; ?></td>

<td><?php echo $row['updationDate']; ?></td>

<td class="action">

<a href="edit-category.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="category.php?id=<?php echo $row['id']; ?>&del=delete"
onclick="return confirm('Are you sure you want to delete?')">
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