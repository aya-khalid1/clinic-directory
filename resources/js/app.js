// Hide the status message (for example "Appointment booked") after 3.5 seconds
const toast = document.querySelector('#toast');

if (toast) {
    setTimeout(() => toast.remove(), 3500);
}
