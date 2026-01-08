import './bootstrap';

import '../css/app.css'

document.addEventListener('DOMContentLoaded', function () {
    // Popup toggle
    const tip = document.getElementById('passwort-hint');
    const popup = document.getElementById('popup-window');

    if (tip && popup) {
        tip.addEventListener("click", () => {
            popup.classList.toggle('show');
        });
    }

    // Success alert fade-out
    const alert = document.getElementById('success-alert');

    if (alert) {
        setTimeout(() => {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";

            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 3000);
    }
});



