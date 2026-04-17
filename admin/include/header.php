<style>

/* HEADER */

.modern-header{
background:linear-gradient(90deg,#0992C2,#B500B2);
height:60px;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
position:fixed;
top:0;
left:0;
right:0;
z-index:1000;
}

/* CONTAINER */

.header-container{
width:100%;
display:flex;
align-items:center;
justify-content:space-between;
padding:0 30px;
height:60px;
}

/* LOGO */

.brand{
color:white;
font-size:20px;
font-weight:600;
text-decoration:none;
}

/* RIGHT MENU */

.nav-menu{
display:flex;
align-items:center;
gap:20px;
list-style:none;
margin:0;
padding:0;
}

.nav-menu li a{
color:white;
text-decoration:none;
font-size:14px;
padding:6px 10px;
border-radius:6px;
}

.nav-menu li a:hover{
background:rgba(255,255,255,0.15);
}

/* AVATAR */

.nav-avatar{
width:32px;
height:32px;
border-radius:50%;
}

/* DROPDOWN */

.dropdown{
position:relative;
}

.dropdown-menu{
position:absolute;
top:40px;
right:0;
background:white;
width:160px;
border-radius:6px;
box-shadow:0 5px 20px rgba(0,0,0,0.2);
display:none;
list-style:none;
padding:0;
}

.dropdown-menu li a{
display:block;
padding:10px;
color:black;
}

.dropdown-menu li a:hover{
background:#f2f2f2;
}

.dropdown:hover .dropdown-menu{
display:block;
}

/* MAIN CONTENT */

.wrapper{
margin-left:260px;
margin-top:80px;
padding:30px;
}

</style>


<div class="modern-header">

<div class="header-container">

<a class="brand" href="index.html">
CMS | Admin
</a>


<ul class="nav-menu">

<li>
<a href="#">Admin</a>
</li>

<li class="dropdown">

<a href="#">
<img src="images/user.png" class="nav-avatar">
</a>

<ul class="dropdown-menu">

<li>
<a href="change-password.php">Change Password</a>
</li>

<li>
<a href="logout.php">Logout</a>
</li>

</ul>

</li>

</ul>

</div>

</div>