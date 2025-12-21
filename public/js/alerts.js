document.addEventListener('DOMContentLoaded', function () {
    const alert = document.querySelector('[role="alert"]');
    if (alert) {
        setTimeout(() => {
            alert.remove();
        }, 3000);
    }
});
