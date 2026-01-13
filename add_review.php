<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "bookstore");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check and collect inputs
if (
    isset($_POST['user_id'], $_POST['book_id'], $_POST['rating'], $_POST['comment']) &&
    !empty($_POST['user_id']) && !empty($_POST['book_id']) &&
    !empty($_POST['rating']) && !empty($_POST['comment'])
) {
    $user_id = intval($_POST['user_id']);
    $book_id = intval($_POST['book_id']);
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);

    // Correct column names: rating and review_text
    $stmt = $conn->prepare("INSERT INTO reviews (user_id, book_id, rating, review_text) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $user_id, $book_id, $rating, $comment);

    if ($stmt->execute()) {
        echo "<h3 style='color:green;'>✅ Review submitted successfully!</h3>";
    } else {
        echo "<h3 style='color:red;'>❌ Error: " . $stmt->error . "</h3>";
    }

    $stmt->close();
} else {
    echo "<h3 style='color:red;'>❌ Invalid input. All fields are required.</h3>";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Back to Home</title>
  <style>
    .back-button {
      display: inline-block;
      padding: 10px 20px;
      background-color: #4CAF50;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: background-color 0.3s ease;
      margin-top: 30px;
    }

    .back-button:hover {
      background-color: #45a049;
    }
  </style>
</head>
<body>

  <a href="http://localhost/bookstore/main.html" class="back-button">Back to Home</a>

</body>
</html>
