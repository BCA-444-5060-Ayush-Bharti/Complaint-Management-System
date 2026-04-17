<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0){
header('location:index.php');
exit();
}

if(isset($_POST['submit']))
{

$catcode=$_POST['catcode'];
$catname=$_POST['catname'];
$description=$_POST['description'];

$query=mysqli_query($bd,"INSERT INTO category(categoryCode,categoryName,description)
VALUES('$catcode','$catname','$description')");

if($query){
$msg="Category Created Successfully";
}else{
$msg="Something went wrong";
}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<title>Admin | Add Category</title>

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
max-width:600px;
}

/* TITLE */

.card h2{
margin-bottom:20px;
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
outline:none;
}

.form-control:focus{
border-color:#0992C2;
box-shadow:0 0 5px rgba(9,146,194,0.3);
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

.btn:hover{
opacity:0.9;
}

/* ALERT */

.alert{
background:#e8f5e9;
padding:10px 15px;
border-radius:6px;
margin-bottom:20px;
color:#2e7d32;
}

</style>

</head>

<body>

<?php include('include/header.php'); ?>
<?php include('include/sidebar.php'); ?>


<div class="wrapper">

<div class="card">

<h2>Add Category</h2>

<?php if(isset($msg)){ ?>
<div class="alert"><?php echo $msg; ?></div>
<?php } ?>

<form method="post">

<div class="form-group">

<label>Category Code</label>

<input type="text" name="catcode" class="form-control" required>

</div>


<div class="form-group">

<label>Category Name</label>

<input type="text" name="catname" class="form-control" required>

</div>


<div class="form-group">

<label>Description</label>

<textarea name="description" class="form-control"></textarea>

</div>


<button type="submit" name="submit" class="btn">
Create Category
</button>

</form>

</div>

</div>

<?php include('include/footer.php'); ?>

</body>
</html>