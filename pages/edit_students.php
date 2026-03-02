<?php
include '../db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id_number = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="edit-page">

    <h2>Edit Student Record</h2>
    
    <div class="edit-container">
        <form action="update_student.php" method="post">
            <input type="hidden" name="id_number" value="<?php echo $row['id_number']; ?>">
            
            <label>Name:</label>
            <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
            
            <label>Course:</label>
            <input type="text" name="course" value="<?php echo $row['course']; ?>" required>
            
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
            
            <button type="submit">Update</button>
        </form>
    </div>
    
    <br>
    <a href="student_records.php">Back to Records</a>

</body>
</html>