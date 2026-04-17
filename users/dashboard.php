<?php 
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login'])==0){ 
header('location:index.php');
exit();
}

$userId=$_SESSION['id'];

/* COUNT COMPLAINTS */

$q1=mysqli_query($bd,"SELECT COUNT(*) as total FROM tblcomplaints 
WHERE userId='$userId' AND status IS NULL");
$r1=mysqli_fetch_assoc($q1);
$notProcessed=$r1['total'];

$q2=mysqli_query($bd,"SELECT COUNT(*) as total FROM tblcomplaints 
WHERE userId='$userId' AND status='in Process'");
$r2=mysqli_fetch_assoc($q2);
$inProcess=$r2['total'];

$q3=mysqli_query($bd,"SELECT COUNT(*) as total FROM tblcomplaints 
WHERE userId='$userId' AND status='closed'");
$r3=mysqli_fetch_assoc($q3);
$closed=$r3['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CMS | Dashboard</title>

<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/style-responsive.css" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

.dashboard-cards{
display:flex;
gap:25px;
flex-wrap:wrap;
margin-bottom:40px;
}

.stat-card{
flex:1;
min-width:220px;
padding:30px;
border-radius:12px;
color:white;
font-size:18px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
transition:0.3s;
}

.stat-card:hover{
transform:translateY(-8px);
box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

.card-red{
background:linear-gradient(45deg,#ff6b6b,#ff9f43);
}

.card-blue{
background:linear-gradient(45deg,#4facfe,#00f2fe);
}

.card-green{
background:linear-gradient(45deg,#43e97b,#38f9d7);
}

.stat-card h2{
font-size:40px;
margin-bottom:5px;
}

.chart-box{
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.chart-container{
height:350px;
}

</style>

</head>

<body>

<section id="container">

<?php include("includes/header.php"); ?>
<?php include("includes/sidebar.php"); ?>

<section id="main-content">
<section class="wrapper">

<h3><i class="fa fa-dashboard"></i> Dashboard</h3>

<!-- STAT CARDS -->

<div class="dashboard-cards">

<div class="stat-card card-red">
<h2><?php echo $notProcessed ?></h2>
<p>Not Processed Complaints</p>
</div>

<div class="stat-card card-blue">
<h2><?php echo $inProcess ?></h2>
<p>Complaints In Process</p>
</div>

<div class="stat-card card-green">
<h2><?php echo $closed ?></h2>
<p>Closed Complaints</p>
</div>

</div>


<!-- CHART -->

<div class="chart-box">

<h4>Complaints Overview</h4>

<div class="chart-container">
<canvas id="complaintChart"></canvas>
</div>

</div>

</section>
</section>

<?php include("includes/footer.php"); ?>

</section>

<script src="assets/js/jquery.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/common-scripts.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function(){

const ctx=document.getElementById('complaintChart');

new Chart(ctx,{

type:'doughnut',

data:{

labels:['Not Processed','In Process','Closed'],

datasets:[{

data:[
<?php echo $notProcessed ?>,
<?php echo $inProcess ?>,
<?php echo $closed ?>
],

backgroundColor:[
'#ff6b6b',
'#4facfe',
'#43e97b'
],

borderWidth:0

}]

},

options:{
responsive:true,
maintainAspectRatio:false,
plugins:{
legend:{
position:'bottom'
}
}
}

});

});

</script>

</body>
</html>