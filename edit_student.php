<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

include 'config.php';

if(!isset($_GET['id'])){
    header("Location: admin_dashboard.php");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id='$id'";
$result = $conn->query($sql);

if($result->num_rows != 1){
    echo "Student not found.";
    exit;
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2 class="page-header">Edit Student</h2>

    <form action="update_student.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <label>Student Number:</label>
        <input type="text" name="student_number" value="<?php echo $row['student_number']; ?>" required>

        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?php echo $row['full_name']; ?>" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="Male" <?php if($row['gender']=='Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($row['gender']=='Female') echo 'selected'; ?>>Female</option>
        </select>

        <label>Birthdate:</label>
        <input type="date" name="birthdate" value="<?php echo $row['birthdate']; ?>" required>

        <label>Department:</label>
        <input type="text" name="department" value="<?php echo $row['department']; ?>" required>

        <label>Course:</label>
        <input type="text" name="course" value="<?php echo $row['course']; ?>" required>

        <label>Year Level:</label>
        <select name="year_level" required>
            <option value="1st Year" <?php if($row['year_level']=='1st Year') echo 'selected'; ?>>1st Year</option>
            <option value="2nd Year" <?php if($row['year_level']=='2nd Year') echo 'selected'; ?>>2nd Year</option>
            <option value="3rd Year" <?php if($row['year_level']=='3rd Year') echo 'selected'; ?>>3rd Year</option>
            <option value="4th Year" <?php if($row['year_level']=='4th Year') echo 'selected'; ?>>4th Year</option>
        </select>

       <label>Section:</label>
<input type="text" name="section" value="<?php echo htmlspecialchars($row['section']); ?>" placeholder="Enter Section (ex. BSIT-1A)" required>

        <label>Status:</label>
        <select name="student_status" required>
            <option value="Regular" <?php if($row['student_status']=='Regular') echo 'selected'; ?>>Regular</option>
            <option value="Irregular" <?php if($row['student_status']=='Irregular') echo 'selected'; ?>>Irregular</option>
        </select>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

        <button type="submit">Update Student</button>
    </form>
</div>
<script src="js/script.js"></script>
</body>
</html>