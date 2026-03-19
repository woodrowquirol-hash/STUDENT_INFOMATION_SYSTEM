<?php
include 'config.php';

$error = "";

if(isset($_POST['submit'])){
    $student_number = $_POST['student_number'];
    $full_name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $department = $_POST['department'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $section = $_POST['section'];
    $student_status = $_POST['student_status'];
    $email = $_POST['email'];
    $password_input = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $created_at = date("Y-m-d H:i:s");

    // ✅ Check if passwords match
    if($password_input !== $confirm_password){
        $error = "Passwords do not match!";
    } else {
        $password = password_hash($password_input, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO students (student_number, full_name, gender, birthdate, department, course, year_level, section, student_status, email, password, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssssss", $student_number, $full_name, $gender, $birthdate, $department, $course, $year_level, $section, $student_status, $email, $password, $created_at);

        if($stmt->execute()){
            header("Location: registration_success.php");
            exit;
        } else {
            $error = "Error: ".$stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        .password-wrapper {
    position: relative;
    display: inline-block;
    width: 100%;
}   

.password-wrapper input[type="password"] {
    padding-right: 40px; /* space for eye icon */
}

.password-wrapper .toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #002147; /* CTU Navy to match your theme */
    font-size: 16px;
    transition: 0.3s;
}

.password-wrapper .toggle-password:hover {
    color: #FFD100; /* Gold hover to match your theme */
}
    </style>
    
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Registration</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .password-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }   
    .password-wrapper input[type="password"],
    .password-wrapper input[type="text"] {
        padding-right: 40px; /* space for eye icon */
    }
    .password-wrapper .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #002147; /* CTU Navy */
        font-size: 16px;
        transition: 0.3s;
    }
    .password-wrapper .toggle-password:hover {
        color: #FFD100; /* Gold hover */
    }
    .error {
        color: red;
        font-size: 0.9em;
        margin-top: 2px;
        margin-bottom: 8px;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Student Registration</h2>
    <form id="registrationForm" method="POST" novalidate>

        <label>Student Number:</label>
        <input type="text" name="student_number" id="student_number" placeholder="Enter Student Number">
        <p class="error" id="student_numberError"></p>

        <label>Full Name:</label>
        <input type="text" name="full_name" id="full_name" placeholder="Enter Full Name">
        <p class="error" id="full_nameError"></p>

        <label>Gender:</label>
        <select name="gender" id="gender">
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
        </select>
        <p class="error" id="genderError"></p>

        <label>Birthdate:</label>
        <input type="date" name="birthdate" id="birthdate">
        <p class="error" id="birthdateError"></p>

        <label>Department:</label>
        <input type="text" name="department" id="department" placeholder="Enter Department">
        <p class="error" id="departmentError"></p>

        <label>Course:</label>
        <input type="text" name="course" id="course" placeholder="Enter Course">
        <p class="error" id="courseError"></p>

        <label>Year Level:</label>
        <select name="year_level" id="year_level">
            <option value="">Select Year</option>
            <option>1st Year</option>
            <option>2nd Year</option>
            <option>3rd Year</option>
            <option>4th Year</option>
        </select>
        <p class="error" id="year_levelError"></p>

        <label>Section:</label>
        <input type="text" name="section" id="section" placeholder="Ex. BSIT-1A">
        <p class="error" id="sectionError"></p>

        <label>Status:</label>
        <select name="student_status" id="student_status">
            <option value="">Select Status</option>
            <option>Regular</option>
            <option>Irregular</option>
        </select>
        <p class="error" id="student_statusError"></p>

        <label>Email:</label>
        <input type="email" name="email" id="email" placeholder="Enter Email">
        <p class="error" id="emailError"></p>

        <label>Password:</label>
        <div class="password-wrapper">
            <input type="password" name="password" id="password" placeholder="Enter Password">
            <i class="fa-regular fa-eye toggle-password" id="togglePassword"></i>
        </div>
        <p class="error" id="passwordError"></p>

        <label>Confirm Password:</label>
        <div class="password-wrapper">
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password">
            <i class="fa-regular fa-eye toggle-password" id="toggleConfirmPassword"></i>
        </div>
        <p class="error" id="confirm_passwordError"></p>

        <button type="submit" name="submit">Register</button>

    </form>

    <?php if(isset($error) && $error != "") echo "<p class='error'>$error</p>"; ?>
</div>

<script src="js/rv.js"></script>
</body>
</html>