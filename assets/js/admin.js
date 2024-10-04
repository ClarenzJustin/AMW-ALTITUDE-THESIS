document.addEventListener('DOMContentLoaded', function () {
    const adminForm = document.getElementById('adminForm');

    if (adminForm) {
        adminForm.addEventListener('submit', function (event) {
            event.preventDefault();

            const username = adminForm.username.value.trim();
            const password = adminForm.password.value.trim();

            if (username === '' || password === '') {
                alert('Please fill in both username and password.');
                return;
            }

            const formData = {
                username: username,
                password: password
            };

            fetch('../core/adminlog.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'adminhp.php';
                } else {
                    alert(data.message);
                }
            })
            .catch((error) => {
                console.error('Error:', error);
                alert('An error occurred while processing your request. Please try again later.');
            });
        });
    }
});
