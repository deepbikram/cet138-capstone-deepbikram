// Live check: tell the user about the phone number while they type
const phone = document.getElementById('phone');

// Only the booking forms have a phone box
if (phone) {
    const message = document.getElementById('phone-message');

    phone.addEventListener('input', function () {
        // ^ and $ mean the whole value must be exactly 10 digits
        const valid = /^[0-9]{10}$/.test(phone.value);

        // Bootstrap classes give a green or red border
        phone.classList.toggle('is-valid', valid);
        phone.classList.toggle('is-invalid', !valid);
        message.textContent = valid ? 'Looks good.' : 'Enter exactly 10 digits.';
    });
}
