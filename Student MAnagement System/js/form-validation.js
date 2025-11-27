document.getElementById('sample').addEventListener('submit', function(event) {
    event.preventDefault(); 
    clearErrors();

    let isValid = true;

    const firstName = document.getElementById('first_name').value;
    if (!firstName) {
        showError('firstName-error', "Please enter your first name");
        isValid = false;
    }
    const lastName = document.getElementById('last_name').value;
    if (!lastName) {
        showError('lastName-error', "Please enter your last name");
        isValid = false;
    }


    const email = document.getElementById('email').value;
    if (!validateEmail(email)) {
        showError('email-error', "Please enter a valid email address");
        isValid = false;
    }

    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementsByName('confirm_password')[0].value;
    if (!password) {
        showError('password-error', "Please enter your password");
        isValid = false;
    } else if (password !== confirmPassword) {
        showError('password-error', "Passwords do not match");
        isValid = false;
    }
    const contactNo = document.getElementById('contact_no').value;
    if (!contactNo) {
        showError('contact-error', "Please enter your mobile number");
        isValid = false;
    }

    const city = document.getElementById('city').value;
    if (!city) {
        showError('city-error', "Please enter your city");
        isValid = false;
    }
    const address = document.getElementById('address_line1').value;
    if (!address) {
        showError('address-error', "Please enter your address");
        isValid = false;
    }

    const pincode = document.getElementById('pincode').value;
    if (!pincode) {
        showError('pincode-error', "Please enter your zip code");
        isValid = false;
    }

    const state = document.getElementById('state').value;
    if (!state) {
        showError('state-error', "Please enter your state");
        isValid = false;
    }

    const country = document.querySelector('select[name="country"]').value;
    if (country.trim() === "") {
        showError('country-error', "Please select your country");
        isValid = false;
    }

    if (isValid) {
        this.submit();
        showError('success', "Form Data Sucessfully Submitted");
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
s
function persistFormValues() {
    const inputs = document.querySelectorAll('#sample input, #sample textarea, #sample select');
    inputs.forEach(input => {
        if (input.type !== 'file') {
            input.value = input.value; 
        }
    });
}