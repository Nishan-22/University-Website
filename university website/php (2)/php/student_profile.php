<?php
include 'db.php';
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}


$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$_SESSION['student_id']]);
$student = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>
<div class="container">
        <h2>Student Profile</h2>
        <div class="profile-image">
            <img src="<?php echo $student['photo'] ?: 'default-profile.png'; ?>" alt="Profile Photo">
        </div>
        <div class="details">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($student['name']); ?></p>
            <p><strong>Guardian Name:</strong> <?php echo htmlspecialchars($student['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($student['phone']); ?></p>
            <p><strong>Permanent Address:</strong> <?php echo htmlspecialchars($student['address']); ?></p>
            <p><strong>Current Address:</strong> <?php echo htmlspecialchars($student['current_address']); ?></p>
            <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($student['dob']); ?></p>
            <p><strong>Age:</strong> <?php echo htmlspecialchars($student['age']); ?></p>
            <p><strong>Gender:</strong> <?php echo htmlspecialchars($student['gender']); ?></p>
            <p><strong>Faculty:</strong> <?php echo htmlspecialchars($student['faculty']); ?></p>
            <p><strong>Fee:</strong> <?php echo htmlspecialchars($student['fee']); ?></p>
            <p><strong>Registration Number:</strong> <?php echo htmlspecialchars($student['regnum']); ?></p>
            <p><strong>Enrollment Year:</strong> <?php echo htmlspecialchars($student['enrollment_year']); ?></p>
            <p><strong>Academic Year:</strong> <?php echo htmlspecialchars($student['academic_year']); ?> Year</p>
            <p><strong>Result:</strong> 
                <?php if ($student['result']): ?>
                    <a href="<?php echo htmlspecialchars($student['result']); ?>" target="_blank">View PDF</a>
                <?php else: ?>
                    Not Uploaded
                <?php endif; ?>
            </p>
        </div>
        <a class="logout" href="logout.php">Logout</a>
    </div>
</body>

</html>
