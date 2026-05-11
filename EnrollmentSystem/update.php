<?php

include 'connect.php';
require_once 'includes/header.php';

// GET ID SAFELY
$id = $_GET['id'];

// FETCH DATA
$sql = $conn->query("SELECT * FROM tblstudent WHERE id=$id");
$row = $sql->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>

    <title>Update Student</title>

    <style>

        body{
            font-family: Arial;
            background-color: #f4f6f9;
            margin: 0;
        }

        /* HEADER (MATCH REGISTER STYLE) */
        .header{
            background-color: #ffff00;
            padding: 20px;
            text-align: center;
            border-bottom: 3px solid #d6d600;
        }

        /* WRAPPER */
        .wrapper{
            display: flex;
            justify-content: center;
            padding: 60px 20px;
        }

        /* CARD (SAME AS REGISTER) */
        .card{
            width: 520px;
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 0px 18px rgba(0,0,0,0.12);
        }

        .card h2{
            text-align: center;
            margin-bottom: 25px;
        }

        /* FORM GROUP */
        .form-group{
            margin-bottom: 20px;
        }

        label{
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select{
            width: 100%;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        input:focus, select:focus{
            outline: none;
            border-color: #007bff;
        }

        /* BUTTONS */
        .btn{
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-update{
            background-color: #007bff;
            color: white;
        }

        .btn-update:hover{
            background-color: #0056b3;
        }

        .btn-cancel{
            background-color: #6c757d;
            color: white;
        }

        .btn-cancel:hover{
            background-color: #555;
        }

    </style>

</head>

<body>

<!-- HEADER -->
<div class="header">
    <h1>Student Registration System</h1>
</div>

<!-- FORM WRAPPER -->
<div class="wrapper">

    <div class="card">

        <h2>Update Student</h2>

        <form method="post">

            <div class="form-group">
                <label>Firstname</label>
                <input type="text" name="txtfirstname"
                value="<?php echo $row['firstname']; ?>" required>
            </div>

            <div class="form-group">
                <label>Lastname</label>
                <input type="text" name="txtlastname"
                value="<?php echo $row['lastname']; ?>" required>
            </div>

            <div class="form-group">
                <label>Program</label>
                <select name="txtprogram" required>

                    <option value="BSCS"
                    <?php if($row['program']=="BSCS") echo "selected"; ?>>
                        BSCS
                    </option>

                    <option value="BSIT"
                    <?php if($row['program']=="BSIT") echo "selected"; ?>>
                        BSIT
                    </option>

                </select>
            </div>

            <div class="form-group">
                <label>Year Level</label>
                <select name="txtyearlevel" required>

                    <option value="1" <?php if($row['yearlevel']==1) echo "selected"; ?>>1</option>
                    <option value="2" <?php if($row['yearlevel']==2) echo "selected"; ?>>2</option>
                    <option value="3" <?php if($row['yearlevel']==3) echo "selected"; ?>>3</option>
                    <option value="4" <?php if($row['yearlevel']==4) echo "selected"; ?>>4</option>

                </select>
            </div>

            <button type="submit" name="btnUpdate"
            class="btn btn-update">
                Update Student
            </button>

            <button type="button"
            class="btn btn-cancel"
            onclick="window.location.href='dashboard.php'">

                Cancel

            </button>

        </form>

    </div>

</div>

</body>
</html>

<?php

// UPDATE HANDLER
if(isset($_POST['btnUpdate'])){

    $fname = $_POST['txtfirstname'];
    $lname = $_POST['txtlastname'];
    $program = $_POST['txtprogram'];
    $yearlevel = $_POST['txtyearlevel'];

    $sql1 = "UPDATE tblstudent SET
                firstname='$fname',
                lastname='$lname',
                program='$program',
                yearlevel='$yearlevel'
             WHERE id=$id";

    $conn->query($sql1);

    echo "<script>
        alert('Record updated successfully!');
        window.location.href='dashboard.php';
    </script>";

}

?>

<?php require_once 'includes/footer.php'; ?>