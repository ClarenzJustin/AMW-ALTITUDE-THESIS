document.addEventListener('DOMContentLoaded', function () {
    console.log("DOM is ready, and service.js is running!");

    function openPopup(serviceID) {
        const serviceIDInput = document.getElementById('serviceID');
        const popup = document.getElementById('servicePopup');
        const dimmedBackground = document.querySelector('.service-dimmed-background');
    
        if (serviceIDInput) {
            serviceIDInput.value = serviceID;
        } else {
            console.error('Service ID input element not found!');
            return;
        }
    
        popup.classList.remove('hidden');
        if (dimmedBackground) dimmedBackground.classList.remove('hidden');
    }

    function closePopup() {
        const popup = document.getElementById('servicePopup');
        const dimmedBackground = document.querySelector('.service-dimmed-background');
    
        popup.classList.add('hidden');
        if (dimmedBackground) dimmedBackground.classList.add('hidden');
    }

    // Attach event listener to close the popup when clicking outside of it
    document.addEventListener('click', function(event) {
        const popup = document.getElementById('servicePopup');
        const dimmedBackground = document.querySelector('.service-dimmed-background');
        
        if (dimmedBackground && event.target === dimmedBackground) {
            closePopup();
        }
    });

    function submitAppointment() {
        const selectedCar = document.getElementById('carSelect').value;
        const selectedDate = document.getElementById('dateSelect').value;
        const selectedTime = document.getElementById('timeSelect').value;
        const locationInput = document.getElementById('location'); // Only available for home service
        const location = locationInput ? locationInput.value : null;
        const serviceID = document.getElementById('serviceID').value;

        // Check if all required fields are filled
        if (!selectedCar || !selectedDate || !selectedTime || (locationInput && !location)) {
            alert('Please fill out all the required fields.');
            return;
        }

        // Validate time range (08:00 AM to 05:00 PM)
        const [hours, minutes] = selectedTime.split(':').map(Number);
        if (hours < 8 || (hours >= 17 && minutes > 0)) {
            alert('Please select a time between 08:00 AM and 05:00 PM.');
            return;
        }

        // Get the current date and time
        const now = new Date();
        const currentDate = now.toISOString().split('T')[0];
        const currentTime = now.toTimeString().split(' ')[0].slice(0, 5);

        // Check if the selected date and time are valid
        if (selectedDate < currentDate || 
            (selectedDate === currentDate && selectedTime < currentTime)) {
            alert('Cannot select a past date or time.');
            return;
        }

        // Determine the type of appointment (home or shop)
        const appointmentType = locationInput ? 'homeServ.php' : 'shopServ.php';
        
        // Prepare the data to be sent
        const appointmentData = {
            car: selectedCar,
            date: selectedDate,
            time: selectedTime,
            serviceID: serviceID
        };

        if (location) {
            appointmentData.location = location;
        }

        // Send the request
        fetch(appointmentType, {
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
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to submit appointment.');
        });
    }

    // Export the functions to be used globally (for onclick in HTML)
    window.openPopup = openPopup;
    window.submitAppointment = submitAppointment;
    window.closePopup = closePopup;
});
