<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0){
    header('location:index.php');
    exit();
}

// ADD AREA
if(isset($_POST['submit'])){
    $area = $_POST['area'];
    $description = $_POST['description'];

    mysqli_query($bd,"INSERT INTO area(areaName,areaDescription)
    VALUES('$area','$description')");

    $_SESSION['msg']="Area added Successfully !!";
}

// DELETE AREA
if(isset($_GET['del'])){
    $id = $_GET['id'];
    mysqli_query($bd,"DELETE FROM area WHERE id='$id'");
    $_SESSION['delmsg']="Area deleted !!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin | Area</title>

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
margin-bottom:30px;
}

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

.btn{
background:linear-gradient(90deg,#0992C2,#B500B2);
border:none;
color:white;
padding:10px 20px;
border-radius:6px;
cursor:pointer;
}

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

<!-- ADD AREA -->
<div class="card">

<h2>Add Area</h2>

<?php if(isset($_SESSION['msg'])){ ?>
<div class="alert">
<?php echo $_SESSION['msg']; $_SESSION['msg']=""; ?>
</div>
<?php } ?>

<form method="post">

<div class="form-group">
<label>Area / Locality</label>
<input type="text" name="area" class="form-control" required>
</div>

<div class="form-group">
<label>Description</label>
<textarea name="description" class="form-control" rows="4"></textarea>
</div>

<button type="submit" name="submit" class="btn">Create</button>

</form>
</div>

<!-- MANAGE AREA -->
<div class="card">

<h2>Manage Areas</h2>

<?php if(isset($_SESSION['delmsg'])){ ?>
<div class="alert">
<?php echo $_SESSION['delmsg']; $_SESSION['delmsg']=""; ?>
</div>
<?php } ?>

<table class="table">

<thead>
<tr>
<th>#</th>
<th>Area</th>
<th>Description</th>
<th>Creation Date</th>
<th>Last Updated</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$query=mysqli_query($bd,"SELECT * FROM area");
$cnt=1;

while($row=mysqli_fetch_array($query))
{
?>

<tr>
<td><?php echo $cnt; ?></td>
<td><?php echo $row['areaName']; ?></td>
<td><?php echo $row['areaDescription']; ?></td>
<td><?php echo $row['postingDate']; ?></td>
<td><?php echo $row['updationDate']; ?></td>

<td class="action">

<a href="edit-area.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="area.php?id=<?php echo $row['id']; ?>&del=delete"
onclick="return confirm('Delete this area?')">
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