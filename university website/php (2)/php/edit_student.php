<?php
include 'db.php';


if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Student ID is missing. Please provide a valid student ID.";
    exit;  
}

$id = $_GET['id'];


$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    echo "Student not found!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="edit.css">
</head>
<body>
    <h2>Edit Student</h2>
    <form action="process_add.php" id="form"  method="POST" enctype="multipart/form-data" >
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo $student['name']; ?>" required><br>

        <label for="username">Guardian:</label>
        <input type="text" id="username" name="username" value="<?php echo $student['username']; ?>" required><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $student['email']; ?>" required><br>

        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" value="<?php echo $student['phone']; ?>"><br>

        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" value="<?php echo $student['dob']; ?>"><br>

        <label for="age">Age:</label>
        <input type="number" id="age" name="age" value="<?php echo $student['age']; ?>"><br>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender">
            <option value="Male" <?php echo ($student['gender'] == "Male") ? "selected" : ""; ?>>Male</option>
            <option value="Female" <?php echo ($student['gender'] == "Female") ? "selected" : ""; ?>>Female</option>
            <option value="Other" <?php echo ($student['gender'] == "Other") ? "selected" : ""; ?>>Other</option>
        </select><br>

        <label for="faculty">Faculty:</label>
        <select id="faculty" name="faculty">
            <option value="BIT" <?php echo ($student['faculty'] == "BIT") ? "selected" : ""; ?>>BIT</option>
            <option value="BALLB" <?php echo ($student['faculty'] == "BALLB") ? "selected" : ""; ?>>BALLB</option>
            <option value="BSM" <?php echo ($student['faculty'] == "BSM") ? "selected" : ""; ?>>BSM</option>
            <option value="BPH" <?php echo ($student['faculty'] == "BPH") ? "selected" : ""; ?>>BPH</option>
        </select><br>

        <label for="fee">fee:</label>
        <select id="fee" name="fee">
            <option value="Paid" <?php echo ($student['fee'] == "Paid") ? "selected" : ""; ?>>Paid</option>
            <option value="Not paid" <?php echo ($student['fee'] == "Not paid") ? "selected" : ""; ?>>Not Paid</option>
            
        </select><br>

        <label for="photo">Profile Photo:</label>
        <input type="file" id="photo" name="photo" accept="image/*"><br>
        <?php if ($student['photo']) { ?>
            <img src="<?php echo $student['photo']; ?>" alt="Current Profile Picture" width="100"><br>
        <?php } ?>

        <label for="password">Password (Leave blank if you don't want to change):</label>
        <input type="password" id="password" name="password"><br>

        <input type="submit" value="Update Student">
    </form>
  
    </script>
</body>
</html>
