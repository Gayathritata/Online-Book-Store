<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "bookstore";

// Connect
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Get form data
$title = $_POST['title'];
$author = $_POST['author'];
$genre = $_POST['genre'];
$description = $_POST['description'];
$price = $_POST['price'];
$stock = $_POST['stock_quantity'];
$pub_date = $_POST['publication_date'];

// Prepare procedure call
$stmt = $conn->prepare("CALL add_book(?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssdis", $title, $author, $genre, $description, $price, $stock, $pub_date);

if ($stmt->execute()) {
    echo "✅ Book added successfully!";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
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
