<?php

include 'connect.php';

// CHECK IF ID EXISTS
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // VALIDATE ID
    if (!is_numeric($id)) {
        echo "<script>
                alert('Invalid ID');
                window.location.href='dashboard.php';
              </script>";
        exit();
    }

    // SAFE DELETE (USING $conn NOT $connection)
    $stmt = $conn->prepare("DELETE FROM tblstudent WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        echo "<script>
                alert('Record deleted successfully.');
                window.location.href='dashboard.php';
              </script>";

    } else {

        echo "<script>
                alert('Failed to delete record.');
                window.location.href='dashboard.php';
              </script>";
    }

    $stmt->close();

} else {

    echo "<script>
            alert('No ID provided.');
            window.location.href='dashboard.php';
          </script>";
}

?>