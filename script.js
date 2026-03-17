document.addEventListener('DOMContentLoaded', function() {
    const appointmentForm = document.getElementById("appointmentForm");

    appointmentForm.addEventListener('submit', function(event) {
        event.preventDefault();

        const petName = document.getElementById('petName').value;
        const ownerName = document.getElementById('ownerName').value;
        const doctor = document.getElementById('doctor').value;
        const appointmentDate = document.getElementById('appointmentDate').value;
        const appointmentTime = document.getElementById('appointmentTime').value;

        if (!petName || !ownerName || !doctor || !appointmentDate || !appointmentTime) {
            alert("Please fill all fields!");
            return;
        }

        alert(Appointment booked successfully!\nPet: ${petName}\nOwner: ${ownerName}\nDoctor: ${doctor}\nDate: ${appointmentDate}\nTime: ${appointmentTime});

        appointmentForm.reset();
    });
});



