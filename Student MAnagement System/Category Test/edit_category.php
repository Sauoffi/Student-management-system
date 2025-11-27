<?php
// Include database connection
include 'db_connection2.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $category_id = $_POST['category_id'];
    $category_name = $_POST['category_name'];
    $status = $_POST['status'];
    $parent_category = $_POST['parent_category'];

    // Validate input
    if (empty($category_id) || empty($category_name) || empty($status) || empty($parent_category)) {
        die("Please fill in all required fields.");
    }

    // Prepare SQL statement
    $stmt = $conn->prepare("UPDATE categories SET name = ?, status = ?, parent_category = ? WHERE id = ?");
    $stmt->bind_param("sssi", $category_name, $status, $parent_category, $category_id);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Category updated successfully.";
        // Redirect or display success message
        header("Location: category_listing.php"); // Redirect to the category listing page
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>