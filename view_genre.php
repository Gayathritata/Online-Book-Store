<!DOCTYPE html>
<html>
<head>
    <title>Search Books by Genre</title>
    <link rel="stylesheet" href="style.css">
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

<h1>Search Books by Genre</h1>

<!-- Genre Input Form -->
<form action="genre.php" method="POST">
    <label for="genre">Enter Genre:</label>
    <input type="text" name="genre" id="genre" required>
    <button type="submit">Search</button>
</form>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database credentials
$host = "localhost";
$username = "root";
$password = "";
$dbname = "bookstore";

// Create DB connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("<p>Connection failed: " . $conn->connect_error . "</p>");
}

// If form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['genre'])) {
    $genre = $_POST['genre'];

    // Use view instead of table
    $sql = "SELECT * FROM genre WHERE genre = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $genre);
    $stmt->execute();
    $result = $stmt->get_result();

    // Show results
    if ($result->num_rows > 0) {
        echo "<h2>Books in " . htmlspecialchars($genre) . "</h2><ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li><strong>" . htmlspecialchars($row['title']) . "</strong> by " . htmlspecialchars($row['author']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No books found in that genre.</p>";
    }

    $stmt->close();
}

// Close connection
$conn->close();
?>
<a href="http://localhost/bookstore/main.html" class="back-button">Back to Home</a>


</body>
</html>
