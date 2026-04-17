<?php
session_start();
include('includes/config.php');

$query=mysqli_query($bd,"SELECT fullName FROM users WHERE userEmail='".$_SESSION['login']."'");
$row=mysqli_fetch_array($query);
?>

<style>

/* SIDEBAR */

#sidebar{
background:linear-gradient(180deg,#0992C2,#B500B2);
width:230px;
min-height:100vh;
position:fixed;
top:60px;
left:0;
overflow-y:auto;
box-shadow:2px 0 10px rgba(0,0,0,0.1);
}


/* USER PROFILE */

.user-profile{
text-align:center;
padding:25px 0;
border-bottom:1px solid rgba(255,255,255,0.2);
}

.user-profile img{
width:65px;
border-radius:50%;
margin-bottom:10px;
}

.user-profile h4{
color:white;
font-size:16px;
font-weight:500;
margin:0;
}


/* SIDEBAR MENU */

.sidebar-menu{
list-style:none;
padding:0;
margin:0;
}

.sidebar-menu li{
position:relative;
}


/* MENU LINKS */

.sidebar-menu li a{
display:block;
padding:14px 22px;
color:white;
font-size:15px;
text-decoration:none;
transition:all 0.3s ease;
}

.sidebar-menu li a i{
margin-right:10px;
font-size:16px;
}


/* HOVER EFFECT */

.sidebar-menu li a:hover{
background:rgba(255,255,255,0.15);
border-radius:6px;
}


/* SUB MENU */

.sub-menu{
display:none;
background:rgba(0,0,0,0.15);
}

.sub-menu li a{
padding-left:40px;
font-size:14px;
}

.has-sub:hover .sub-menu{
display:block;
}


/* MAIN CONTENT SHIFT */

#main-content{
margin-left:230px;
padding-top:80px;
transition:0.3s;
}


/* SCROLLBAR STYLE */

#sidebar::-webkit-scrollbar{
width:5px;
}

#sidebar::-webkit-scrollbar-thumb{
background:rgba(255,255,255,0.3);
border-radius:5px;
}

</style>


<aside>

<div id="sidebar">

<div class="user-profile">

<img src="assets/unnamed.jpg">

<h4><?php echo htmlentities($row['fullName']); ?></h4>

</div>


<ul class="sidebar-menu">


<li>
<a href="dashboard.php">
<i class="fa fa-dashboard"></i>
<span>Dashboard</span>
</a>
</li>


<li class="has-sub">

<a href="javascript:;">
<i class="fa fa-user"></i>
<span>Account Settings</span>
</a>

<ul class="sub-menu">

<li>
<a href="profile.php">
<i class="fa fa-user-circle"></i> Profile
</a>
</li>

<li>
<a href="change-password.php">
<i class="fa fa-lock"></i> Change Password
</a>
</li>

</ul>

</li>


<li>

<a href="register-complaint.php">
<i class="fa fa-edit"></i>
<span>Lodge Complaint</span>
</a>

</li>


<li>

<a href="complaint-history.php">
<i class="fa fa-history"></i>
<span>Complaint History</span>
</a>

</li>


<li>

<a href="logout.php">
<i class="fa fa-sign-out"></i>
<span>Logout</span>
</a>

</li>


</ul>

</div>

</aside>