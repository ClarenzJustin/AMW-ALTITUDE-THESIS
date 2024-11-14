// Function to capitalize the first letter of each word
function capitalizeFirstLetter(input) {
    const words = input.split(' ');
    for (let i = 0; i < words.length; i++) {
        words[i] = words[i].charAt(0).toUpperCase() + words[i].slice(1).toLowerCase();
    }
    return words.join(' ');
}

// Capitalize first letter of m_fname, m_lname, m_addr, and m_specialty fields
document.addEventListener('DOMContentLoaded', () => {
    const m_fname = document.querySelector('input[name="m_fname"]');
    const m_lname = document.querySelector('input[name="m_lname"]');
    const m_addr = document.querySelector('input[name="m_address"]');
    const m_specialty = document.querySelector('input[name="m_specialty"]');

    // Add event listeners to capitalize on input change
    m_fname.addEventListener('input', () => {
        m_fname.value = capitalizeFirstLetter(m_fname.value);
    });

    m_lname.addEventListener('input', () => {
        m_lname.value = capitalizeFirstLetter(m_lname.value);
    });

    m_addr.addEventListener('input', () => {
        m_addr.value = capitalizeFirstLetter(m_addr.value);
    });

    m_specialty.addEventListener('input', () => {
        m_specialty.value = capitalizeFirstLetter(m_specialty.value);
    });

    // Function to toggle password visibility
    const showPasswordCheckbox = document.getElementById('showPassword');
    const passwordField = document.getElementById('m_pwd');

    const adminShowPasswordCheckbox = document.getElementById('ashowPassword');
    const adminPasswordField = document.getElementById('a_pwd');

    showPasswordCheckbox.addEventListener('change', () => {
        if (showPasswordCheckbox.checked) {
            passwordField.type = 'text';
        } else {
            passwordField.type = 'password';
        }
    });

    adminShowPasswordCheckbox.addEventListener('change', () => {
        if (adminShowPasswordCheckbox.checked) {
            adminPasswordField.type = 'text';
        } else {
            adminPasswordField.type = 'password';
        }
    });
});
