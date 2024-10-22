document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('updateProfile').addEventListener('click', function() {
        window.location.href = 'updateProfile.php';
    });

    document.getElementById('carListButton').onclick = function(event) {
        event.stopPropagation();
        var dropdown = document.getElementById('carDropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    };

    window.onclick = function(event) {
        var dropdown = document.getElementById('carDropdown');
        if (!event.target.matches('#carListButton') && dropdown.style.display === 'block') {
            dropdown.style.display = 'none';
        }
    };
});
