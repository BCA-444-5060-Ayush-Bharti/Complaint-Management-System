<style>

/* SIDEBAR */

.admin-sidebar{
position:fixed;
top:60px;
left:0;
width:240px;
height:calc(100vh - 60px);
background:linear-gradient(180deg,#0992C2,#B500B2);
padding:20px 10px;
overflow-y:auto;
}

/* MENU LIST */

.admin-sidebar ul{
list-style:none;
padding:0;
margin:0;
}

.admin-sidebar li{
margin-bottom:8px;
}

/* MENU LINK */

.admin-sidebar a{
display:flex;
justify-content:space-between;
align-items:center;
padding:12px 14px;
background:rgba(255,255,255,0.15);
color:white;
text-decoration:none;
border-radius:8px;
transition:0.3s;
font-size:14px;
}

.admin-sidebar a:hover{
background:rgba(255,255,255,0.35);
transform:translateX(4px);
}

/* SUB MENU */

.sub-menu{
display:none;
margin-top:6px;
padding-left:10px;
}

.sub-menu a{
background:rgba(255,255,255,0.10);
font-size:13px;
}

/* BADGE */

.badge{
background:white;
color:#333;
padding:3px 8px;
border-radius:10px;
font-size:11px;
}

</style>



<div class="admin-sidebar">

<ul>

<li>

<a href="#" onclick="toggleMenu()">

<span>Manage Complaint</span>
<span>▼</span>

</a>

<ul id="complaintMenu" class="sub-menu">

<li>

<a href="notprocess-complaint.php">

<span>Not Process</span>

<?php
$rt=mysqli_query($bd,"SELECT * FROM tblcomplaints WHERE status IS NULL");
$num=mysqli_num_rows($rt);
?>

<span class="badge"><?php echo $num; ?></span>

</a>

</li>


<li>

<a href="inprocess-complaint.php">

<span>Pending</span>

<?php
$status="in Process";
$rt=mysqli_query($bd,"SELECT * FROM tblcomplaints WHERE status='$status'");
$num=mysqli_num_rows($rt);
?>

<span class="badge"><?php echo $num; ?></span>

</a>

</li>


<li>

<a href="closed-complaint.php">

<span>Closed</span>

<?php
$status="closed";
$rt=mysqli_query($bd,"SELECT * FROM tblcomplaints WHERE status='$status'");
$num=mysqli_num_rows($rt);
?>

<span class="badge"><?php echo $num; ?></span>

</a>

</li>

</ul>

</li>


<li>
<a href="manage-users.php">Manage Users</a>
</li>

<li>
<a href="category.php">Add Category</a>
</li>

<li>
<a href="subcategory.php">Add Sub Category</a>
</li>

<li>
<a href="area.php">Add Area/Locality</a>
</li>

<li>
<a href="user-logs.php">User Login Logs</a>
</li>

<li>
<a href="logout.php">Logout</a>
</li>

</ul>

</div>


<script>

function toggleMenu(){

var menu = document.getElementById("complaintMenu");

if(menu.style.display === "block"){
menu.style.display = "none";
}else{
menu.style.display = "block";
}

}

</script>