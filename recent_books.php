<?php
// Database connection settings
$host = "localhost";
$user = "root";
$password = "";
$dbname = "bookstore";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL nested query
$sql = "
    SELECT book_id, title, publication_date
    FROM books
    WHERE book_id IN (
        SELECT book_id
        FROM books
        WHERE publication_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    )
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recent Books</title>
    <link rel="stylesheet" type="text/css" href="style.css">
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

<h1>Books Published in the Last 6 Months</h1>

<?php if ($result && $result->num_rows > 0): ?>
    <table>
        <tr>
            <th>Book ID</th>
            <th>Title</th>
            <th>Publication Date</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row["book_id"]); ?></td>
            <td><?php echo htmlspecialchars($row["title"]); ?></td>
            <td><?php echo htmlspecialchars($row["publication_date"]); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>No recent books found.</p>
<?php endif; ?>

<?php $conn->close(); ?>
<a href="http://localhost/bookstore/main.html" class="back-button">Back to Home</a>

</body>
</html>
