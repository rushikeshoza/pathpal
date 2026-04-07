import "../bootstrap";

import jQuery from "jquery";
import "select2/dist/css/select2.min.css";
import "select2/dist/js/select2.full.js";
import "jquery-validation";
import "./affirmation-modal.js";
import "./affirmation-slider.js";
import "./calendar-dropdown.js";
import "./calendar.js";
import "./chat.js";
import "./forms.js";
import "./header-mobile.js";
import "./account-actions.js";
import "./profile-image-upload.js";
import "./scheduled-panel.js";
import { registerPush } from "./push.js";

window.$ = jQuery;
window.jQuery = jQuery;

if (document.getElementById("individual-signup-form")) {
    import("./validations/individual-signup.js");
}

if (document.getElementById("workplace-signup-form")) {
    import("./validations/workplace-signup.js");
}

if (document.getElementById("login-form")) {
    import("./validations/login.js");
}

if (document.getElementById("forgot-password-form")) {
    import("./validations/forgot-password.js");
}

if (document.getElementById("reset-password-form")) {
    import("./validations/reset-password.js");
}
if (document.getElementById("kycForm")) {
    import("./validations/kyc.js");
}

if (document.getElementById("profileBioForm")) {
    import("./validations/my-bio.js");
}

if (document.getElementById("onboardingForm")) {
    import("./validations/connection-profile-step1.js");
}

if (document.getElementById("onboardingFormStep2")) {
    import("./validations/connection-profile-step2.js");
}

if (document.getElementById("onboardingFormStep3")) {
    import("./validations/connection-profile-step3.js");
}
if (document.getElementById("onboardingFormStep4")) {
    import("./validations/connection-profile-step4.js");
}
if (window.location.pathname.includes("workshops")) {
    import("./workshop-search.js");
    import("./workshops-api.js");
    import("./workshop-date-listing.js");
    import("./workshop-shared.js");
    import("./workshop-filter.js");
    import("./workshop-empty-state.js");
    import("./workshops-scrollbar.js");
}

if (window.location.pathname.includes("archived-workshops")) {
    import("./workshop-filter.js");
    import("./workshop-empty-state.js");
    import("./workshops-scrollbar.js");
    import("./workshops-archived.js");
}

if (window.location.pathname.includes("path-selection")) {
    import("./path-selection-slider.js");
    import("./path-selection-toast.js");
}

function triggerPushRegistration() {
    void registerPush();
}
if (
    window.location.pathname.includes("community") ||
    window.location.pathname.includes("dashboard")
) {
    import("./sidebar-connection.js");
    import("./community-actions.js");
}

function initializePushRegistration() {
    triggerPushRegistration();

    window.addEventListener("focus", triggerPushRegistration);
    document.addEventListener("visibilitychange", () => {
        if (document.visibilityState === "visible") {
            triggerPushRegistration();
        }
    });
}

function initializeFlashAutoDismiss() {
    const autoDismissAlerts = document.querySelectorAll(
        '.flash-alert[data-auto-dismiss="true"]',
    );
    autoDismissAlerts.forEach((alert) => {
        setTimeout(() => {
            alert.style.opacity = "0";
            alert.style.transition = "opacity 0.5s ease-out";
            setTimeout(() => alert.remove(), 200);
        }, 10000);
    });
}

function initializeTimeLocalization() {
    const dateElements = document.querySelectorAll('.local-date');
    const timeElements = document.querySelectorAll('.local-time');

    dateElements.forEach(el => {
        if (el.dataset.utc) {
            const date = new Date(el.dataset.utc);
            const options = { weekday: 'long', month: 'short', day: 'numeric', year: 'numeric' };
            el.textContent = date.toLocaleDateString(undefined, options);
        }
    });

    timeElements.forEach(el => {
        if (el.dataset.start && el.dataset.end) {
            const start = new Date(el.dataset.start);
            const end = new Date(el.dataset.end);
            const options = { hour: 'numeric', minute: '2-digit', hour12: true };

            const startTimeStr = start.toLocaleTimeString(undefined, options);
            const endTimeStr = end.toLocaleTimeString(undefined, options);

            el.textContent = `${startTimeStr} - ${endTimeStr}`;
        }
    });
}

document.addEventListener("DOMContentLoaded", () => {
    initializePushRegistration();
    initializeFlashAutoDismiss();
    initializeTimeLocalization();
});
