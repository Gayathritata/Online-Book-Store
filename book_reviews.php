<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "bookstore";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to fetch reviews with book and user info
$sql = "SELECT U.NAME AS user_name, B.TITLE AS book_title, R.RATING, R.REVIEW_TEXT
        FROM REVIEWS R
        JOIN BOOKS B ON R.BOOK_ID = B.BOOK_ID
        JOIN USERS U ON R.USER_ID = U.USER_ID";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Book Reviews</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #ccc;
            text-align: left;
        }

        thead {
            background-color: #4CAF50;
            color: white;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #f1f1f1;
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
    <h1>Book Reviews</h1>
    <table>
        <thead>
            <tr>
                <th>User Name</th>
                <th>Book Title</th>
                <th>Rating</th>
                <th>Review</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['user_name']) ?></td>
                        <td><?= htmlspecialchars($row['book_title']) ?></td>
                        <td><?= htmlspecialchars($row['RATING']) ?></td>
                        <td><?= htmlspecialchars($row['REVIEW_TEXT']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No reviews found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <a href="http://localhost/bookstore/main.html" class="back-button">Back to Home</a>
</body>
</html>

<?php
$conn->close();
?>
