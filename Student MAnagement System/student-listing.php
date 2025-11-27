<?php
session_start();
include 'db_connection.php'; // Database connection


$limit = 10; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; 
$offset = ($page - 1) * $limit; 


$search = '';
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}


$totalQuery = "SELECT COUNT(*) as total FROM student_details WHERE sd_first_name LIKE ? OR sd_father_name LIKE ? OR sd_email LIKE ?";
$searchTerm = "%$search%";
$stmtTotal = $conn->prepare($totalQuery);
$stmtTotal->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$stmtTotal->execute();
$totalResult = $stmtTotal->get_result();
$totalRow = $totalResult->fetch_assoc();
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit); 


$query = "SELECT * FROM student_details WHERE sd_first_name LIKE ? OR sd_father_name LIKE ? OR sd_email LIKE ? LIMIT ?, ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssiii", $searchTerm, $searchTerm, $searchTerm, $offset, $limit);
$stmt->execute();
$students = $stmt->get_result();
?>

<?php include 'header2.php'; ?>
<div class="container">
    <div class="ManagementSystem">
        <h1 class="form-title">Student Detail</h1>
        <div class="option-buttons">
            <div class="row">
                <div class="col-lg-8 col-md-8 col-sm-8">
                    <label href="#" class="btn btn-orange">
                        <i class="fa fa-plus-circle"></i> Add Student
                        <input type="file" name="add-file" id="add-file" class="inputfile" />
                    </label>
                    <label href="#" class="btn btn-green">
                        <i class="fa fa-plus-circle"></i> Import CSV
                        <input type="file" name="import-file" id="import-file" class="inputfile" />
                    </label>
                    <form method="POST" enctype="multipart/form-data">
                        <label href="#" class="btn btn-orange">
                            <i class="fa fa-download"></i> Export CSV
                            <input type="submit" name="export-file" id="export-file" class="inputfile" />
                        </label>
                    </form>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4">
                    <div class="input-group">
                        <form method="GET" action="">
                            <input type="text" class="form-control" name="search" placeholder="Search for..." value="<?php echo htmlspecialchars($search); ?>">
                            <span class="input-group-btn">
                                <button class="btn btn-search btn-green" type="submit">
                                    <i class="fa fa-search fa-fw"></i> Search
                                </button>
                            </span>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="user-detail">
                <thead>
                    <tr>
                        <th><input type="checkbox" name="all-selected" value=""/></th>
                        <th>Student Id</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Email id</th>
                        <th>Qualification</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($student = mysqli_fetch_assoc($students)): ?>
                        <tr>
                            <td><input type="checkbox" name="selected1" value=""/></td>
                            <td><?php echo $student['sd_student_id']; ?></td>
                            <td>
                                <div class="image">
                                    <img src="images/user.png" class="img-responsive"/>
                                </div>
                                <h4 class="user-name"><?php echo $student['sd_first_name']; ?></h4>
                                <h5 class="user-gender"><?php echo $student['sd_gender']; ?></h5>
                                <h5 class="user-dob"><?php echo $student['sd_dob']; ?></h5>
                                <div class="user-address">
                                    <p><?php echo $student['sd_address']; ?></p>
                                </div>
                            </td>
                            <td><?php echo $student['sd_applied_course']; ?></td>
                            <td><?php echo $student['sd_email']; ?></td>
                            <td><?php echo $student['sd_applied_course']; ?></td>
                            <td>
                                <a href="student_detail.php?id=<?php echo $student['sd_student_id']; ?>" class="btn btn-green">
                                    <i class="fa fa-download"></i> Document
                                </a>
                                <div class="user-actions">
                                    <a href="student_detail.php?id=<?php echo $student['sd_student_id']; ?>" class="btn btn-orange" title="View">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                    <a href="student_detail.php?id=<?php echo $student['sd_student_id']; ?>&action=delete" class="btn btn-orange" title="Delete" onclick="return confirm('Are you sure you want to delete this student?')">
                                        <i class="fa fa-trash"></i> Delete
                                    </a>
                                    <a href="student_add.php?id=<?php echo $student['sd_student_id']; ?>&action=edit" class="btn btn-orange" title="Edit">
                                        <i class="fa fa-pencil"></i> Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="pager-navigation">
            <ul class="pagination">
                <li><a href="?page=1&search=<?php echo urlencode($search); ?>">&laquo;</a></li>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="<?php echo ($i === $page) ? 'active' : ''; ?>">
                        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
                <li><a href="?page=<?php echo $totalPages; ?>&search=<?php echo urlencode($search); ?>">&raquo;</a></li>
            </ul>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>