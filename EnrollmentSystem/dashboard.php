<?php

include 'connect.php';
include 'readrecords.php';
require_once 'includes/header.php';

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<style>

/* =========================
   BASE
========================= */
body{
    font-family: Arial;
    margin: 0;
    background: linear-gradient(-45deg, #f4f6f9, #e0f2fe, #fefce8, #e2e8f0);
    background-size: 400% 400%;
    animation: bgMove 12s ease infinite;
}

/* background animation */
@keyframes bgMove{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* =========================
   TOP BAR
========================= */
.topbar{
    background: linear-gradient(90deg, #ffe600, #ffd000);
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 3px solid #d6d600;

    animation: slideDown 0.7s ease;
}

@keyframes slideDown{
    from{transform: translateY(-30px); opacity:0;}
    to{transform: translateY(0); opacity:1;}
}

.topbar h2{
    margin: 0;
    font-size: 22px;
}

/* =========================
   BUTTONS
========================= */
.btn{
    padding: 11px 18px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    color: white;
    margin-left: 8px;
    transition: 0.2s;
}

.btn:hover{
    transform: translateY(-2px);
}

/* ADD */
.btn-add{
    background-color: #007bff;
}

.btn-add:hover{
    background-color: #0056b3;
}

/* LOGOUT */
.btn-logout{
    background-color: #6c757d;
}

.btn-logout:hover{
    background-color: #555;
}

/* =========================
   CONTAINER
========================= */
.container{
    padding: 50px;

    animation: fadeIn 0.8s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform: translateY(20px);}
    to{opacity:1; transform: translateY(0);}
}

/* =========================
   CARD
========================= */
.card{
    background: white;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);

    transition: 0.3s;
}

/* hover lift */
.card:hover{
    transform: translateY(-5px);
}

/* HEADER INSIDE CARD */
.card-header{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.card-header h3{
    margin: 0;
    font-size: 20px;
}

/* SUBTITLE */
.subtitle{
    font-size: 13px;
    color: #666;
    margin-bottom: 15px;
}

/* =========================
   TABLE
========================= */
.table-wrapper{
    overflow-x: auto;
}

table{
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;

    animation: tablePop 0.8s ease;
}

@keyframes tablePop{
    from{opacity:0; transform: scale(0.98);}
    to{opacity:1; transform: scale(1);}
}

/* HEADER */
th{
    background: #007bff;
    color: white;
    padding: 14px;
    text-align: left;
    font-size: 14px;
}

/* ROWS */
td{
    padding: 14px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
    transition: 0.2s;
}

/* hover row effect */
tr:hover td{
    background: #f1f5f9;
}

/* =========================
   ACTION BUTTONS
========================= */
.action a{
    display: inline-block;
    padding: 6px 10px;
    border-radius: 6px;
    color: white;
    text-decoration: none;
    font-size: 13px;
    margin-right: 5px;
    transition: 0.2s;
}

.edit{
    background-color: #28a745;
}

.edit:hover{
    background-color: #1e7e34;
    transform: scale(1.05);
}

.delete{
    background-color: #dc3545;
}

.delete:hover{
    background-color: #b52a37;
    transform: scale(1.05);
}

/* =========================
   RESPONSIVE
========================= */
@media (max-width: 768px){
    .topbar{
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }

    .container{
        padding: 20px;
    }
}
.kpi-grid{
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    padding: 25px 50px 0;
}

.kpi-card{
    background: white;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    transition: 0.2s;
}

.kpi-card:hover{
    transform: translateY(-4px);
}

.kpi-title{
    font-size: 13px;
    color: #6b7280;
}

.kpi-value{
    font-size: 26px;
    font-weight: bold;
    margin-top: 8px;
    color: #111827;
}

</style>

</head>

<body>

<!-- TOP BAR -->
<div class="topbar">

    <h2>Student Dashboard</h2>

    <div>
        <a href="register.php" class="btn btn-add">+ Add Student</a>
        <a href="logout.php" class="btn btn-logout">Logout</a>
    </div>

</div>
<div class="kpi-grid">

    <div class="kpi-card">
        <div class="kpi-title">Total Students</div>
        <div class="kpi-value">
            <?php echo $conn->query("SELECT * FROM tblstudent")->num_rows; ?>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-title">Total Users</div>
        <div class="kpi-value">
            <?php echo $conn->query("SELECT * FROM users")->num_rows; ?>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-title">Programs</div>
        <div class="kpi-value">2</div>
    </div>

</div>
<!-- MAIN -->
<div class="container">

    <div class="card">

        <div class="card-header">
            <h3>Student Records</h3>
        </div>

        <div class="subtitle">
            Manage all registered students in the system
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID Number</th>
                        <th>Firstname</th>
                        <th>Lastname</th>
                        <th>Program</th>
                        <th>Year Level</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = $resultset->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['firstname']; ?></td>
                        <td><?php echo $row['lastname']; ?></td>
                        <td><?php echo $row['program']; ?></td>
                        <td><?php echo $row['yearlevel']; ?></td>

                        <td class="action">
                            <a href="update.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>

                            <a href="delete.php?id=<?php echo $row['id']; ?>"
                               class="delete"
                               onclick="return confirm('Are you sure you want to delete this record?')">
                                Delete
                            </a>
                        </td>
                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>