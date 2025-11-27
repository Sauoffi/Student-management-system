<?php include 'header.php'; 


$servername = "localhost";
$username = "root";
$password = "";
$database = "student1";

// Creating a connection
$con = mysqli_connect($servername, $username, $password, $database);
if (!$con) {
    die("We failed to connect: " . mysqli_connect_error());  
}

// Process the registration form
if ($_SERVER['REQUEST_METHOD'] == 'POST') { 
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $passworda = $_POST['password'];
    
    
    $hashed_password = password_hash($passworda, PASSWORD_DEFAULT);

    
    $stmt = $con->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $hashed_password); // Bind parameters

    
    if ($stmt->execute()) {
        
        header("Location: login.php");
        exit(); 
    } else {
        echo "Data was not inserted successfully: " . $stmt->error; // Show error details
    }

    // Close the statement
    $stmt->close();
}
?>

<div class="container">
    <div class="ManagementSystem">
        <h1 class="form-title">Registration Page</h1>
        <div class="signup-content">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-lg-offset-3 col-md-offset-3 col-sm-offset-3">
                    <form id="sample" method="POST" action=""> <!-- Action is empty to submit to the same page -->
                        <div class="form-group">
                            <label>Email Address <span class="color-danger">*</span></label>                                
                            <input type="text" id="email" name="email" class="form-control" required data-rule-email="true"/>                                    
                        </div>
                        <div class="form-group">
                            <label>Password <span class="color-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" required data-rule-passwd="true"/>                                    
                        </div>    
                        <div class="form-group" style="display: inline-block; width: 100%;">
                            <div class="rememberme_block pull-left">
                                <label for="rememberme">
                                    <input type="checkbox" name="rememberme" id="rememberme" class="" value="yes"> Remember me</label>
                            </div>
                            <div class="forgot_block pull-right"><a href="#">Forgot Password?</a></div>
                        </div>
                        <div class="form-group">
                            <input type="submit" value="Sign Up" class="btn btn-green sign_in"> <!-- Changed to "Sign Up" -->
                        </div>                                
                    </form>
                </div>                        
            </div>
        </div>
    </div>
</div>    

<?php include 'footer2.php'; ?>