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
        
        // If the clicked element is the dimmed background or outside the popup
        if (dimmedBackground && event.target === dimmedBackground) {
            closePopup();
        }
    });

    
    function submitAppointment() {
        const selectedCar = document.getElementById('carSelect').value;
        const selectedDate = document.getElementById('dateSelect').value;
        const selectedTime = document.getElementById('timeSelect').value;
        const location = document.getElementById('location').value;
        const serviceID = document.getElementById('serviceID').value;

        if (!selectedCar || !selectedDate || !selectedTime || !location) {
            alert('Please fill out all the required fields.');
            return;
        }

        const now = new Date();
        const currentDate = now.toISOString().split('T')[0];
        const currentTime = now.toTimeString().split(' ')[0].slice(0, 5);

        // Check if the selected date and time are valid
        if (selectedDate < currentDate || 
            (selectedDate === currentDate && selectedTime < currentTime)) {
            alert('Cannot select a past date or time.');
            return;
        }

        const appointmentData = {
            car: selectedCar,
            date: selectedDate,
            time: selectedTime,
            location: location,
            serviceID: serviceID
        };

        fetch('homeServ.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(appointmentData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Appointment successfully submitted!');
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to submit appointment.');
        });
    }

    window.openPopup = openPopup;
    window.submitAppointment = submitAppointment;
    window.closePopup = closePopup;
});
