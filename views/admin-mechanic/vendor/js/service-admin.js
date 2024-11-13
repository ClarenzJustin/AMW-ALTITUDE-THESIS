// function to capitalize input
function capitalizeInput(input) {
    input.value = input.value.replace(/(?:^|\s|[.,-])([a-z])/g, function (match, p1) {
        return match.toUpperCase();
    });
}

document.getElementById('service_desc').addEventListener('keyup', function () {
    capitalizeInput(this);
});