// function showPopup(mechanicName, mechanicStatus) {
//     document.getElementById("mechanic-name").textContent = mechanicName;
//     document.getElementById("mechanic-status").textContent = mechanicStatus;
//     document.getElementById("cmpopup").style.display = "flex";
// }

// function closePopup() {
//     document.getElementById("cmpopup").style.display = "none";
// }

// function showAddRemovePopup() {
//     document.getElementById("add-remove-popup").style.display = "flex";
// }

// function closeAddRemovePopup() {
//     document.getElementById("add-remove-popup").style.display = "none";
// }

// function addMechanic() {
//     alert("Add Mechanic function called");
//     closeAddRemovePopup();
// }

// function removeMechanic() {
//     alert("Remove Mechanic function called");

// }

let currentMechanicName = '';
let currentStatus = '';

function openPopup(mechanicName, status) {
    currentMechanicName = mechanicName; // Store the mechanic's name
    currentStatus = status; // Store the current status
    document.getElementById('status-popup').style.display = 'block'; // Show the popup
}

function closePopup() {
    document.getElementById('status-popup').style.display = 'none'; // Hide the popup
}

function changeStatus(newStatus) {
    // Here, you can add the AJAX call to update the status in the database
    console.log(`Changing status of ${currentMechanicName} from ${currentStatus} to ${newStatus}`);

    // Simulate changing the status on the UI (for demonstration purposes)
    const buttons = document.querySelectorAll('.mechanic-item');
    buttons.forEach(button => {
        if (button.querySelector('.mechanic-name').textContent === currentMechanicName) {
            button.querySelector('.status').textContent = newStatus;
            button.querySelector('.status').className = `status ${newStatus.toLowerCase().replace(' ', '-')}`; // Update class
        }
    });

    // Close the popup after changing status
    closePopup();
}

function showAddRemovePopup() {
    document.getElementById('add-remove-popup').style.display = 'block';
}

function closeAddRemovePopup() {
    document.getElementById('add-remove-popup').style.display = 'none';
}

function addMechanic() {
    const firstName = document.getElementById('add-first-name').value;
    const lastName = document.getElementById('add-last-name').value;
    const phoneNumber = document.getElementById('add-phone-number').value;

    // Perform an AJAX request or redirect to a PHP script to add the mechanic to the database
    if (firstName && lastName && phoneNumber) {
        // For demonstration, you could show an alert
        alert(`Adding Mechanic: ${firstName} ${lastName}, Phone: ${phoneNumber}`);
        // Here, implement the actual database addition logic
    } else {
        alert('Please fill out all fields.');
    }
}

function removeMechanic() {
    const selectedMechanic = document.getElementById('remove-mechanic-select').value;

    // Perform an AJAX request or redirect to a PHP script to remove the mechanic from the database
    if (selectedMechanic) {
        // For demonstration, you could show an alert
        alert(`Removing Mechanic: ${selectedMechanic}`);
        // Here, implement the actual database removal logic
    } else {
        alert('Please select a mechanic to remove.');
    }
}


