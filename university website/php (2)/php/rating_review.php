<?php
include 'db.php'; 


$stmt = $pdo->prepare("SELECT * FROM reviews ORDER BY created_at DESC");
$stmt->execute();
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

$avgStmt = $pdo->prepare("SELECT AVG(rating) as avg_rating FROM reviews");
$avgStmt->execute();
$averageRating = $avgStmt->fetch(PDO::FETCH_ASSOC)['avg_rating'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userName = $_POST['user_name'];
    $rating = (int)$_POST['rating'];
    $review = $_POST['review'];

    $stmt = $pdo->prepare("INSERT INTO reviews (user_name, rating, review) VALUES (?, ?, ?)");
    $stmt->execute([$userName, $rating, $review]);

    header("Location: rating_review.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ratings and Reviews</title>
    <link rel="stylesheet" href="rating.css">
    <script src="https://kit.fontawesome.com/bb7be218d0.js" crossorigin="anonymous"></script>
</head>
<body>

        <nav id="sidebar" >
       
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
    <h2>Ratings and Reviews</h2>

  
    <div>
        <h3>Average Rating: <?php echo number_format($averageRating, 1); ?> / 5</h3>
    </div>

    <form action="rating_review.php" method="POST" class="review-form">
        <label for="user_name">Your Name:</label>
        <input type="text" id="user_name" name="user_name" required><br>

        <label for="rating">Rating (1-5):</label>
        <select id="rating" name="rating" required>
            <option value="1">1 - Poor</option>
            <option value="2">2 - Fair</option>
            <option value="3">3 - Good</option>
            <option value="4">4 - Very Good</option>
            <option value="5">5 - Excellent</option>
        </select><br>

        <label for="review">Review:</label>
        <textarea id="review" name="review" rows="4" required></textarea><br>

        <input type="submit" value="Submit Review">
    </form>

    <div class="reviews">
        <h3>All Reviews:</h3>
        <?php foreach ($reviews as $review) { ?>
            <div class="review">
                <strong><?php echo htmlspecialchars($review['user_name']); ?></strong> 
                (Rating: <?php echo $review['rating']; ?>/5)
                <p><?php echo htmlspecialchars($review['review']); ?></p>
                <small>Submitted on: <?php echo $review['created_at']; ?></small>
            </div>
            <hr>
        <?php } ?>
    </div>
</body>
</html>
