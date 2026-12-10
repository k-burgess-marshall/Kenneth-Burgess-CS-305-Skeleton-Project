<?php
session_start();
// Check if user is already logged in, redirect to dashboard
if(isset($_SESSION['username'])) {
header("Location: dashboard.php");
exit();
}

// PHP logic for handling form submission and showing error will go here
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

// 1. Get username and password from $_POST
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// 2. Connect to DB (mysqli_connect)
$conn = mysqli_connect("localhost", "root", "", "user_auth");
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// 3. Prepare a query to select user by username
$stmt = $conn->prepare('SELECT username, password_hash FROM users WHERE username = ? LIMIT 1');
$stmt->bind_param("s", $username);

// 4. Execute query and get result
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// 5. If user exists, get the stored password_hash
if ($row !== null) {
$hashedPassword = $row['password_hash'];
}
else {
$hashedPassword = null;
}

// 6. Use password_verify() to check if submitted password matches the hash
$verifiedPassword = password_verify($password, $row['password_hash']);

// 7. If it matches:
if ($verifiedPassword) {

// - Set $_SESSION['username'] = $username;
$_SESSION['username'] = $username;

// - Redirect to dashboard.php
header("Location: dashboard.php");
exit;
}

// 8. Else, set $error = "Invalid username or password.";
else {
$error = "Invalid username or password.";
}
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>
<h2>Login</h2>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST" action="">
Username: <input type="text" name="username" required><br><br>
Password: <input type="password" name="password" required><br><br>
<input type="submit" value="Login">
</form>
</body>
</html>