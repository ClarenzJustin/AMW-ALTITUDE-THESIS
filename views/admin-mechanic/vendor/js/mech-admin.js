// function to capitalize input
function capitalizeInput(input) {
    input.value = input.value.replace(/(?:^|\s|[.,-])([a-z])/g, function (match, p1) {
        return match.toUpperCase();
    });
}

document.getElementById('m_fname').addEventListener('keyup', function () {
    capitalizeInput(this);
});

document.getElementById('m_lname').addEventListener('keyup', function () {
    capitalizeInput(this);
});

document.getElementById('m_addr').addEventListener('keyup', function () {
    capitalizeInput(this);
});

document.getElementById('m_specialty').addEventListener('keyup', function () {
    capitalizeInput(this);
});


// Function to toggle password visibility
document.getElementById('showPassword').addEventListener('change', function() {
    var passwordField = document.getElementById('m_pwd');
    if (this.checked) {
        passwordField.type = 'text';
    } else {
        passwordField.type = 'password';
    }
});

// Function to toggle admin password visibility
document.getElementById('ashowPassword').addEventListener('change', function() {
    var passwordField = document.getElementById('a_pwd');
    if (this.checked) {
        passwordField.type = 'text';
    } else {
        passwordField.type = 'password';
    }
});