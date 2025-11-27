<?php
// bulk_action.php
$servername = "localhost";
$username = "root";
$password = "";
$database = "student1";

// Create a connection
$con = mysqli_connect($servername, $username, $password, $database);
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if any student IDs were selected
    if (isset($_POST['selected_ids']) && !empty($_POST['selected_ids'])) {
        // Get the selected IDs
        $selected_ids = $_POST['selected_ids'];

        // Prepare the SQL statement for deletion
        $ids = implode(',', array_map('intval', $selected_ids)); // Sanitize IDs
        $query = "DELETE FROM students WHERE id IN ($ids)";

        // Execute the query
        if (mysqli_query($con, $query)) {
            // Redirect back with a success message
            header("Location: student_listing.php?message=Students deleted successfully.");
            exit();
        } else {
            // Redirect back with an error message
            header("Location: student_listing.php?error=Error deleting students: " . mysqli_error($con));
            exit();
        }
    } else {
        // Redirect back with a message if no students were selected
        header("Location: student_listing.php?error=No students selected for deletion.");
        exit();
    }
}

// Close the connection
mysqli_close($con);
?>