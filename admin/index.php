<?php
session_start();
error_reporting(0);
include("include/config.php");

$errormsg = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $bd->prepare("SELECT id, password FROM admin WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){

        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password'])){
            $_SESSION['alogin'] = $username;
            $_SESSION['id'] = $row['id'];
            $success = true;
        } else {
            $errormsg = "Invalid username or password";
        }

    } else {
        $errormsg = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>CMS | Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="../assets/font-awesome/css/font-awesome.css" rel="stylesheet">

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Segoe UI;
    background:linear-gradient(-45deg,#1e3c72,#2a5298,#6a11cb,#2575fc);
    background-size:400% 400%;
    animation:gradient 10s ease infinite;
}

@keyframes gradient{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.card{
    width:380px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(20px);
    border-radius:22px;
    padding:35px;
    box-shadow:0 30px 60px rgba(0,0,0,.4);
    color:#fff;
    text-align:center;
    transition:.4s;
}

h2{
    margin-bottom:25px;
    font-weight:600;
    letter-spacing:.5px;
}

/* Input Fields */
.field{
    position:relative;
    margin-bottom:20px;
}

.field input{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:rgba(255,255,255,0.18);
    color:#fff;
    outline:none;
    font-size:14px;
}

.field label{
    position:absolute;
    top:50%;
    left:15px;
    transform:translateY(-50%);
    transition:.3s;
    opacity:.7;
}

.field input:focus + label,
.field input:not(:placeholder-shown) + label{
    top:-10px;
    font-size:12px;
    opacity:1;
}

/* Button */
button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#00f2fe,#4facfe);
    color:#fff;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 30px rgba(0,242,254,.5);
}

/* Messages */
.msg{
    color:#ff6b6b;
    margin-bottom:12px;
    font-weight:600;
}

.success-msg{
    color:#00ffcc;
    font-weight:600;
}

</style>
</head>

<body>

<div class="card <?php if($success) echo 'success'; ?>">

<?php if($success){ ?>
    <div class="success-msg">
        🔐 Admin Login Successful! Redirecting...
    </div>
    <script>
        setTimeout(function(){
            window.location="notprocess-complaint.php";
        },2000);
    </script>
<?php } else { ?>

<h2><i class="fa fa-shield"></i> Admin Login</h2>

<?php if($errormsg!=""){ ?>
<div class="msg"><?php echo $errormsg; ?></div>
<?php } ?>

<form method="post">

<div class="field">
<input type="text" name="username" required placeholder=" ">
<label>Username</label>
</div>

<div class="field">
<input type="password" name="password" required placeholder=" ">
<label>Password</label>
</div>

<button type="submit">
<i class="fa fa-lock"></i> Login
</button>

<p style="margin-top:15px;">
<a href="../index.html" style="color:#00ffff;">Back to User Portal</a>
</p>

</form>

<?php } ?>

</div>

</body>
</html>
