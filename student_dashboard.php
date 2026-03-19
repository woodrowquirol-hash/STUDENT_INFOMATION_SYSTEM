<?php
session_start();
include 'config.php';

// Check if student is logged in
if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

// Get student info
$id = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link rel="stylesheet" href="css/sdb.css">
</head>
<body>
<div class="container">

    <div class="header-actions">
        <a href="student_logout.php" class="logout-button" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>

    <h2>Welcome, <?php echo htmlspecialchars($student['full_name']); ?></h2>

    <h3>Your Information</h3>
    <form method="POST" action="update_student_info.php" onsubmit="return validateForm(this);">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($student['full_name']); ?>" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="Male" <?php if($student['gender']=='Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($student['gender']=='Female') echo 'selected'; ?>>Female</option>
        </select>

        <label>Birthdate:</label>
        <input type="date" name="birthdate" value="<?php echo $student['birthdate']; ?>" required>

        <label>Department:</label>
        <input type="text" name="department" value="<?php echo htmlspecialchars($student['department']); ?>" required>

        <label>Course:</label>
        <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>" required>

        <label>Year Level:</label>
        <select name="year_level" required>
            <option <?php if($student['year_level']=='1st Year') echo 'selected'; ?>>1st Year</option>
            <option <?php if($student['year_level']=='2nd Year') echo 'selected'; ?>>2nd Year</option>
            <option <?php if($student['year_level']=='3rd Year') echo 'selected'; ?>>3rd Year</option>
            <option <?php if($student['year_level']=='4th Year') echo 'selected'; ?>>4th Year</option>
        </select>

        <label>Section:</label>
        <input type="text" name="section" value="<?php echo htmlspecialchars($student['section']); ?>" required>

        <label>Status:</label>
        <select name="student_status" required>
            <option <?php if($student['student_status']=='Regular') echo 'selected'; ?>>Regular</option>
            <option <?php if($student['student_status']=='Irregular') echo 'selected'; ?>>Irregular</option>
        </select>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>

        <button type="submit">Update Info</button>
    </form>

</div>

<script>
// Basic form validation
function validateForm(form){
    const fields = form.querySelectorAll("input[required], select[required]");
    for(const field of fields){
        if(field.value.trim() === ""){
            alert("Please fill out all required fields.");
            field.focus();
            return false;
        }
    }
    return true;
}
</script>
</body>
</html>