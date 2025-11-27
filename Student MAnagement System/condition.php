<?php include 'db_connection.php';?>
<?php

$first_name = $last_name = $date = $email = $password = $confirm_password = $contact_no = $address_line1 = $city = $pincode = $state = $country = "";
$errors = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $date = trim($_POST['date']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $contact_no = trim($_POST['contact_no']);
    $address_line1 = trim($_POST['address_line1']);
    $city = trim($_POST['city']);
    $pincode = trim($_POST['pincode']);
    $state = trim($_POST['state']);
    $country = trim($_POST['country']);
    
    
    if (empty($first_name)) {
        $errors['first_name'] = "First Name is required.";
    } elseif (!ctype_alpha(str_replace(' ', '', $first_name))) {
        $errors['first_name'] = "First Name must contain only letters.";
    }

    if (empty($last_name)) {
        $errors['last_name'] = "Last Name is required.";
    } elseif (!ctype_alpha(str_replace(' ', '', $last_name))) {
        $errors['last_name'] = "Last Name must contain only letters.";
    }

    if (empty($date)) {
        $errors['date'] = "Date of Birth is required.";
    } 

    if (empty($email)) {
		$errors['email'] = "Email is required.";
	} elseif (!isValidEmail($email)) {
		$errors['email'] = "Invalid email format.";
	}
	

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters.";
    }

    if ($password != $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    if (empty($contact_no)) {
        $errors['contact_no'] = "Mobile Number is required.";
    } elseif (!ctype_digit($contact_no) || strlen($contact_no) != 10) {
        $errors['contact_no'] = "Mobile Number must be a 10-digit number.";
    }

    if (empty($address_line1)) {
        $errors['address_line1'] = "Address is required.";
    }

    if (empty($city)) {
        $errors['city'] = "City is required.";
    }

    if (empty($pincode)) {
        $errors['pincode'] = "Zip Code is required.";
    } elseif (!ctype_digit($pincode) || strlen($pincode) < 6) {
        $errors['pincode'] = "Zip Code must be at least 6 digits.";
    }

    if (empty($state)) {
        $errors['state'] = "State is required.";
    }

    if (empty($country)) {
        $errors['country'] = "Country is required.";
    }

    if (count($errors) == 0) {
        
    }
    $checkEmail = "SELECT * FROM student_details WHERE sd_email = '$email'";
    $result = mysqli_query($conn, $checkEmail);

    if (mysqli_num_rows($result) > 0) {
        die("Error: Email is already registered.");
    }
    $query="INSERT INTO student_details (sd_first_name,sd_last_name,sd_dob,sd_email,sd_password,sd_phone,sd_address,sd_state,sd_zip_code,sd_city) VALUES
    ('$first_name','$last_name','$date','$email','$password','$contact_no','$address_line1','$state','$pincode','$city')";
    if (mysqli_query($conn, $query)) {
        echo "Data saved successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

function isValidEmail($email) {
    $pattern = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
    return preg_match($pattern, $email) == 1;
}
?>