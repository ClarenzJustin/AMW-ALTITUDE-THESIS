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
        const selectedTime = document.getElementById('timeSelect').value;
        const locationInput = document.getElementById('location');
        const location = locationInput ? locationInput.value : null;
        const serviceID = document.getElementById('serviceID').value;

        if (!selectedCar || !selectedDate || !selectedTime || (locationInput && !location)) {
            alert('Please fill out all the required fields.');
            return;
        }

        const [hours, minutes] = selectedTime.split(':').map(Number);
        if (hours < 8 || (hours >= 17 && minutes > 0)) {
            alert('Please select a time between 08:00 AM and 05:00 PM.');
            return;
        }

        const now = new Date();
        const currentDate = now.toISOString().split('T')[0];
        const currentTime = now.toTimeString().split(' ')[0].slice(0, 5);

        if (selectedDate < currentDate || 
            (selectedDate === currentDate && selectedTime < currentTime)) {
            alert('Cannot select a past date or time.');
            return;
        }

        const appointmentType = locationInput ? 'homeServ.php' : 'shopServ.php';
        
        const appointmentData = {
            car: selectedCar,
            date: selectedDate,
            time: selectedTime,
            serviceID: serviceID,
        };

        if (location) {
            appointmentData.location = location;
        }

        fetch(appointmentType, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(appointmentData)
        })
        .then(response => {
            console.log("Raw response:", response); 
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                console.log('Success:', data.message);  // Debugging
                alert('Appointment successfully submitted!');
                closePopup();
                window.location.href = 'http://localhost/AMW-ALTITUDE-BETA/views/homepage.php';
            } else {
                console.log('Error in response:', data.message);  // Debugging
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Caught an error:', error);
            if (error.message !== 'Appointment successfully submitted!') {
                alert('Failed to submit appointment.');
            }
        })
        .finally(() => {
            console.log('Request completed');  // Debugging to see if this line is reached
        });
    }

    // Export the function to be used globally (for onclick in HTML)
    window.submitAppointment = submitAppointment;
    window.closePopup = closePopup; // Ensure closePopup is accessible
});
