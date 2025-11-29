<?php include 'db.php';

if (isset($_SESSION['admin_email'])) {
    
    echo "<h1>Welcome, " . $_SESSION['admin_email'] . "!</h1>";
   
}
 ?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student List</title>
    <link rel="stylesheet" href="stud.css">
    
</head>
<body>
    <h2>Student List</h2>
    <a href="register.php">Add New Student</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Guardian</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Date of Birth</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Faculty</th>
            <th>Fee</th>
            <th>Profile Photo</th>
            <th>Actions</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM students");
        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['name']}</td>";
            echo "<td>{$row['username']}</td>";
            echo "<td>{$row['email']}</td>";
            echo "<td>{$row['phone']}</td>";
            echo "<td>{$row['address']}</td>";
            echo "<td>{$row['dob']}</td>";
            echo "<td>{$row['age']}</td>";
            echo "<td>{$row['gender']}</td>";
            echo "<td>{$row['faculty']}</td>";
            echo "<td>{$row['fee']}</td>";
            echo "<td><img src='{$row['photo']}' alt='Profile Photo' width='50' height='50'></td>";
            echo "<td>
                    <a href='edit_student.php?id={$row['id']}'>Edit</a> |
                    <a href='delete_student.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>
    <button type="submit" id="log" class="admin"  onclick="log()">Logout</button>
    <script src="script.js"></script>
</body>
</html>
