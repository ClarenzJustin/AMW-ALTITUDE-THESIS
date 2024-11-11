// Ensure JavaScript executes only after the DOM has fully loaded
document.addEventListener("DOMContentLoaded", function() {
    // Function to fetch and populate user data
    fetch("updateProfile.php?getUserData=true")
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                // Populate form fields with existing data
                document.getElementById("fname").value = result.data.F_Name;
                document.getElementById("lname").value = result.data.L_Name;
                document.getElementById("mobile").value = result.data.Phone_Number;
                document.getElementById("username").value = result.data.Username;
                document.getElementById("address").value = result.data.Address;
            } else {
                alert("Failed to load user data");
            }
        })
        .catch(error => {
            console.error("Error:", error);
        });

    // Show password update form and hide "Update Password" button
    const showPasswordFieldsButton = document.getElementById("showPasswordFields");
    const updatePasswordForm = document.getElementById("updatePasswordForm");

    if (showPasswordFieldsButton) {
        showPasswordFieldsButton.addEventListener("click", function() {
            if (updatePasswordForm) {
                updatePasswordForm.style.display = "block";
            }
            showPasswordFieldsButton.style.display = "none";
        });
    }

    // Profile form submission handler
    const updateProfileForm = document.getElementById("updateProfileForm");
    if (updateProfileForm) {
        updateProfileForm.addEventListener("submit", function(event) {
            event.preventDefault();

            // Prepare form data to send
            const formData = new FormData();
            formData.append("fname", document.getElementById("fname").value);
            formData.append("lname", document.getElementById("lname").value);
            formData.append("mobile", document.getElementById("mobile").value);
            formData.append("username", document.getElementById("username").value);
            formData.append("address", document.getElementById("address").value);

            // Send the request to update the profile
            fetch("updateProfile.php", {
                method: "POST",
                body: formData
            })
                .then(response => response.json())
                .then(result => {
                    alert(result.message);
                    if (result.success) {
                        window.location.href = 'profile_form.php'; // Redirect on success
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                });
        });
    }

    // Password update form submission handler
    if (updatePasswordForm) {
        updatePasswordForm.addEventListener("submit", function(event) {
            event.preventDefault();

            // Get the old and new password values
            const oldPassword = document.getElementById("oldPassword").value;
            const newPassword = document.getElementById("newPassword").value;
            const confirmPassword = document.getElementById("confirmPassword").value;

            // Validate password length and matching
            if (newPassword.length < 8 || newPassword.length > 16) {
                alert("Password must be between 8 and 16 characters.");
                return;
            }
            if (newPassword !== confirmPassword) {
                alert("Passwords do not match. Please re-enter the passwords.");
                return;
            }

            // Prepare form data for password update
            const passwordFormData = new FormData();
            passwordFormData.append("oldPassword", oldPassword);
            passwordFormData.append("newPassword", newPassword);
            passwordFormData.append("confirmPassword", confirmPassword);

            // Send the request to update the password
            fetch("updateProfile.php", {
                method: "POST",
                body: passwordFormData
            })
                .then(response => response.json())
                .then(result => {
                    alert(result.message);
                    if (result.success) {
                        window.location.href = '../index.php'; // Redirect to login page on success
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                });
        });
    }
});
