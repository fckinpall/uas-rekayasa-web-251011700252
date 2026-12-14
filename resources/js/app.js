import * as bootstrap from 'bootstrap';
import AOS from 'aos';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    AOS.init({
        duration: 650,
        once: true,
        offset: 60,
    });

    const nav = document.getElementById('mainNavbar');
    if (nav) {
        window.addEventListener('scroll', () => {
            nav.classList.toggle('scrolled', window.scrollY > 20);
        });
    }
});