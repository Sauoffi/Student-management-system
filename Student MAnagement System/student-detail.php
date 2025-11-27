<?php
session_start();
include 'db_connection.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if the 'id' parameter is set in the URL and is a valid number
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid user ID.";
    exit();
}

// Get the user ID from the URL
$id = intval($_GET['id']);

// Fetch user details from the database using a prepared statement
$query = "SELECT * FROM student_details WHERE sd_student_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}

// Fetch the profile picture of the logged-in user
$loggedInUserId = $_SESSION['user_id'];
$loggedInUserQuery = "SELECT profile_picture FROM student_details WHERE sd_student_id = ?";
$loggedInUserStmt = $conn->prepare($loggedInUserQuery);
$loggedInUserStmt->bind_param("i", $loggedInUserId);
$loggedInUserStmt->execute();
$loggedInUserResult = $loggedInUserStmt->get_result();

if ($loggedInUserResult && $loggedInUserResult->num_rows > 0) {
    $loggedInUser = $loggedInUserResult->fetch_assoc();
} else {
    $loggedInUser = ['profile_picture' => '']; // Default value if no profile picture is found
}

// Close prepared statements
$stmt->close();
$loggedInUserStmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>
    <link rel="stylesheet" href="styles.css"> <!-- Include your CSS file -->
    <script>
        function printPage() {
            window.print();
        }
    </script>
</head>
<body>
    <header>
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>
        <?php if (!empty($loggedInUser['profile_picture'])): ?>
            <img src="<?php echo htmlspecialchars($loggedInUser['profile_picture']); ?>" alt="Profile Picture" style="width: 50px; height: 50px;">
        <?php endif; ?>
    </header>

    <main>
        <h2>User Details</h2>
        <div class="user-details">
            <?php if (!empty($user['profile_picture'])): ?>
                <img src="<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="User Profile Picture" style="width: 100px; height: 100px;">
            <?php endif; ?>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
            <!-- Add more fields as necessary -->
        </div>
        <button onclick="printPage()">Print</button>
    </main>
</body>
</html>
