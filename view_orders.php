<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // Use your DB password if set
$dbname = "bookstore"; // Replace with your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM orderbyuser";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders by User</title>
    <link rel="stylesheet" href="style.css"> <!-- Optional CSS file -->
    <style>
        /* Basic table styling if style.css not present */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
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
    <h1>Orders List</h1>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <?php
                    // Print table headers
                    $firstRow = $result->fetch_assoc();
                    foreach (array_keys($firstRow) as $column) {
                        echo "<th>" . htmlspecialchars($column) . "</th>";
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                // Print first row
                echo "<tr>";
                foreach ($firstRow as $value) {
                    echo "<td>" . htmlspecialchars($value) . "</td>";
                }
                echo "</tr>";

                // Print remaining rows
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    foreach ($row as $value) {
                        echo "<td>" . htmlspecialchars($value) . "</td>";
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>
<a href="http://localhost/bookstore/main.html" class="back-button">Back to Home</a>

</body>
</html>

<?php
$conn->close();
?>
