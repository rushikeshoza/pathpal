{{-- Logout Confirmation Modal --}}
<div class="workshop-review-overlay workshop-review-overlay--signup alert-modal" id="logoutConfirmOverlay">
    <div
        class="workshop-review-modal logout-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="logout-confirm-title"
        aria-describedby="logout-confirm-subtitle"
    >
        <div class="workshop-review-modal__body">
            <span class="workshop-review-modal__close" data-account-modal-close="logout">
                <i class="icon-Close"></i>
            </span>

            <h2 class="workshop-review-modal__title" id="logout-confirm-title">
                Logout
            </h2>
            <p class="workshop-review-modal__subtitle" id="logout-confirm-subtitle">
                Are you sure you want to log out?
            </p>

            <div class="workshop-review-modal__buttons">
                <form
                    method="POST"
                    action="{{ route('frontend.logout.perform') }}"
                    id="logoutForm"
                    
                >
                    @csrf
                    <button type="submit" class="btn btn--secondary btn--full">
                        Logout
                    </button>
                </form>

                <button
                    type="button"
                    class="btn btn--primary btn--light"
                    data-account-modal-cancel="logout"
                >
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>
