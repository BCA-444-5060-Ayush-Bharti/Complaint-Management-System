<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0){
    header('location:index.php');
    exit();
}

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('d-m-Y h:i:s A', time());

// UPDATE AREA
if(isset($_POST['submit'])){
    $area = $_POST['area'];
    $description = $_POST['description'];
    $id = intval($_GET['id']);

    mysqli_query($bd, "UPDATE area 
        SET areaName='$area', 
            areaDescription='$description', 
            updationDate='$currentTime' 
        WHERE id='$id'");

    $_SESSION['msg']="Area Updated Successfully !!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Admin | Edit Area</title>

<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

<style>
body{
background:#f4f6f9;
font-family:Arial;
margin:0;
}

/* WRAPPER */
.wrapper{
margin-left:260px;
margin-top:80px;
padding:30px;
}

/* CARD */
.form-card{
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
max-width:600px;
margin:auto;
}

/* TITLE */
.form-title{
font-size:24px;
font-weight:600;
margin-bottom:20px;
color:#333;
}

/* FORM */
.form-group{
margin-bottom:18px;
}

.form-group label{
font-weight:600;
display:block;
margin-bottom:6px;
color:#444;
}

.form-control{
width:100%;
padding:12px;
border-radius:8px;
border:1px solid #ccc;
transition:0.3s;
}

.form-control:focus{
border-color:#B500B2;
box-shadow:0 0 8px rgba(181,0,178,0.3);
outline:none;
}

/* BUTTON */
.btn-custom{
background:linear-gradient(90deg,#0992C2,#B500B2);
border:none;
color:white;
padding:12px 25px;
border-radius:8px;
font-weight:600;
transition:0.3s;
}

.btn-custom:hover{
transform:scale(1.05);
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

/* ALERT */
.alert{
background:#e8f5e9;
padding:10px;
border-radius:6px;
margin-bottom:15px;
}
</style>

</head>

<body>

<?php include('include/header.php'); ?>
<?php include('include/sidebar.php'); ?>

<div class="wrapper">

<div class="form-card">

<div class="form-title">Edit Area</div>

<?php if(isset($_SESSION['msg'])){ ?>
<div class="alert">
<?php echo $_SESSION['msg']; $_SESSION['msg']=""; ?>
</div>
<?php } ?>

<form method="post">

<?php
$id = intval($_GET['id']);
$query = mysqli_query($bd, "SELECT * FROM area WHERE id='$id'");
while($row = mysqli_fetch_array($query))
{
?>

<div class="form-group">
<label>Area Name</label>
<input type="text" name="area" class="form-control"
value="<?php echo htmlentities($row['areaName']); ?>" required>
</div>

<div class="form-group">
<label>Description</label>
<textarea name="description" class="form-control" rows="4"><?php echo htmlentities($row['areaDescription']); ?></textarea>
</div>

<?php } ?>

<button type="submit" name="submit" class="btn-custom">
Update Area
</button>

</form>

</div>

</div>

<?php include('include/footer.php'); ?>

<script src="scripts/jquery-1.9.1.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>

</body>
</html>