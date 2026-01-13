<?php
session_start();

// DB Connection
$mysqli = new mysqli("localhost", "root", "", "bookstore");
if ($mysqli->connect_error) {
    die("DB error: " . $mysqli->connect_error);
}

// Get form inputs (make sure login.html has inputs with these names: name, password, role)
$inputName = $_POST['name'] ?? '';
$inputPass = $_POST['password'] ?? '';
$inputRole = $_POST['role'] ?? 'customer';

// Prepared statement (using 'name' column, not 'username')
$sql = "SELECT user_id, name,email, password, role 
        FROM users 
        WHERE name = ? AND role = ? 
        LIMIT 1";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ss", $inputName, $inputRole);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows === 1) {
    $row = $res->fetch_assoc();

    // Check password (assuming you used password_hash() when registering)
    if (password_verify($inputPass, $row['password'])) {
        $_SESSION['username'] = $row['name'];
        $_SESSION['role'] = $row['role'];

        if ($row['role'] === 'admin') {
            header("Location: login_admin.html");
        } else {
            header("Location: login_user.html");
        }
        exit;
    } else {
        echo "<h3>❌ Invalid password.</h3><a href='login.html'>Try again</a>";
    }
} else {
    echo "<h3>⚠️ User not found for that role.</h3><a href='register.html'>Register here</a>";
}
?>
