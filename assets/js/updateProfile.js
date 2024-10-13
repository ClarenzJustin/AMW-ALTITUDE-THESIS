document.getElementById("updateProfileForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent form from submitting the default way

    const formData = new FormData();
    formData.append("fname", document.getElementById("fname").value);
    formData.append("lname", document.getElementById("lname").value);
    formData.append("mobile", document.getElementById("mobile").value);
    formData.append("profile_picture", document.getElementById("file-path").files[0]);

    fetch("updateProfile.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json()) // Expecting a JSON response
    .then(result => {
        alert(result.message); // Display the success or error message
    })
    .catch(error => {
        console.error("Error:", error);
    });
});
