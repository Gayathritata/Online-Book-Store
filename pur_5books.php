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

// SQL to get users who ordered more than 5 items
$sql = "SELECT USER_ID 
        FROM ORDERS O 
        JOIN ORDER_ITEMS OI ON O.ORDER_ID = OI.ORDER_ID 
        GROUP BY USER_ID 
        HAVING SUM(OI.QUANTITY) > 5";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users With More Than 5 Items Ordered</title>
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
    <h1>Users Who Ordered More Than 5 Items</h1>
    <table>
        <thead>
            <tr>
                <th>User ID</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>" . htmlspecialchars($row['USER_ID']) . "</td></tr>";
                }
            } else {
                echo "<tr><td colspan='1'>No users found with more than 5 items ordered.</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
    <a href="http://localhost/bookstore/main.html" class="back-button">Back to Home</a>
</body>
</html>
