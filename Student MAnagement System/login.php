<?php
include 'header.php';
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT id, full_name, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && mysqli_num_rows($result) === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error_message = "Invalid username or password.";
        }
    } else {
        $error_message = "Invalid username or password.";
    }

    $stmt->close();
}
?>

<div class="container">
    <div class="ManagementSystem">
        <h1 class="form-title">Login Page</h1>
        <div class="signup-content">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-lg-offset-3 col-md-offset-3 col-sm-offset-3">
                    <form id="sample" method="POST" action="login.php">
                        <div class="form-group">
                            <label>Email Address <span class="color-danger">*</span></label>
                            <input type="text" id="email" name="email" class="form-control" required/>
                        </div>
                        <div class="form-group">
                            <label>Password <span class="color-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" required/>
                        </div>
                        <div class="form-group" style="display: inline-block; width: 100%;">
                            <div class="rememberme_block pull-left">
                                <label for="rememberme">
                                    <input type="checkbox" name="rememberme" id="rememberme" class="" value="yes"> Remember me</label>
                            </div>
                            <div class="forgot_block pull-right"><a href="#">Forgot Password?</a></div>
                        </div>
                        <div class="form-group">
                            <input type="submit" value="Sign In" class="btn btn-green sign_in">
                        </div>
                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                        <?php endif; ?>
                    </form>

                    <a href="Registration.php.php">Create an Account</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer2.php'; ?>