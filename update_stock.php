<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "bookstore";

// Connect to database
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Check if POST data is set
if (!isset($_POST['book_id'], $_POST['stock_quantity'])) {
    die("❌ Error: Missing book ID or stock quantity.");
}

// Sanitize input
$book_id = (int) $_POST['book_id'];
$new_stock = (int) $_POST['stock_quantity'];

echo "📘 book_id = $book_id, stock_quantity = $new_stock<br>";

// Prepare stored procedure call
$sql = "CALL update_stock(?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("❌ Prepare failed: " . $conn->error);
}

// Bind parameters
$stmt->bind_param("ii", $book_id, $new_stock);

// Execute and check result
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "✅ Stock updated successfully!";
    } else {
        echo "⚠ Procedure ran, but no rows were updated. Check if book_id exists.";
    }
} else {
    echo "❌ Execution failed: " . $stmt->error;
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
