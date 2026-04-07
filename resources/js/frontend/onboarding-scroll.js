document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('onboardingFormStep3');
    const scrollContainer = document.querySelector('.kyc__form');
    let isSubmitting = false;

    if (scrollContainer && form) {
        scrollContainer.addEventListener('scroll', function() {
            if (isSubmitting) return;

            const scrollTop = scrollContainer.scrollTop;
            const scrollHeight = scrollContainer.scrollHeight;
            const clientHeight = scrollContainer.clientHeight;

            // Trigger when user is within 5px of the bottom
            if (scrollTop + clientHeight >= scrollHeight - 5) {
                isSubmitting = true;
                form.submit();
            }
        });
    }
});
