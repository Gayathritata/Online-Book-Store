<?php
// Database connection variables
$host = "localhost";
$user = "root";
$password = ""; // your password if any
$dbname = "bookstore"; // use your database name

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL Query
$sql = "SELECT B.TITLE, R.RATING, R.REVIEW_TEXT
        FROM BOOKS B
        JOIN REVIEWS R ON R.BOOK_ID = B.BOOK_ID";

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
            background-color: #f5f5f5;
            padding: 20px;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px #ccc;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #006699;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        h1 {
            text-align: center;
            color: #333;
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
    <tr>
        <th>Title</th>
        <th>Rating</th>
        <th>Review</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["TITLE"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["RATING"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["REVIEW_TEXT"]) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No reviews found.</td></tr>";
    }
    $conn->close();
    ?>

</table>
<a href="http://localhost/bookstore/main.html" class="back-button">Back to Home</a>
</body>
</html>
