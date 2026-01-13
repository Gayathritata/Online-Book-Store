<?php
$servername = "localhost";
$username = "root";
$password = ""; // Use your MySQL password here
$database = "bookstore"; // Change to your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL Query
$sql = "SELECT O.ORDER_ID, U.USER_ID, U.NAME, U.EMAIL, O.ORDER_DATE, O.TOTAL_AMOUNT, O.STATUS 
        FROM USERS U 
        JOIN ORDERS O ON U.USER_ID = O.USER_ID";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order List</title>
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
    <h2>Order List</h2>
    <table>
        <tr>
            <th>ORDER ID</th>
            <th>USER ID</th>
            <th>NAME</th>
            <th>EMAIL</th>
            <th>ORDER DATE</th>
            <th>TOTAL AMOUNT</th>
            <th>STATUS</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['ORDER_ID']}</td>
                        <td>{$row['USER_ID']}</td>
                        <td>{$row['NAME']}</td>
                        <td>{$row['EMAIL']}</td>
                        <td>{$row['ORDER_DATE']}</td>
                        <td>{$row['TOTAL_AMOUNT']}</td>
                        <td>{$row['STATUS']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No results found</td></tr>";
        }
        $conn->close();
        ?>
    </table>
    <a href="http://localhost/bookstore/main.html" class="back-button">Back to Home</a>
</body>
</html>
