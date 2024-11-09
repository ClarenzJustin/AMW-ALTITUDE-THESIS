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
        const serviceID = document.getElementById('serviceID').value;

        if (!selectedCar || !selectedDate || !selectedTime) {
            alert('Please fill out all the required fields.');
            return;
        }

        // Get the current date and time
        const now = new Date();
        const currentDate = now.toISOString().split('T')[0]; // Format as YYYY-MM-DD
        const currentTime = now.getHours() + ":" + (now.getMinutes() < 10 ? "0" : "") + now.getMinutes(); // Exact current time in HH:MM format

        // Check if selected date is today
        if (selectedDate === currentDate) {
            // Check if the selected time is in the past
            if (selectedTime <= currentTime) {
                alert('Cannot select a past time.');
                return;
            }
        }

        const appointmentData = {
            car: selectedCar,
            date: selectedDate,
            time: selectedTime,
            serviceID: serviceID,
        };

        fetch('shopServ.php', {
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
            if (data.success) {
                alert('Appointment successfully submitted!');
                closePopup();
                window.location.href = 'http://localhost:8012/AMW-ALTITUDE-BETA/views/homepage.php';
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

    window.submitAppointment = submitAppointment;
    window.closePopup = closePopup;
});
