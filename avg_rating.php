<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "bookstore";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query
$sql = "SELECT BOOK_ID, TITLE 
        FROM BOOKS 
        WHERE BOOK_ID IN (
            SELECT BOOK_ID 
            FROM REVIEWS 
            GROUP BY BOOK_ID 
            HAVING AVG(RATING) > 4
        )";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Highly Rated Books</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 60%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 10px;
            text-align: center;
        }
        h2 {
            margin-top: 40px;
        }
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
    <h1>Books Rated Higher Than 4</h1>
    <table>
        <thead>
            <tr>
                <th>Book ID</th>
                <th>Title</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . htmlspecialchars($row['BOOK_ID']) . "</td>
                            <td>" . htmlspecialchars($row['TITLE']) . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='2'>No highly rated books found.</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
     <a href="http://localhost/bookstore/main.html" class="back-button">Back to Home</a>
</body>
</html>
