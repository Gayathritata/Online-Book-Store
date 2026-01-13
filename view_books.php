<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "bookstore";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all books
$sql = "SELECT * FROM avail_books";  // Or use: SELECT * FROM books
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>All Books</title>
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
  <h1>All Books in Store</h1>
  <table border="1" cellpadding="10" style="margin:auto;">
    <tr>
      <th>ID</th><th>Title</th><th>Author</th><th>Genre</th>
      <th>Price</th><th>Stock</th><th>Publication Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['book_id'] ?></td>
        <td><?= $row['title'] ?></td>
        <td><?= $row['author'] ?></td>
        <td><?= $row['genre'] ?></td>
        <td>₹<?= $row['price'] ?></td>
        <td><?= $row['stock_quantity'] ?></td>
        <td><?= $row['publication_date'] ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
  <a href="http://localhost/bookstore/main.html" class="back-button">Back to Home</a>
</body>
</html>

<?php
$conn->close();
?>
