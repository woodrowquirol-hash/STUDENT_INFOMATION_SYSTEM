<?php
session_start();
if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit;
}
include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'];
    $full_name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $department = $_POST['department'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $section = $_POST['section'];
    $student_status = $_POST['student_status'];
    $email = $_POST['email'];

    // Only update this student's record
    $sql = "UPDATE students SET 
        full_name='$full_name',
        gender='$gender',
        birthdate='$birthdate',
        department='$department',
        course='$course',
        year_level='$year_level',
        section='$section',
        student_status='$student_status',
        email='$email'
        WHERE id='$id' AND id=".$_SESSION['student_id'];

    if($conn->query($sql) === TRUE){
        header("Location: student_dashboard.php");
    } else {
        echo "Error updating info: " . $conn->error;
    }
}
?>