<?php

include 'connect.php';

// PROTECT PAGE (FIXED CONSISTENT CHECK)
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true){
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin Dashboard</title>

    <style>

        body{
            font-family: Arial;
            margin: 0;
            background-color: #f4f6f9;
        }

        /* SIDEBAR */
        .sidebar{
            position: fixed;
            width: 220px;
            height: 100%;
            background-color: #1f1f1f;
            padding-top: 20px;
        }

        .sidebar h2{
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
            font-size: 18px;
        }

        .sidebar a{
            display: block;
            color: #ddd;
            padding: 12px 20px;
            text-decoration: none;
            font-size: 14px;
        }

        .sidebar a:hover{
            background-color: #333;
            color: #fff;
        }

        /* MAIN CONTENT */
        .main{
            margin-left: 220px;
            padding: 30px;
        }

        /* TOP BAR */
        .topbar{
            background-color: #ffff00;
            padding: 18px 25px;
            border-bottom: 3px solid #d6d600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h1{
            margin: 0;
            font-size: 20px;
        }

        .user{
            font-size: 14px;
        }

        /* CARDS */
        .card-container{
            display: flex;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .card{
            flex: 1;
            min-width: 250px;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 12px rgba(0,0,0,0.08);
        }

        .card h3{
            margin-top: 0;
        }

        .card p{
            color: #666;
            font-size: 14px;
        }

        .btn{
            display: inline-block;
            margin-top: 10px;
            padding: 10px 14px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
        }

        .btn:hover{
            background-color: #0056b3;
        }

        .logout{
            background-color: #dc3545;
        }

        .logout:hover{
            background-color: #b52a37;
        }

        /* WELCOME BOX */
        .welcome{
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            box-shadow: 0px 0px 12px rgba(0,0,0,0.08);
        }

    </style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h2>ADMIN PANEL</h2>

    <a href="homepage.php">Dashboard</a>
    <a href="dashboard.php">Student Records</a>
    <a href="register.php">Add Student</a>
    <a href="logout.php">Logout</a>

</div>

<!-- MAIN -->
<div class="main">

    <!-- TOP BAR -->
    <div class="topbar">

        <h1>Dashboard Overview</h1>

        <div class="user">
            Logged in as: <b><?php echo $_SESSION['user']; ?></b>
        </div>

    </div>

    <!-- WELCOME -->
    <div class="welcome">

        <h2>Welcome, <?php echo $_SESSION['user']; ?> 👋</h2>
        <p>Manage student records, registrations, and system data from your admin dashboard.</p>

    </div>

    <!-- CARDS -->
    <div class="card-container">

        <div class="card">
            <h3>Student Records</h3>
            <p>View and manage all registered students in the system.</p>
            <a href="dashboard.php" class="btn">Open</a>
        </div>

        <div class="card">
            <h3>Add Student</h3>
            <p>Register new students into the database.</p>
            <a href="register.php" class="btn">Add</a>
        </div>

        <div class="card">
            <h3>Logout</h3>
            <p>Securely end your session.</p>
            <a href="logout.php" class="btn logout">Logout</a>
        </div>

    </div>

</div>

</body>
</html>