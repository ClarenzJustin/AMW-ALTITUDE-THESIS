//for debugging purposes DO NOT REMOVE unless project is finished
console.log('homepage.js loaded');

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('carRegister').addEventListener('click', function() {
        window.location.href = 'carRegister.php';
    });

    document.getElementById('updateProfile').addEventListener('click', function() {
        window.location.href = 'updateProfile.php';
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
