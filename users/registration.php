<?php
include('includes/config.php');
error_reporting(0);

$msg = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname  = trim($_POST['fullname']);
    $email     = trim($_POST['email']);
    $password  = $_POST['password'];
    $confirm   = $_POST['confirm'];
    $contactno = trim($_POST['contactno']);

    $address   = trim($_POST['address']);
    $state     = trim($_POST['state']);
    $country   = trim($_POST['country']);
    $pincode   = trim($_POST['pincode']);

    $status    = 1;

    // Gmail validation
    if (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
        $msg = "❌ Only @gmail.com allowed!";
    }

    elseif ($password !== $confirm) {
        $msg = "❌ Passwords do not match!";
    }

    elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/', $password)) {
        $msg = "❌ Weak password!";
    }

    else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
        (fullName, userEmail, password, contactNo, address, State, country, pincode, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($bd, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssssssi",
            $fullname,
            $email,
            $hashedPassword,
            $contactno,
            $address,
            $state,
            $country,
            $pincode,
            $status
        );

        if (mysqli_stmt_execute($stmt)) {
            $msg = "🎉 Registration successful!";
            $success = true;
        } else {
            $msg = "❌ Email already exists!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register</title>

<link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet">

<style>

/* ===== BODY ===== */
body{
    margin:0;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Segoe UI;
    background:linear-gradient(-45deg,#667eea,#764ba2,#00c6ff,#7f00ff);
    background-size:400% 400%;
    animation:gradient 12s ease infinite;
    padding:40px 0;
}

@keyframes gradient{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* ===== CARD ===== */
.card{
    width:400px;
    max-height:90vh;
    overflow-y:auto;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(18px);
    border-radius:20px;
    padding:30px;
    box-shadow:0 25px 45px rgba(0,0,0,.3);
    color:#fff;
    
}

/* Scrollbar */
.card::-webkit-scrollbar{
    width:6px;
}
.card::-webkit-scrollbar-thumb{
    background:#00e6e6;
    border-radius:10px;
}

/* ===== TITLE ===== */
h2{
    text-align:center;
    margin-bottom:20px;
}

/* ===== INPUT FIELD ===== */
.field{
    position:relative;
    margin-bottom:18px;
}

.field input,
.field select{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:rgba(255,255,255,0.2);
    color:#fff;
    outline:none;
}

/* label */
.field label{
    position:absolute;
    top:50%;
    left:14px;
    transform:translateY(-50%);
    transition:.3s;
    opacity:.7;
}

.field input:focus + label,
.field input:not(:placeholder-shown) + label{
    top:-8px;
    font-size:12px;
    opacity:1;
}

/* select fix */
.field select{
    appearance:none;
    color:#fff;
}
.field select{
    color:white;
    background:rgba(255,255,255,0.2);
}

.field select option{
    color:black;
    background:white;
}
/* ===== EYE ICON ===== */
.eye{
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
}

/* ===== PASSWORD BAR ===== */
#strength{
    height:6px;
    border-radius:5px;
    margin-top:5px;
}
.weak{background:red;width:30%;}
.medium{background:orange;width:60%;}
.strong{background:limegreen;width:100%;}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#00e6e6,#00b3b3);
    color:#fff;
    cursor:pointer;
    transition:0.3s;
}
button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(0,230,230,.5);
}

/* ===== MESSAGE ===== */
.msg{
    text-align:center;
    margin-bottom:10px;
    font-weight:600;
}
.success{color:#00ff9d;}
.error{color:#ff4d4d;}

/* ===== LINK ===== */
.login-link{
    text-align:center;
    margin-top:15px;
}

.login-link a{
    color:#00ffff;
    font-weight:600;
    text-decoration:none;
}

.login-link a:hover{
    text-decoration:underline;
}

/* ===== MOBILE ===== */
@media(max-width:480px){
    .card{
        width:90%;
        padding:20px;
        
    }
}

</style>

<script>

// ✅ EMAIL CHECK (frontend)
function validateEmail(){
    let email=document.getElementById("email").value;
    let status=document.getElementById("emailStatus");

    let pattern=/^[a-zA-Z0-9._%+-]+@gmail\.com$/;

    if(!pattern.test(email)){
        status.innerHTML="❌ Only @gmail.com allowed";
        status.style.color="red";
    } else{
        status.innerHTML="✔ Valid Gmail";
        status.style.color="lightgreen";
    }
}

// ✅ PASSWORD STRENGTH
function checkStrength(val){
    let bar=document.getElementById("strength");

    let strong=/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;

    if(val.length<6){
        bar.className="weak";
    } else if(strong.test(val)){
        bar.className="strong";
    } else{
        bar.className="medium";
    }
}

// ✅ SHOW PASSWORD
function toggle(id){
    let input=document.getElementById(id);
    input.type=input.type==="password"?"text":"password";
}

// ✅ FINAL SUBMIT CHECK
function validateForm(){

    let email=document.getElementById("email").value;
    let pass=document.getElementById("password").value;
    let confirm=document.getElementById("confirm").value;

    let emailPattern=/^[a-zA-Z0-9._%+-]+@gmail\.com$/;
    let passPattern=/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;

    if(!emailPattern.test(email)){
        alert("Only @gmail.com allowed");
        return false;
    }

    if(!passPattern.test(pass)){
        alert("Weak password!");
        return false;
    }

    if(pass!==confirm){
        alert("Passwords do not match!");
        return false;
    }

    return true;
}

</script>

</head>

<body>

<div class="card">

<h2 style="text-align:center;">Register</h2>

<?php if($msg!=""){ ?>
<div class="msg <?php echo $success?'success':'error'; ?>">
<?php echo $msg; ?>
</div>
<?php } ?>

<form method="post" onsubmit="return validateForm()">

<div class="field">
<input type="text" name="fullname" required placeholder=" ">
<label>Full Name</label>
</div>

<div class="field">
<input type="email" id="email" name="email" required placeholder=" " onkeyup="validateEmail()">
<label>Email</label>
</div>
<small id="emailStatus"></small>

<div class="field">
<input type="password" id="password" name="password" required placeholder=" " onkeyup="checkStrength(this.value)">
<label>Password</label>
<i class="fa fa-eye eye" onclick="toggle('password')"></i>
<div id="strength"></div>
</div>

<div class="field">
<input type="password" id="confirm" name="confirm" required placeholder=" ">
<label>Confirm Password</label>
<i class="fa fa-eye eye" onclick="toggle('confirm')"></i>
</div>
<div class="field">
<input type="text" name="country" required placeholder=" ">
<label>Country</label>
</div>

<div class="field">
<input type="tel" name="contactno" maxlength="10" required placeholder=" ">
<label>Contact No</label>
</div>


<div class="field">
<select name="state" required style="width:100%;padding:14px;border-radius:10px;">
<option value="">Select State</option>

<!-- States -->
<option>Andhra Pradesh</option>
<option>Arunachal Pradesh</option>
<option>Assam</option>
<option>Bihar</option>
<option>Chhattisgarh</option>
<option>Goa</option>
<option>Gujarat</option>
<option>Haryana</option>
<option>Himachal Pradesh</option>
<option>Jharkhand</option>
<option>Karnataka</option>
<option>Kerala</option>
<option>Madhya Pradesh</option>
<option>Maharashtra</option>
<option>Manipur</option>
<option>Meghalaya</option>
<option>Mizoram</option>
<option>Nagaland</option>
<option>Odisha</option>


</select>
</div>
<div class="field">
<input type="text" name="address" required placeholder=" ">
<label>Address</label>
</div>


<div class="field">
<input type="text" name="pincode" required placeholder=" ">
<label>Pincode</label>
</div>

<button type="submit">Register</button>

<p style="text-align:center;margin-top:15px;">
Already have an account? 
<a href="index.php" style="color:#00ffff;font-weight:600;">Login Here</a>
</p>

</form>

</div>

</body>
</html>