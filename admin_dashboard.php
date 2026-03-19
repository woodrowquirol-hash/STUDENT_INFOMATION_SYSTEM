<?php
session_start();
include 'config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

// Fetch students with optional search
$search = '';
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $stmt = $conn->prepare("SELECT * FROM students WHERE full_name LIKE ? OR email LIKE ?");
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
}else{
    $result = $conn->query("SELECT * FROM students");
}

// Statistics
$total = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$regular = $conn->query("SELECT COUNT(*) as count FROM students WHERE student_status='Regular'")->fetch_assoc()['count'];
$irregular = $conn->query("SELECT COUNT(*) as count FROM students WHERE student_status='Irregular'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="css/admindashboard.css">
</head>
<body>
<div class="container">

    <!-- Logout -->
    <div style="text-align: right; margin-bottom: 20px;">
        <a href="admin_logout.php" class="logout-button" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>

    <!-- Page Header -->
    <h2 class="page-header">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></h2>

    <!-- Dashboard Cards -->
    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Students</h3>
            <p><?php echo $total; ?></p>
        </div>
        <div class="card">
            <h3>Regular Students</h3>
            <p><?php echo $regular; ?></p>
        </div>
        <div class="card">
            <h3>Irregular Students</h3>
            <p><?php echo $irregular; ?></p>
        </div>
    </div>

    <!-- Search -->
    <div class="search">
        <form method="GET" class="search-wrapper">
            <input type="text" name="search" placeholder="Search by name or email" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn">Search</button>
        </form>
    </div>

    <!-- Students Table -->
    <div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Student Number</th>
                <th>Full Name</th>
                <th>Gender</th>
                <th>Birthdate</th>
                <th>Department</th>
                <th>Course</th>
                <th>Year</th>
                <th>Section</th>
                <th>Status</th>
                <th>Email</th>
                <th>Date Registered</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['student_number']); ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $row['birthdate']; ?></td>
                <td><?php echo htmlspecialchars($row['department']); ?></td>
                <td><?php echo htmlspecialchars($row['course']); ?></td>
                <td><?php echo $row['year_level']; ?></td>
                <td><?php echo htmlspecialchars($row['section']); ?></td>
                <td><?php echo $row['student_status']; ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="edit-button">Edit</a>
                    <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="delete-button" onclick="return confirm('Delete this student?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>

</div>
</body>
</html>