<?php

include 'connect.php';

if(isset($_POST['submit'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // CHECK EXISTING EMAIL
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($check);

    if($result->num_rows > 0){

        echo "<script>alert('Email already registered');</script>";

    } else {

        $sql = "INSERT INTO users(fullname,email,password)
                VALUES('$fullname','$email','$password')";

        if($conn->query($sql)){

            echo "<script>alert('Registration Successful');</script>";
            header("refresh:1;url=login.php");
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Create Account</title>

<style>

/* =========================
   GLOBAL
========================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

/* BACKGROUND */
body{
    min-height:100vh;
    background: radial-gradient(circle at top, #e0f2fe, #f8fafc, #fefce8);
    display:flex;
    flex-direction:column;
}

/* HEADER */
.header{
    padding:18px;
    text-align:center;
    font-weight:600;
    background: rgba(255, 230, 0, 0.85);
    backdrop-filter: blur(10px);
    border-bottom: 2px solid rgba(0,0,0,0.05);
}

/* =========================
   WRAPPER
========================= */
.wrapper{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:50px;
    padding:40px;
}

/* =========================
   LEFT PANEL (ONBOARDING)
========================= */
.info-panel{
    width:520px;
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 25px 60px rgba(0,0,0,0.12);
    transition:0.3s;
}

.info-panel:hover{
    transform: translateY(-5px);
}

.info-panel img{
    width:100%;
    height:280px;
    object-fit:cover;
}

.info-content{
    padding:25px;
}

.info-content h2{
    font-size:24px;
    margin-bottom:10px;
    color:#111827;
}

.info-content p{
    color:#6b7280;
    line-height:1.6;
    margin-bottom:15px;
}

/* BENEFITS */
.features{
    background:#f0fdf4;
    border:1px solid #dcfce7;
    padding:15px;
    border-radius:12px;
    color:#16a34a;
    font-size:13px;
    line-height:1.8;
}

/* =========================
   REGISTER CARD
========================= */
.register-box{
    width:380px;
    background:rgba(255,255,255,0.9);
    backdrop-filter: blur(12px);
    padding:35px;
    border-radius:18px;
    box-shadow:0 25px 60px rgba(0,0,0,0.15);
    animation: fadeIn 0.7s ease;
}

/* TITLE */
.register-box h2{
    font-size:22px;
    margin-bottom:6px;
}

.subtitle{
    font-size:13px;
    color:#6b7280;
    margin-bottom:18px;
}

/* FORM */
.form-group{
    margin-bottom:14px;
}

label{
    font-size:13px;
    font-weight:600;
    color:#374151;
}

input{
    width:100%;
    padding:12px;
    margin-top:6px;
    border-radius:10px;
    border:1px solid #e5e7eb;
    outline:none;
    transition:0.2s;
}

input:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 4px rgba(59,130,246,0.15);
}

/* BUTTON */
.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.2s;
}

.btn:hover{
    background:#1d4ed8;
    transform: translateY(-2px);
}

/* BACK BUTTON */
.back-btn{
    background:#6b7280;
    margin-top:10px;
}

.back-btn:hover{
    background:#4b5563;
}

/* TRUST TEXT */
.security-note{
    text-align:center;
    margin-top:15px;
    font-size:11px;
    color:#9ca3af;
}

/* ANIMATION */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(15px);}
    to{opacity:1; transform:translateY(0);}
}

/* RESPONSIVE */
@media(max-width:900px){
    .wrapper{
        flex-direction:column;
    }

    .info-panel, .register-box{
        width:100%;
    }
}

</style>

</head>

<body>

<div class="header">
    Student Registration System
</div>

<div class="wrapper">

    <!-- LEFT PANEL -->
    <div class="info-panel">

        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644">

        <div class="info-content">

            <h2>Join the Academic System</h2>

            <p>
                Create your account to access student management tools,
                enrollment tracking, and academic records in one secure platform.
            </p>

            <div class="features">
                ✔ Instant account creation<br>
                ✔ Secure encrypted credentials<br>
                ✔ Access to student dashboard<br>
                ✔ Centralized academic system
            </div>

        </div>

    </div>

    <!-- REGISTER -->
    <div class="register-box">

        <h2>Create Account</h2>
        <div class="subtitle">Start managing your academic profile</div>

        <form method="POST">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" required>
            </div>

            <div class="form-group">
                <label>Institutional Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" name="submit" class="btn">
                Create Account
            </button>

        </form>

        <button class="btn back-btn"
        onclick="window.location.href='index.php'">
            Return to Homepage
        </button>

        <div class="security-note">
            Your data is securely stored and encrypted
        </div>

    </div>

</div>

</body>
</html>