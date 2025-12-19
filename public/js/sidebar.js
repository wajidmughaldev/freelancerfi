const toggleBtn = document.querySelector('#sidebarToggle');
const sidebar = document.querySelector('#sidebar');

if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', () => {
        const isOpen = sidebar.classList.contains('translate-x-0');

        if (isOpen) {
            sidebar.classList.remove('translate-x-0');
            sidebar.classList.add('-translate-x-full');
        } else {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
        }
    });
}
