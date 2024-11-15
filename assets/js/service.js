document.addEventListener('DOMContentLoaded', function () {
    console.log("DOM is ready, and service.js is running!");

    function closePopup() {
        const popup = document.getElementById('servicePopup');
        if (popup) {
            popup.style.display = 'none';
            console.log("Popup closed");
        } else {
            console.warn("Popup element not found.");
        }
    }

    function submitAppointment() {
        const selectedCar = document.getElementById('carSelect').value;
        const selectedDate = document.getElementById('dateSelect').value;
        const serviceID = document.getElementById('serviceID').value;
        const locationInput = document.getElementById('location'); // Only available for Home Service
        const location = locationInput ? locationInput.value : 'Shop'; // Default to 'Shop' if locationInput doesn't exist

        // Check for missing fields
        if (!selectedCar || !selectedDate || !location) {
            alert('Please fill out all the required fields.');
            return;
        }

        // Determine if this is a Home or Shop Service
        const isHomeService = locationInput !== null;
        const url = isHomeService ? 'homeServ.php' : 'shopServ.php';

        // Get the current date
        const now = new Date();
        const currentDate = now.toISOString().split('T')[0]; // Get only the date part

        // Check if the selected date is in the past
        if (selectedDate < currentDate) {
            alert('Cannot select a past date.');
            return;
        }

        // Prepare data for submission
        const appointmentData = {
            car: selectedCar,
            date: selectedDate,
            serviceID: serviceID,
            location: location, // Send the location for Home Service
            type: isHomeService ? 'Home Service' : 'ShopService' // Set the correct service type
        };

        // Submit the data to the server
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(appointmentData)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log("Response data:", data); // Log response data for debugging

            if (data.success) {
                alert('Appointment Request submitted, Kindly wait for Approval');
                closePopup();
                window.location.href = '../views/homepage.php';
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Caught an error:', error);
            alert('Failed to submit appointment.');
        })
        .finally(() => {
            console.log('Request completed');
        });
    }

    // Attach the submitAppointment function to the window object so it can be accessed from HTML
    window.submitAppointment = submitAppointment;
    window.closePopup = closePopup;
});
