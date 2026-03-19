<?php
session_start();
include 'config.php';

$error = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // --- 1. Check Admin ---
    $stmt = $conn->prepare("SELECT id, full_name, password FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        $stmt->bind_result($id, $fullname, $hashed_password);
        $stmt->fetch();

        if(password_verify($password, $hashed_password)){
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_name'] = $fullname;
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Incorrect password for admin!";
        }

    } else {
        // --- 2. Check Students ---
        $stmt = $conn->prepare("SELECT id, full_name, password FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0){
            $stmt->bind_result($id, $full_name, $hashed_password);
            $stmt->fetch();

            if(password_verify($password, $hashed_password)){
                $_SESSION['student_id'] = $id;
                $_SESSION['student_name'] = $full_name;
                header("Location: student_dashboard.php");
                exit;
            } else {
                $error = "Incorrect password for student!";
            }
        } else {
            $error = "Email not found!";
        }
    }

    $stmt->close();
    $conn->close();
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

<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container">
    <h2>User-Login</h2>
    <form method="POST" id="loginForm" novalidate>
    <input type="email" name="email" id="email" placeholder="Email">
    <p class="error" id="emailError"></p>

    <div class="password-wrapper">
        <input type="password" name="password" id="password" placeholder="Password">
        <i class="fa-regular fa-eye toggle-password" id="togglePassword"></i>
    </div>
    <p class="error" id="passwordError"></p>

    <button type="submit" name="login">Login</button>
</form>
    <?php if($error != "") echo "<p class='error'>$error</p>"; ?>

    <p class="register-text">Don't have an account? <a href="register_student.php">Register as Student</a></p>
    <p class="admin-info">Admin use: admin@example.com / admin123</p>
</div>
<script src="js/lv.js"></script>
</body>
</html>