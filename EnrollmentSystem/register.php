<?php

include 'connect.php';
require_once 'includes/header.php';

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Student</title>

<style>

/* =========================
   BACKGROUND
========================= */
body{
    margin: 0;
    font-family: Arial;
    background: linear-gradient(-45deg, #f4f6f9, #e0f2fe, #fefce8, #e2e8f0);
    background-size: 400% 400%;
    animation: bgMove 12s ease infinite;
}

@keyframes bgMove{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* =========================
   HEADER
========================= */
.header{
    background: linear-gradient(90deg, #ffe600, #ffd000);
    padding: 20px;
    text-align: center;
    border-bottom: 3px solid #d6d600;
}

/* =========================
   WRAPPER
========================= */
.wrapper{
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 40px;
    padding: 60px 20px;
}

/* =========================
   LEFT PANEL (INFO + CONTEXT)
========================= */
.info-panel{
    width: 420px;
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.info-panel:hover{
    transform: translateY(-5px);
}

.info-panel img{
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.info-content{
    padding: 20px;
}

.info-content h2{
    margin-bottom: 8px;
}

.info-content p{
    color: #666;
    line-height: 1.6;
}

/* =========================
   INFO CARDS (NEW ADDITION)
========================= */
.info-cards{
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 15px;
}

.info-card{
    background: #f8fafc;
    padding: 12px;
    border-radius: 10px;
    font-size: 12px;
    color: #444;
}

/* =========================
   FORM CARD
========================= */
.card{
    width: 520px;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(10px);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.12);
}

/* TITLE */
.card h2{
    text-align: center;
    margin-bottom: 25px;
}

/* =========================
   FORM
========================= */
.form-group{
    margin-bottom: 18px;
}

label{
    font-weight: bold;
    font-size: 13px;
    margin-bottom: 6px;
    display: block;
}

input, select{
    width: 100%;
    padding: 14px;
    border-radius: 8px;
    border: 1px solid #ddd;
    transition: 0.2s;
}

input:focus, select:focus{
    border-color: #007bff;
    box-shadow: 0 0 10px rgba(0,123,255,0.25);
    outline: none;
    transform: scale(1.01);
}

/* =========================
   BUTTONS
========================= */
.btn{
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    cursor: pointer;
    margin-top: 10px;
    transition: 0.2s;
}

.btn-save{
    background: #007bff;
    color: white;
}

.btn-save:hover{
    background: #0056b3;
    transform: translateY(-2px);
}

.btn-cancel{
    background: #6c757d;
    color: white;
}

.btn-cancel:hover{
    background: #555;
    transform: translateY(-2px);
}

/* =========================
   FOOT NOTE
========================= */
.note{
    text-align: center;
    font-size: 12px;
    color: #777;
    margin-top: 15px;
}

/* =========================
   RESPONSIVE
========================= */
@media(max-width: 900px){
    .wrapper{
        flex-direction: column;
    }

    .card, .info-panel{
        width: 100%;
    }
}

</style>

</head>

<body>

<div class="header">
    Student Registration System
</div>

<div class="wrapper">

    <!-- LEFT SIDE -->
    <div class="info-panel">

        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80">

        <div class="info-content">

            <h2>Student Enrollment Module</h2>

            <p>
                Use this section to register new students into the system.
                Make sure all information is accurate before saving.
            </p>

            <!-- NEW CONVINCING INFO BLOCK -->
            <div class="info-cards">

                <div class="info-card">
                    📌 Accurate Data Required
                </div>

                <div class="info-card">
                    🎓 Used for Enrollment
                </div>

                <div class="info-card">
                    🔒 Secure Storage
                </div>

                <div class="info-card">
                    ⚡ Instant Save System
                </div>

            </div>

        </div>

    </div>

    <!-- FORM -->
    <div class="card">

        <h2>Add New Student</h2>

        <form method="post">

            <div class="form-group">
                <label>Firstname</label>
                <input type="text" name="txtfirstname" required>
            </div>

            <div class="form-group">
                <label>Lastname</label>
                <input type="text" name="txtlastname" required>
            </div>

            <div class="form-group">
                <label>Program</label>
                <select name="txtprogram" required>
                    <option value="">-- Select Program --</option>
                    <option value="BSCS">BSCS</option>
                    <option value="BSIT">BSIT</option>
                </select>
            </div>

            <div class="form-group">
                <label>Year Level</label>
                <select name="txtyearlevel" required>
                    <option value="">-- Select Year Level --</option>
                    <option value="1">1st Year</option>
                    <option value="2">2nd Year</option>
                    <option value="3">3rd Year</option>
                    <option value="4">4th Year</option>
                </select>
            </div>

            <button type="submit" name="btnRegister" class="btn btn-save">
                Save Student
            </button>

            <button type="button" class="btn btn-cancel"
            onclick="window.location.href='dashboard.php'">
                Cancel
            </button>

        </form>

        <div class="note">
            Double-check all fields before saving student data.
        </div>

    </div>

</div>

</body>
</html>

<?php

if(isset($_POST['btnRegister'])){

    $fname = $_POST['txtfirstname'];
    $lname = $_POST['txtlastname'];
    $program = $_POST['txtprogram'];
    $yearlevel = $_POST['txtyearlevel'];

    $sql1 = "INSERT INTO tblstudent(firstname,lastname,program,yearlevel)
             VALUES('$fname','$lname','$program','$yearlevel')";

    $conn->query($sql1);

    echo "<script>
        alert('Student successfully added!');
        window.location.href='dashboard.php';
    </script>";

}

?>

<?php require_once 'includes/footer.php'; ?>