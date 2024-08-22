//for debugging purposes DO NOT REMOVE unless project is finished
console.log('register.js loaded');

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('registration-form').addEventListener('submit', function(event) {
        event.preventDefault();
        document.getElementById('overlay').style.display = 'block';
        document.getElementById('popup').style.display = 'block';
    });
    
    document.getElementById('okButton').addEventListener('click', function() {
        document.getElementById('overlay').style.display = 'none';
        document.getElementById('popup').style.display = 'none';
        window.location.href = '../index.php';
    });
});