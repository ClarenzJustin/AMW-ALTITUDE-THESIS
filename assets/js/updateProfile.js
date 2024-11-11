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

    // Add submit event listener for form submission with password validation
    const updateProfileForm = document.getElementById("updateProfileForm");
    if (updateProfileForm) {
        updateProfileForm.addEventListener("submit", function(event) {
            event.preventDefault(); // Prevent form from submitting the default way

            // Get the values of the password and confirm password fields
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirmPassword").value;

            // Validate password length (between 8 and 16 characters)
            if (password.length < 8 || password.length > 16) {
                alert("Password must be between 8 and 16 characters.");
                return;
            }

            // Check if passwords match
            if (password !== confirmPassword) {
                alert("Passwords do not match. Please re-enter the passwords.");
                return;
            }

            // Prepare form data to send
            const formData = new FormData();
            formData.append("fname", document.getElementById("fname").value);
            formData.append("lname", document.getElementById("lname").value);
            formData.append("mobile", document.getElementById("mobile").value);
            formData.append("username", document.getElementById("username").value);
            formData.append("password", password);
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
});
