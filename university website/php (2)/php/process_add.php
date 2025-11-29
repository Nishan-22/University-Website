<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $faculty = $_POST['faculty'];
    $fee = $_POST['fee'];
    

    $password = null;
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    }

    
    $photo = $_FILES['photo']['name'];
    $photo_tmp = $_FILES['photo']['tmp_name'];
    $photo_path = null;
    
    if ($photo) {
        $photo_path = 'uploads/' . basename($photo);
        if (move_uploaded_file($photo_tmp, $photo_path)) {
            
        } else {
            echo "Failed to upload photo!";
            exit;
        }
    } else {
        
        $stmt = $pdo->prepare("SELECT photo FROM students WHERE id = ?");
        $stmt->execute([$id]);
        $student = $stmt->fetch();
        $photo_path = $student['photo']; 
    }

    if ($password) {
        
        $stmt = $pdo->prepare("UPDATE students SET name = ?, username = ?, email = ?, phone = ?, dob = ?, age = ?, gender = ?, faculty = ?,fee=?, password = ?, photo = ? WHERE id = ?");
        $stmt->execute([$name, $username, $email, $phone, $dob, $age, $gender, $faculty,$fee, $password, $photo_path, $id]);
    } else {
        
        $stmt = $pdo->prepare("UPDATE students SET name = ?, username = ?, email = ?, phone = ?, dob = ?, age = ?, gender = ?, faculty = ?, fee=?,photo = ? WHERE id = ?");
        $stmt->execute([$name, $username, $email, $phone, $dob, $age, $gender, $faculty, $fee, $photo_path, $id]);
    }

    
    header("Location:index.php");
    exit();
}
?>
