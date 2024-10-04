function showPopup(mechanicName, mechanicStatus) {
    document.getElementById("mechanic-name").textContent = mechanicName;
    document.getElementById("mechanic-status").textContent = mechanicStatus;
    document.getElementById("cmpopup").style.display = "flex";
}

function closePopup() {
    document.getElementById("cmpopup").style.display = "none";
}

function showAddRemovePopup() {
    document.getElementById("add-remove-popup").style.display = "flex";
}

function closeAddRemovePopup() {
    document.getElementById("add-remove-popup").style.display = "none";
}

function addMechanic() {
    alert("Add Mechanic function called");
    closeAddRemovePopup();
}

function removeMechanic() {
    alert("Remove Mechanic function called");
    
}