document.addEventListener("DOMContentLoaded", function() {
    const toast = document.getElementById('successToast');
    const closeToast = document.getElementById('closeToast');
    
    if (toast) {
        let timeout = setTimeout(() => {
            toast.style.display = 'none';
        }, 10000); // exactly 10 seconds

        if (closeToast) {
            closeToast.addEventListener('click', () => {
                clearTimeout(timeout);
                toast.style.display = 'none';
            });
        }
    }
});
