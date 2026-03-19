<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'];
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

    $sql = "UPDATE students SET 
        student_number='$student_number', 
        full_name='$full_name', 
        gender='$gender', 
        birthdate='$birthdate', 
        department='$department', 
        course='$course', 
        year_level='$year_level', 
        section='$section', 
        student_status='$student_status', 
        email='$email'
        WHERE id='$id'";

    if($conn->query($sql) === TRUE){
        header("Location: admin_dashboard.php");
    } else {
        echo "Error updating student: " . $conn->error;
    }
}
?>