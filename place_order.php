<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p_user_id = isset($_POST["user_id"]) ? intval($_POST["user_id"]) : 0;
    $p_book_id = isset($_POST["book_id"]) ? intval($_POST["book_id"]) : 0;
    $p_quantity = isset($_POST["quantity"]) ? intval($_POST["quantity"]) : 0;
    $p_status = isset($_POST["status"]) ? $_POST["status"] : "Pending";

    if ($p_user_id <= 0 || $p_book_id <= 0 || $p_quantity <= 0 || empty($p_status)) {
        die("Invalid input. All values must be filled and valid.");
    }

    $conn = new mysqli("localhost", "root", "", "bookstore");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // ✅ Use placeholders (?) and bind_param correctly
    $stmt = $conn->prepare("CALL process_order(?, ?, ?, ?)");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // ✅ Bind the values in correct order and types: i = integer, s = string
    $stmt->bind_param("iiis", $p_user_id, $p_book_id, $p_quantity, $p_status);

    if ($stmt->execute()) {
        echo "<h3 style='color:green;'>✅ Order placed successfully!</h3>";
    } else {
        echo "<h3 style='color:red;'>❌ Error: " . $stmt->error . "</h3>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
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
