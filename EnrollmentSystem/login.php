<?php

include 'connect.php'; // must contain session_start()

// HANDLE LOGIN
if(isset($_POST['login'])){

    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result && $result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['user'] = $user['fullname'];
            header("Location: home.php");
            exit();

        } else {
            echo "<script>alert('Wrong Password');</script>";
        }

    } else {
        echo "<script>alert('User not found. Please register first.');</script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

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
    min-height: 100vh;
    background: radial-gradient(circle at top, #e0f2fe, #f8fafc, #fefce8);
    display:flex;
    flex-direction:column;
}

/* HEADER */
.header{
    padding:18px;
    text-align:center;
    font-weight:600;
    letter-spacing:0.5px;
    background: rgba(255, 230, 0, 0.85);
    backdrop-filter: blur(10px);
    border-bottom: 2px solid rgba(0,0,0,0.05);
}

/* =========================
   MAIN LAYOUT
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
   LEFT HERO (SAAS MARKETING PANEL)
========================= */
.info-panel{
    width: 520px;
    border-radius: 18px;
    overflow:hidden;
    background:white;
    box-shadow: 0 25px 60px rgba(0,0,0,0.12);
    transform: translateY(0);
    transition: 0.3s;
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

/* FEATURES (CLEAN SaaS BADGES STYLE) */
.features{
    display:grid;
    gap:10px;
    font-size:13px;
    color:#16a34a;
    background:#f0fdf4;
    padding:15px;
    border-radius:12px;
    border:1px solid #dcfce7;
}

/* =========================
   LOGIN CARD
========================= */
.login-box{
    width: 380px;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(12px);
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.15);
    animation: fadeIn 0.6s ease;
}

/* TITLE */
.login-box h2{
    font-size:22px;
    margin-bottom:5px;
}

.subtitle{
    font-size:13px;
    color:#6b7280;
    margin-bottom:20px;
}

/* INPUTS */
label{
    font-size:13px;
    font-weight:600;
    color:#374151;
}

input{
    width:100%;
    padding:12px;
    margin:6px 0 16px;
    border-radius:10px;
    border:1px solid #e5e7eb;
    outline:none;
    transition:0.2s;
    background:white;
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

/* SECOND BUTTON */
.back-btn{
    margin-top:10px;
    background:#6b7280;
}

.back-btn:hover{
    background:#4b5563;
}

/* LINKS */
.links{
    text-align:center;
    margin-top:14px;
}

.links a{
    color:#2563eb;
    text-decoration:none;
    font-size:13px;
}

.links a:hover{
    text-decoration:underline;
}

/* FOOT NOTE */
.security-note{
    margin-top:18px;
    font-size:11px;
    text-align:center;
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

    .info-panel, .login-box{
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

        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c">

        <div class="info-content">

            <h2>Secure Academic Portal</h2>

            <p>
                A centralized student management system designed for fast,
                secure, and organized academic record handling.
            </p>

            <div class="features">
                ✔ Role-based secure authentication<br>
                ✔ Real-time student data access<br>
                ✔ Clean and organized dashboard<br>
                ✔ Optimized for school administration
            </div>

        </div>

    </div>

    <!-- LOGIN BOX -->
    <div class="login-box">

        <h2>Welcome Back</h2>
        <div class="subtitle">Sign in to continue to your dashboard</div>

        <form method="POST">

            <label>Email</label>
            <input type="email" name="email" placeholder="first.lastname@cit.edu" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>

            <button type="submit" name="login" class="btn">
                Login
            </button>

        </form>

        <button class="btn back-btn"
        onclick="window.location.href='index.php'">
            Return to Homepage
        </button>

        <div class="links">
            <a href="register_user.php">Create new account</a>
        </div>

        <div class="security-note">
            Protected by secure session authentication system
        </div>

    </div>

</div>

</body>
</html>