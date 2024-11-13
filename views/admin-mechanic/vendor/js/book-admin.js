$(document).ready(function () {
    $('.approve-btn').on('click', function () {
        const appointmentId = $(this).data('appointment-id');
        $('#appointment_id').val(appointmentId);
    });

    // Handle the form submission to approve the booking
    $('#approve-form').submit(function (e) {
        e.preventDefault();

        const formData = $(this).serialize() + '&approve_booking=true';

        $.ajax({
            type: 'POST',
            url: '',
            data: formData,
            success: function (response) {
                alert(response);
                const appointmentId = $('#appointment_id').val();
                $('#booking-' + appointmentId).remove();
                // Close the modal
                $('#mechanicModal').modal('hide');
            }
        });
    });

    // Date restriction
    const estimatedDate = document.getElementById('estimated_date');
    const today = new Date();
    const nextYearEnd = new Date(today.getFullYear() + 1, 11, 31);

    estimatedDate.min = today.toISOString().split("T")[0];
    estimatedDate.max = nextYearEnd.toISOString().split("T")[0];

    estimatedDate.addEventListener('input', function () {
        const selectedDate = new Date(this.value);
        if (selectedDate.getDay() === 0) {
            alert("Sundays cannot be selected. Please choose another date.");
            this.value = '';
        }
    });
});