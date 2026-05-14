/* ====== External JavaScript File - TP3: Form Validation ====== */

/* ====== 1. Validation_login() - Login Form Validation ====== */
function Validation_login() {
    var email = document.getElementById('login_email').value.trim();
    var password = document.getElementById('login_password').value.trim();

    clearMessages('table3');

    var errors = [];

    // Check if E-mail is empty
    if (email === '') {
        errors.push('The Email field cannot be empty.');
    }

    // Check if password is empty
    if (password === '') {
        errors.push('The Password field cannot be empty.');
    }

    if (errors.length > 0) {
        showMessage('table3', errors.join('\n'), 'error');
        return false;
    }

    showMessage('table3', 'Login successful! (Simulation)', 'confirm');
    return false;
}

/* ====== 2. Validation_infos() - Registration Form Validation ====== */
function Validation_infos() {
    var firstname = document.getElementById('firstname').value.trim();
    var lastname = document.getElementById('lastname').value.trim();
    var phone = document.getElementById('phone').value.trim();
    var email = document.getElementById('email').value.trim();
    var age = document.getElementById('age').value.trim();
    var wilaya = document.getElementById('wilaya').value;
    var address = document.getElementById('address').value.trim();
    var password = document.getElementById('password').value;
    var confirm_password = document.getElementById('confirm_password').value;
    var gender = document.querySelector('input[name="gender"]:checked');

    clearMessages('table1');

    var errors = [];
    var confirmations = [];

    // Check if First Name, Last Name, Email, Address are empty
    if (firstname === '') {
        errors.push('First Name cannot be empty.');
    }
    if (lastname === '') {
        errors.push('Last Name cannot be empty.');
    }
    if (email === '') {
        errors.push('Email cannot be empty.');
    }
    if (address === '') {
        errors.push('Address cannot be empty.');
    }

    // Verify age is between 17 and 100
    var ageNum = parseInt(age);
    if (age === '' || isNaN(ageNum) || ageNum < 17 || ageNum > 100) {
        errors.push('Age must be between 17 and 100 years.');
    }

    // Check phone number: 9 or 10 digits
    var phoneDigits = phone.replace(/\D/g, '');
    if (phoneDigits.length !== 9 && phoneDigits.length !== 10) {
        errors.push('Phone number must contain exactly 9 or 10 digits.');
    }

    // Verify password fields
    if (password === '') {
        errors.push('Password cannot be empty.');
    } else if (password.length < 8) {
        errors.push('Password must contain at least 8 characters.');
    }

    if (confirm_password === '') {
        errors.push('Confirm Password cannot be empty.');
    } else if (password !== confirm_password) {
        errors.push('Password and Confirm Password do not match.');
    }

    // Display error messages if any
    if (errors.length > 0) {
        showMessage('table1', errors.join('\n'), 'error');
        return false;
    }

    // Confirm Wilaya selection
    if (wilaya !== '') {
        confirmations.push('Wilaya selected: ' + wilaya);
    }

    // Confirm Gender selection
    if (gender !== null) {
        confirmations.push('Gender selected: ' + gender.value);
    } else {
        errors.push('Please select a Gender.');
        showMessage('table1', errors.join('\n'), 'error');
        return false;
    }

    if (confirmations.length > 0) {
        showMessage('table1', 'Registration valid!\n' + confirmations.join('\n'), 'confirm');
    }

    return false;
}

/* ====== 3. Validation_order() - Order Form Validation ====== */
function Validation_order() {
    // Use querySelector scoped to the active form - works on any order page
    var form = document.querySelector('form[id^="orderForm_"]');
    var colors = form.querySelectorAll('input[name="color"]:checked');
    var quantity = form.querySelector('select[name="quantity"]').value;

    clearMessages('table2');

    var confirmations = [];
    var errors = [];

    // Check Color selection
    if (colors.length === 0) {
        errors.push('Please select at least one color.');
    } else {
        var selectedColors = [];
        colors.forEach(function(color) {
            selectedColors.push(color.value);
        });
        confirmations.push('Colors selected: ' + selectedColors.join(', '));
    }

    // Check Quantity selection
    if (quantity === '') {
        errors.push('Please select a quantity.');
    } else {
        confirmations.push('Quantity selected: ' + quantity);
    }

    if (errors.length > 0) {
        showMessage('table2', errors.join('\n'), 'error');
        return false;
    }

    showMessage('table2', 'Order confirmed!\n' + confirmations.join('\n'), 'confirm');
    return false;
}

/* ====== Helper Functions ====== */

function showMessage(tableId, message, type) {
    var table = document.getElementById(tableId);
    var existingMsg = document.getElementById(tableId + '_msg');
    if (existingMsg) {
        existingMsg.remove();
    }

    var msgRow = document.createElement('tr');
    msgRow.id = tableId + '_msg';
    var msgCell = document.createElement('td');
    msgCell.colSpan = tableId === 'table2' ? 3 : 2;
    msgCell.className = type === 'error' ? 'error' : 'confirm';
    msgCell.innerHTML = message.replace(/\n/g, '<br>');
    msgCell.style.padding = '12px';
    msgCell.style.textAlign = 'center';
    msgCell.style.whiteSpace = 'pre-line';
    msgCell.style.fontWeight = 'bold';

    if (type === 'error') {
        msgCell.style.backgroundColor = '#ffe6e6';
        msgCell.style.border = '2px solid #cc0000';
    } else {
        msgCell.style.backgroundColor = '#e6ffe6';
        msgCell.style.border = '2px solid #006600';
    }

    msgRow.appendChild(msgCell);
    table.appendChild(msgRow);
}

function clearMessages(tableId) {
    var existingMsg = document.getElementById(tableId + '_msg');
    if (existingMsg) {
        existingMsg.remove();
    }
}
