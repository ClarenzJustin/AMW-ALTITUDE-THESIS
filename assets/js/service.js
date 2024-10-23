document.addEventListener('DOMContentLoaded', function() {
    console.log("DOM is ready, and service.js is running!");

    // Function to open the popup when a service is clicked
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
        dimmedBackground.classList.remove('hidden');
    }

    // Function to close the popup
    function closePopup() {
        const popup = document.getElementById('servicePopup');
        const dimmedBackground = document.querySelector('.service-dimmed-background');

        popup.classList.add('hidden');
        dimmedBackground.classList.add('hidden');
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

    // Function to handle the appointment submission
    function submitAppointment() {
        const selectedCar = document.getElementById('carSelect').value;
        const selectedDate = document.getElementById('dateSelect').value;
        const selectedTime = document.getElementById('timeSelect').value;
        const location = document.getElementById('location').value;
        const serviceID = document.getElementById('serviceID').value;

        // Validation
        if (!selectedCar || !selectedDate || !selectedTime || !location) {
            alert('Please fill out all the required fields.');
            return false;
        }

        // Get the current date and time
        const now = new Date();
        const currentDate = now.toISOString().split('T')[0];
        const currentTime = now.toTimeString().split(' ')[0].slice(0, 5);

        // Check if the selected date and time are valid
        if (selectedDate < currentDate || 
            (selectedDate === currentDate && selectedTime < currentTime)) {
            alert('Cannot select a past date or time.');
            return false;
        }

        // Proceed with form submission or AJAX request
        alert('Appointment successfully submitted!');
        return true;
    }

    // Export the functions to be used globally (for onclick in HTML)
    window.openPopup = openPopup;
    window.submitAppointment = submitAppointment;
    window.closePopup = closePopup;
});
