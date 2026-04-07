<div class="profile__tab-panel is-active" data-tab-panel="account-info">
    <div class="profile__info-list">
        @if($user->account_type === \App\Enums\UserTypeEnum::WORKPLACE->value)
            <article class="profile__info-row profile__info-row--workplace">
                <div class="profile__info-label-wrap">
                    <h3 class="profile__info-label">Anonymous</h3>
                    <p class="profile__info-hint">Workplace users can toggle profile anonymity.</p>
                </div>
                <div class="profile__info-value">
                    <span class="profile__info-value-label">Anonymous:</span>
                    <label class="toggle">
                        <input type="checkbox"
                               class="anonymity-toggle"
                               {{ $user->is_anonymous ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <p class="profile__info-label profile__info-workplace-name">{{ $user->workplace?->name }}</p>
            </article>
        @endif

        <article class="profile__info-row">
            <div class="profile__info-label-wrap">
                <h3 class="profile__info-label">Email Address</h3>
                <p class="profile__info-hint">The email address associated with your account</p>
            </div>
            <p class="profile__info-value" id="profile-email-value">{{ $user->email }}</p>
            @if($user->account_type === \App\Enums\UserTypeEnum::INDIVIDUAL->value)
                <button type="button" class="profile__info-edit"
                   data-profile-edit="email">Edit</button>
            @endif
        </article>

        <article class="profile__info-row">
            <div class="profile__info-label-wrap">
                <h3 class="profile__info-label">Phone</h3>
                <p class="profile__info-hint">Optional</p>
            </div>
            <p class="profile__info-value" id="profile-phone-value">
                @if($user->profile?->mobile_number)
                    {{ $user->profile?->mobile_country_code }} {{ $user->profile?->mobile_number }}
                @else
                    Not set
                @endif
            </p>
            <button type="button" class="profile__info-edit"
               data-profile-edit="phone">Edit</button>
        </article>

        <article class="profile__info-row">
            <div class="profile__info-label-wrap">
                <h3 class="profile__info-label">Password</h3>
                <p class="profile__info-hint">Your account password</p>
            </div>
            <p class="profile__info-value">***********</p>
            <a href="{{ route('frontend.password.request') }}"
            target="_blank"
            class="profile__info-edit">Edit</a>
        </article>
    </div>
</div>
