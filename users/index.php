<?php
session_start();
error_reporting(0);
include("includes/config.php");
include("send_otp.php");

$errormsg = "";
$success = false;
$showForgot = false;

/* ================= LOGIN ================= */
if(isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $bd->prepare("SELECT id, password FROM users WHERE userEmail=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password'])){
            $_SESSION['login'] = $email;
            $_SESSION['id'] = $row['id'];
            $success = true;
            header('location:dashboard.php');
            
        } else {
            $errormsg = "Invalid email or password";
        }
    } else {
        $errormsg = "Invalid email or password";
    }
}

/* ================= SEND OTP ================= */
if(isset($_POST['send_otp'])){

    $email = $_POST['reset_email'];

    $stmt = $bd->prepare("SELECT id FROM users WHERE userEmail=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){

        $otp = rand(100000,999999);

        $insert = $bd->prepare("INSERT INTO password_resets(email, otp) VALUES (?,?)");
        $insert->bind_param("ss",$email,$otp);
        $insert->execute();

        if(sendOTP($email, $otp)){
            $errormsg = "OTP sent to your email!";
        } else {
            $errormsg = "Failed to send OTP!";
        }

    } else {
        $errormsg = "Email not registered!";
    }

    $showForgot = true;
}

/* ================= VERIFY OTP ================= */
if(isset($_POST['verify_otp'])){

    $email = $_POST['reset_email'];
    $otp = $_POST['otp'];
    $newpass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = $bd->prepare("SELECT * FROM password_resets WHERE email=? AND otp=? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("ss",$email,$otp);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){

        $update = $bd->prepare("UPDATE users SET password=? WHERE userEmail=?");
        $update->bind_param("ss",$newpass,$email);
        $update->execute();

        $bd->query("DELETE FROM password_resets WHERE email='$email'");

        $errormsg = "Password changed successfully!";
    } else {
        $errormsg = "Invalid OTP!";
    }

    $showForgot = true;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>CMS | User Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet">

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Segoe UI;
    background:linear-gradient(-45deg,#667eea,#764ba2,#00c6ff,#7f00ff);
    background-size:400% 400%;
    animation:gradient 12s ease infinite;
}

@keyframes gradient{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.card{
    width:380px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(18px);
    border-radius:20px;
    padding:30px;
    box-shadow:0 25px 45px rgba(0,0,0,.3);
    color:#fff;
}

h2{text-align:center;margin-bottom:25px;}

.field{position:relative;margin-bottom:18px;}
.field input{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:rgba(255,255,255,0.2);
    color:#fff;
    outline:none;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#00e6e6,#00b3b3);
    color:#fff;
    font-size:15px;
    cursor:pointer;
}

.link{
    text-align:center;
    margin-top:15px;
}

.msg{
    text-align:center;
    margin-bottom:10px;
    font-weight:600;
    color:#ff4d4d;
}

.success-msg{
    text-align:center;
    font-weight:600;
    color:#00ff9d;
}

.hidden{display:none;}
</style>

<script>
function toggleForgot(){
    document.getElementById("loginForm").classList.toggle("hidden");
    document.getElementById("forgotForm").classList.toggle("hidden");
}
</script>

</head>
<body>

<div class="card">

<?php if($success){ ?>
    <div class="success-msg">
        🎉 Login Successful!
    </div>
<?php } else { ?>

<h2>User Login</h2>

<?php if($errormsg!=""){ ?>
<div class="msg"><?php echo $errormsg; ?></div>
<?php } ?>

<!-- LOGIN FORM -->
<form method="post" id="loginForm" class="<?php if($showForgot) echo 'hidden'; ?>">

    <div class="field">
        <input type="email" name="email" required placeholder="Email">
    </div>

    <div class="field">
        <input type="password" name="password" required placeholder="Password">
    </div>

    <button type="submit" name="login">Sign In</button>

    <div class="link">
        <a onclick="toggleForgot()">Forgot Password?</a>
    </div>

</form>

<!-- FORGOT FORM -->
<form method="post" id="forgotForm" class="<?php if(!$showForgot) echo 'hidden'; ?>">

    <div class="field">
        <input type="email" name="reset_email" required placeholder="Email">
    </div>

    <button type="submit" name="send_otp">Send OTP</button>

    <div class="field">
        <input type="text" name="otp" placeholder="Enter OTP">
    </div>

    <div class="field">
        <input type="password" name="new_password" placeholder="New Password">
    </div>

    <button type="submit" name="verify_otp">Verify & Reset</button>

    <div class="link">
        <a onclick="toggleForgot()">Back to Login</a>
    </div>

</form>

<?php } ?>

</div>

</body>
</html>