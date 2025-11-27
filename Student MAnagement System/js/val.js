const form = document.getElementById("sample");
form.addEventListener("submit", function (e) {
    e.preventDefault();
    console.log('Hello');
    clearErrors();

    const firstName = document.getElementById("first_name").value;
    const lastName = document.getElementById("last_name").value;
    const dob = document.getElementById('date1').value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const confirmpassword = document.getElementsByName("confirm_password")[0].value;
    const contactNo = document.getElementById("contact_no").value;
    const address = document.getElementById('address_line1').value;
    const city = document.getElementById('city').value;
    const pincode = document.getElementById("pincode").value;
    const state = document.getElementById("state").value;
    const country = document.querySelector('select[name="country"]').value;

    let isValid = true;

    if (!firstName) {
        showError('firstName-error', "Please enter your first name");
        isValid = false;
    }

    if (!lastName) {
        showError('lastName-error', "Please enter your last name");
        isValid = false;
    }

    if (!validateDate(dob)) {
        showError('date-error', "Please enter a valid date of birth");
        isValid = false;
    }

    if (!validateEmail(email)) {
        showError('email-error', "Please enter a valid email address");
        isValid = false;
    }

    if (!password) {
        showError('password-error', "Please enter your password");
        isValid = false;
    } 
    else if (password !== confirmpassword) {
        showError('password-error', "Passwords do not match");
        isValid = false;
    }

    if (!contactNo) {
        showError('contact-error', "Please enter your mobile number");
        isValid = false;
    }

    if (!city) {
        showError('city-error', "Please enter your city");
        isValid = false;
    }

    if (!address) {
        showError('address-error', "Please enter your address");
        isValid = false;
    }

    if (!pincode) {
        showError('pincode-error', "Please enter your zip code");
        isValid = false;
    }

    if (!state) {
        showError('state-error', "Please enter your state");
        isValid = false;
    }

    if (country.trim() === "") {
        showError('country-error', "Please select your country");
        isValid = false;
    }

    // Validate Hobbies
    const hobbiesChecked = document.querySelectorAll('input[name="hobbies"]:checked');
    if (hobbiesChecked.length === 0) {
        showError('hobby-error', "Please select at least one hobby");
        isValid = false;
    }

    // Validate Courses
    const coursesChecked = document.querySelector('input[name="course"]:checked');
    if (!coursesChecked) {
        showError('course-error', "Please select a course applied for");
        isValid = false;
    }

    if (isValid) {
        this.submit();
    } else {
        persistFormValues();
    }
});

function validateDate(dateString) {
    const regex = /^(0[1-9]|[12][0-9]|3[01])-(0[1-9]|1[0-2])-(\d{4})$/;
    if (!regex.test(dateString)) return false;

    const parts = dateString.split('-');
    const day = parseInt(parts[0], 10);
    const month = parseInt(parts[1], 10);
    const year = parseInt(parts[2], 10);

    const isLeapYear = (year % 4 === 0 && year % 100 !== 0) || (year % 400 === 0);
    const daysInMonth = [31, isLeapYear ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

    return day <= daysInMonth[month - 1];
}

function validateEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

function showError(elementId, message) {
    const errorElement = document.getElementById(elementId);
    errorElement.innerText = message;
    errorElement.style.color = 'red';
}

function clearErrors() {
    const errorElements = document.querySelectorAll('.alert');
    errorElements.forEach(element => {
        element.innerText = '';
    });
}

function persistFormValues() {
    const inputs = document.querySelectorAll('#sample input, #sample textarea, #sample select');
    inputs.forEach(input => {
        if (input.type !== 'file') {
            input.value = input.value; 
        }
    });
}