document.addEventListener("DOMContentLoaded", () => {
    // Signup Popup
    const signinPopupOverlay = document.getElementById("signinPopupOverlay");
    const goToEmailBtn = document.getElementById("goToEmailBtn");
    const closeEmailBtn = document.querySelector("#close-email-btn");

    if (goToEmailBtn && signinPopupOverlay) {
        goToEmailBtn.addEventListener("click", (event) => {
            event.preventDefault();
            signinPopupOverlay.classList.add("is-open");
        });
    }

    if (closeEmailBtn && signinPopupOverlay) {
        closeEmailBtn.addEventListener("click", (event) => {
            event.preventDefault();
            signinPopupOverlay.classList.remove("is-open");
        });
    }

    // Resend Email Button Timer
    const resendBtn = document.getElementById("resend-email-btn");
    if (resendBtn) {
        let timeLeft = 60;
        const span = resendBtn.querySelector("span");
        const originalText = span ? span.innerText : "click here to resend";
        resendBtn.disabled = true;

        const timer = setInterval(() => {
            timeLeft--;
            if (timeLeft <= 0) {
                clearInterval(timer);
                if (span) {
                    span.innerText = originalText;
                }
                resendBtn.disabled = false;
            } else if (span) {
                span.innerText = `resend email (${timeLeft}s)`;
            }
        }, 1000);
    }
});