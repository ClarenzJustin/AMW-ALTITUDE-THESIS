//for debugging purposes DO NOT REMOVE unless project is finished
console.log('homepage.js loaded');

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('carRegister').addEventListener('click', function() {
        window.location.href = 'carRegister.php';
    });

    document.getElementById('appointment').addEventListener('click', function() {
        window.location.href = 'myAppointments.php';
    });

    document.getElementById('logout-home').addEventListener('click', function() {

        //try ko gamitin AJAX request para mag handle ng logout
        fetch('../core/logout.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            }
        }).then(() => {
            window.location.href = '../index.php';
        }).catch((error) => {
            console.error('Logout failed:', error);
            window.location.href = '../index.php'
        })
    })
});

// Popup for the home service or shop appointment
console.log('homepage.js loaded');

function openPopup(serviceID, isHomeServ) {

    // Store the serviceID in a data attribute for later use
    document.querySelector('.service-popup-container').dataset.serviceId = serviceID;

    if (isHomeServ == '0'){
        redirectToServicePage('shopServ.php');
    } else {
        // Display the popup
        document.querySelector('.service-popup-container').style.display = 'block';
        document.querySelector('.service-dimmed-background').style.display = 'block';
    }

}

// Function to close the popup when clicking outside or on 'close' button
function closePopup() {
    document.querySelector('.service-popup-container').style.display = 'none';
    document.querySelector('.service-dimmed-background').style.display = 'none';
}

// Event listener to close popup when the dimmed background is clicked
document.addEventListener('DOMContentLoaded', function () {
    document.querySelector('.service-dimmed-background').addEventListener('click', closePopup);
});

// Function to redirect to the selected service page with serviceID as a parameter
function redirectToServicePage(page) {
    // Retrieve the serviceID from the data attribute set in openPopup
    const serviceID = document.querySelector('.service-popup-container').dataset.serviceId;

    if (serviceID) {
        // Redirect to the page with the serviceID in the URL
        window.location.href = `${page}?serviceID=${serviceID}`;
    } else {
        alert('Service ID is missing.');
    }
}
