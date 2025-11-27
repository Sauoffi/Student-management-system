<?php
// edit.php
include 'header2.php';
$servername = "localhost";
$username = "root";
$password = "";
$database = "student1";

$con = mysqli_connect($servername, $username, $password, $database);
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = $_GET['id'] ?? null;
$name = $gender = $dob = $address = $course = $email = $qualification = '';

// Fetch student details if ID is provided
if ($id) {
    $query = "SELECT * FROM students WHERE id = $id";
    $result = mysqli_query($con, $query);
    $student = mysqli_fetch_assoc($result);
    if ($student) {
        $name = $student['name'];
        $gender = $student['gender'];
        $dob = $student['dob'];
        $address = $student['address'];
        $course = $student['course'];
        $email = $student['email'];
        $qualification = $student['qualification'];
    }
}

// Handle form submission for adding or editing
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $course = $_POST['course'];
    $email = $_POST['email'];
    $qualification = $_POST['qualification'];

    if ($id) {
        // Update existing student
        $query = "UPDATE students SET name=?, gender=?, dob=?, address=?, course=?, email=?, qualification=? WHERE id=?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("sssssssi", $name, $gender, $dob, $address, $course, $email, $qualification, $id);
    } else {
        // Insert new student
        $query = "INSERT INTO students (name, gender, dob, address, course, email, qualification) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($query);
        $stmt->bind_param("sssssss", $name, $gender, $dob, $address, $course, $email, $qualification);
    }

    if ($stmt->execute()) {
        echo "Student details saved successfully.";
        // Optionally redirect to the listing page
        header("Location: student_listing.php"); // Change to your listing page
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<div class="container">
    <h1 class="form-title"><?php echo $id ? 'Edit Student' : 'Add Student'; ?></h1>
    <form method="POST" action="">
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
        </div>
        <div class="form-group">
            <label>Gender:</label>
            <select name="gender" class="form-control" required>
                <option value="Male" <?php echo ($gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo ($gender == 'Female') ? 'selected' : ''; ?>>Female</option>
            </select>
        </div>
        <div class="form-group">
            <label>Date of Birth:</label>
            <input type="date" name="dob" class="form-control" value="<?php echo htmlspecialchars($dob); ?>" required>
        </div>
        <div class="form-group">
            <label>Address:</label>
            <textarea name="address" class="form-control" required><?php echo htmlspecialchars($address); ?></textarea>
        </div>
        <div class="form-group">
            <label>Course:</label>
            <input type="text" name="course" class="form-control" value="<?php echo htmlspecialchars($course); ?>" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        <div class="form-group">
            <label>Qualification:</label>
            <input type="text" name="qualification" class="form-control" value="<?php echo htmlspecialchars($qualification); ?>" required>
        </div>
        <button type="submit" class="btn btn-green"><?