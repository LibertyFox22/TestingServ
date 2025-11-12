import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const dropdownElements = document.querySelectorAll('.dropdown-toggle');
    dropdownElements.forEach(el => {
        new bootstrap.Dropdown(el);
    });
    console.log('Dropdown инициализирован');
});