<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $current_address = $_POST['current_address'];
    $faculty = $_POST['faculty'];
    $fee=$_POST['fee'];
    $reg=$_POST['regnum'];
    $enrollment_year = $_POST['enrollment_year'];
    $academic_year = $_POST['academic_year'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);


    $photo = $_FILES['photo']['name'];
    $photo_tmp = $_FILES['photo']['tmp_name'];
    $photo_folder = 'uploads/' . basename($photo);

    if (move_uploaded_file($photo_tmp, $photo_folder)) {
        $photo_path = $photo_folder; 
    } else {
        $photo_path = null; 
    }


    $result = $_FILES['result']['name'];
    $result_tmp = $_FILES['result']['tmp_name'];
    $result_folder = 'uploads/results/' . basename($result);

    if (move_uploaded_file($result_tmp, $result_folder)) {
        $result_path = $result_folder;
    } else {
        $result_path = null;
    }

    $stmt = $pdo->prepare("INSERT INTO students (name, username, email, phone, dob, age, gender, address, current_address, faculty,fee, enrollment_year,regnum, academic_year, password, photo, result) VALUES (?,?,?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $username, $email, $phone, $dob, $age, $gender, $address, $current_address, $faculty,$fee, $enrollment_year,$reg, $academic_year, $password, $photo_path, $result_path]);

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="stud.css">
</head>
<body>
    <h2>Register</h2>
    <div class="regs">
        <form action="register.php" method="POST" enctype="multipart/form-data" id="registrationForm">
         
            <h3>Personal Details</h3>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required><br>

            <label for="username">Guardian Name:</label>
            <input type="text" id="username" name="username" required><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required><br>

            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone"><br>

            <label for="dob">Date of Birth:</label>
            <input type="date" id="dob" name="dob"><br>

            <label for="age">Age:</label>
            <input type="number" id="age" name="age"><br>

            <label for="gender">Gender:</label>
            <select id="gender" name="gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select><br>

            <label for="photo">Profile Photo:</label>
            <input type="file" id="photo" name="photo" accept="image/*"><br>


            <h3>Address Details</h3>
            <label for="address">Permanent Address:</label>
            <textarea id="address" name="address" rows="3" required></textarea><br>

            <label for="current_address">Current Address:</label>
            <textarea id="current_address" name="current_address" rows="3" required></textarea><br>

        
            <h3>Academic Details</h3>
            <label for="faculty">Faculty:</label>
            <select id="faculty" name="faculty">
                <option value="BIT">BIT</option>
                <option value="BALLB">BALLB</option>
                <option value="BSM">BSM</option>
                <option value="BPH">BPH</option>
                <option value="SE">SE</option>
                <option value="CE">CE</option>
            </select><br>

            <label for="fee">Fee:</label>
            <select id="fee" name="fee">
                <option value="Paid">Paid</option>
                <option value="Not paid">Not Paid</option>
               
            </select><br>

            <label for="enrollment_year">Enrollment Year:</label>
            <input type="number" id="enrollment_year" name="enrollment_year" required><br>

            <label for="regnum">Registration Number:</label>
            <input type="number" id="regnum" name="regnum" required><br>

            <label for="academic_year">Academic Year:</label>
            <select id="academic_year" name="academic_year">
                <option value="1">1st Year</option>
                <option value="2">2nd Year</option>
                <option value="3">3rd Year</option>
                <option value="4">4th Year</option>
            </select><br>

         
            <h3>Upload Result</h3>
            <label for="result">Result (PDF):</label>
            <input type="file" id="result" name="result" accept="application/pdf"><br>

            <h3>Login Credentials</h3>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br>

            <input type="submit" value="Register">
        </form>
    </div>
</body>
</html>


<script>
    document.getElementById("registrationForm").addEventListener("submit", function(event) {
        const name = document.getElementById("name").value.trim();
        const username = document.getElementById("username").value.trim();
        const email = document.getElementById("email").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const dob = document.getElementById("dob").value;
        const age = document.getElementById("age").value;
        const gender = document.getElementById("gender").value;
        const faculty = document.getElementById("faculty").value;
        const photo = document.getElementById("photo").files[0];
        const password = document.getElementById("password").value;

       
        if (name === "" || username === "" || email === "" || password === "") {
            alert("Please fill out all required fields.");
            event.preventDefault();
            return;
        }

      
        const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            event.preventDefault();
            return;
        }

       
       
        if (!/^\d{10}$/.test(phone)) {
                alert("Phone number must contain exactly 10 digits.");
                event.preventDefault();
                return;
            }

            const passwordPattern = /^(?=.*[A-Z])(?=.*[a-z])(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;
            if (!passwordPattern.test(password)) {
                alert("Password must be at least 8 characters long and include one uppercase letter, one lowercase letter, and one special character.");
                event.preventDefault();
                return;
            }

       
        if (age !== "" && (!Number.isInteger(Number(age)) || age <= 0)) {
            alert("Please enter a valid age.");
            event.preventDefault();
            return;
        }

       
        if (photo) {
            const allowedTypes = ["image/jpeg", "image/png", "image/gif"];
            if (!allowedTypes.includes(photo.type)) {
                alert("Profile photo must be an image (jpeg, png, gif).");
                event.preventDefault();
                return;
            }
        }

       
        
        
        if (dob && new Date(dob) > new Date()) {
            alert("Please enter a valid date of birth.");
            event.preventDefault();
            return;
        }
    });
    </script>
</body>
</html>