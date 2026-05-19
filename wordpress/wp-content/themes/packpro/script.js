const menuToggle = document.getElementById('menuToggle');
const navMenu = document.getElementById('navMenu');
const form = document.getElementById('contactForm');
const formMessage = document.getElementById('formMessage');

if (menuToggle && navMenu) {
    menuToggle.addEventListener('click', () => {
        navMenu.classList.toggle('open');
    });
}

if (form) {
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const name = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const service = document.getElementById('service').value;

        if (!name || !phone || !service) {
            formMessage.textContent = 'Please complete all fields before submitting.';
            formMessage.style.color = '#b91c1c';
            return;
        }

        formMessage.textContent = `Thanks, ${name}! Your request for ${service} has been received. We will contact you shortly.`;
        formMessage.style.color = '#0f5132';
        form.reset();
    });
}
