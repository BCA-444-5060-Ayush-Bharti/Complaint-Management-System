<header class="header">

<div class="header-left">

<div class="sidebar-toggle">
<i class="fa fa-bars"></i>
</div>

<a href="dashboard.php" class="logo">
Complaint Management System
</a>

</div>


<div class="header-right">

<ul class="top-menu">

<li class="user-name">
<i class="fa fa-user-circle"></i>
<?php echo $_SESSION['login']; ?>
</li>

<li>
<a class="logout-btn" href="logout.php">
<i class="fa fa-sign-out"></i> Logout
</a>
</li>

</ul>

</div>

</header>



<style>

.header{
position:fixed;
top:0;
left:0;
width:100%;
height:60px;
background:linear-gradient(45deg,#0992C2,#B500B2);
display:flex;
align-items:center;
justify-content:space-between;
padding:0 25px;
z-index:1000;
}

.header-left{
display:flex;
align-items:center;
}

.sidebar-toggle{
font-size:20px;
color:white;
margin-right:20px;
cursor:pointer;
}

.logo{
color:white;
font-size:18px;
font-weight:600;
text-decoration:none;
}

.header-right{
display:flex;
align-items:center;
}

.top-menu{
list-style:none;
display:flex;
gap:20px;
margin:0;
padding:0;
}

.user-name{
color:white;
font-size:14px;
display:flex;
align-items:center;
gap:5px;
}

.logout-btn{
background:white;
color:#B500B2;
padding:6px 14px;
border-radius:6px;
text-decoration:none;
font-size:13px;
transition:0.3s;
}

.logout-btn:hover{
background:#f3f3f3;
}

</style>