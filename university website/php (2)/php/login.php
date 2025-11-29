<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    
    $stmt = $pdo->prepare("SELECT * FROM students WHERE email = ?");
    $stmt->execute([$email]);
    $student = $stmt->fetch();

   
    if ($student && password_verify($password, $student['password'])) {
        $_SESSION['student_id'] = $student['id']; 
        header("Location: student_profile.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<script src="https://kit.fontawesome.com/bb7be218d0.js" crossorigin="anonymous"></script>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="stud.css">
</head>
<body>
<div class="whole">
        <nav id="sidebar">
        
        <a href="home.php" class="h"><i class="fa-solid fa-house"></i>Home</a>
            <a href="program.php"><i class="fa-solid fa-book"></i>Program</a>
            <a href="about.php"><i class="fa-solid fa-address-card"></i>About</a>
            <a href="vacancy.php"><i class="fa-solid fa-newspaper"></i>Vacancy </a>
            <a href="contact.php"><i class="fa-solid fa-address-book"></i>Contact</a>
            <a href="event.php"><i class="fa-solid fa-address-book"></i>Notice</a>
            <a href="gallary.php"><i class="fa-regular fa-image"></i></i>Gallary</a>
            <a href="rating_review.php"><i class="fa-regular fa-star"></i>Rating</a>
            <a href="login.php"><i class="fa-solid fa-right-to-bracket"></i>Login</a>
            
           
           
        </nav>
    <div class="body">
        <div class="form">
    <h2>Login</h2>
    <form action="login.php" method="POST">
        <div class="box">
        <label for="username">Email:</label>
        <input type="email" id="email" name="email" required><br>
        </div>
         <div class="box">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>
        </div>

        <input type="submit" class="button" value="Login">
     
        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    </form>
    </div>
    </div>
</body>
</html>
