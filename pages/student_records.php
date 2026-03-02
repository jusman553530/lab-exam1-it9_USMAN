<?php
include '../db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Records</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <h2>Student Records</h2>
    
    <?php
    $sql = "SELECT * FROM students";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "<div class='student-card'>";
            echo "<p><strong>ID Number:</strong> " . $row['id_number'] . "</p>";
            echo "<p><strong>Name:</strong> " . $row['name'] . "</p>";
            echo "<p><strong>Course:</strong> " . $row['course'] . "</p>";
            echo "<p><strong>Email:</strong> " . $row['email'] . "</p>";
            echo "<div class='buttons'>";
            echo "<a href='edit_students.php?id=" . $row['id_number'] . "' class='edit-btn'>Edit</a>";
            echo "<a href='delete_students.php?id=" . $row['id_number'] . "' class='delete-btn' onclick='return confirm(\"Are you sure you want to delete this record?\")'>Delete</a>";
            echo "</div>";
            echo "</div>";
        }
    } else {
        echo "<p>No records found</p>";
    }
    
    mysqli_close($conn);
    ?>
    
    <br>
    <a href="../index.php">Logout</a>

</body>
</html>