//for debugging purposes DO NOT REMOVE unless project is finished
console.log('homepage.js loaded');

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('carRegister').addEventListener('click', function() {
        window.location.href = 'carRegister.php';
    });

    document.getElementById('updateProfile').addEventListener('click', function() {
        window.location.href = 'updateProfile.php';
    });
});
