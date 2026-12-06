// Simple client-side checks for the reservation form.
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('reservationForm');
  if (!form) return;
  const dateInput = document.getElementById('date');
  if (dateInput) {
    const today = new Date();
    const localDate = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
      .toISOString().split('T')[0];
    dateInput.min = localDate;
  }
  form.addEventListener('submit', function (event) {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const date = dateInput.value;
    const guests = Number(document.getElementById('guests').value);
    if (name.length < 2) {
      event.preventDefault(); alert('Please enter your full name.'); return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      event.preventDefault(); alert('Please enter a valid email address.'); return;
    }
    if (!/^[+0-9()\s-]{7,20}$/.test(phone)) {
      event.preventDefault(); alert('Please enter a valid telephone number.'); return;
    }
    if (!date) { event.preventDefault(); alert('Please select a reservation date.'); return; }
    if (!Number.isInteger(guests) || guests < 1 || guests > 30) {
      event.preventDefault(); alert('Number of guests must be between 1 and 30.');
    }
  });
});
