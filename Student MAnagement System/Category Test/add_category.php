<?php
// Include database connection
include 'db_connection2.php'; // Make sure to include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $category_name = $_POST['first_name']; // Category Name
    $category_details = $_POST['address_line1']; // Category Details
    $status = $_POST['status']; // Status (Active/Inactive)
    $parent_category = $_POST['country']; // Parent Category

    // Validate input
    if (empty($category_name) || empty($status) || empty($parent_category)) {
        die("Please fill in all required fields.");
    }

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO categories (name, details, status, parent_category) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $category_name, $category_details, $status, $parent_category);

    // Execute the statement
    if ($stmt->execute()) {
        echo "New category added successfully.";
        // Redirect to the category listing page
        header("Location: category_listing.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <div class="ManagementSystem">
            <h1 class="form-title">Add Category</h1>
            <form id="sample" method="post" action="add_category.php">
                <div class="row">
                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label>Category Name <span class="color-danger">*</span></label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" required />
                                </div>
                            </div>						
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label>Category Details <span class="color-danger">*</span></label>
                                    <textarea class="form-control" id="address_line1" name="address_line1" required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label>Status <span class="color-danger">*</span></label>
                                    <div class="status_controls">
                                        <label class="radio-inline" for="gender-0">
                                            <input name="status" id="gender-0" value="Active" type="radio" required>
                                            Active
                                        </label>
                                        <label class="radio-inline" for="gender-1">
                                            <input name="status" id="gender-1" value="Inactive" type="radio" required>
                                            Inactive
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label>Parent Category <span class="color-danger">*</span></label>
                                    <select name="country" class="form-control" required>
                                        <option value="" selected>(please select a parent category)</option>
                                        <option value="Software">Software</option>
                                        <option value="Hardware">Hardware</option>
                                        <option value="Shoes">Shoes</option>
                                        <option value="Formal Shoes">Formal Shoes</option>
                                        <option value="T-Shirts">T-Shirts</option>
                                    </select>
                                </div>
                            </div>						
                        </div>	
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="action-button">
                                    <input type="submit" class="btn btn-green submit-form" value="Submit"/>
                                </div>
                            </div>
                        </div>
                    </div>				
                </div>
            </form>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>