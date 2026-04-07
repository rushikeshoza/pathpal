<aside class="kyc__sidebar">
  <div class="kyc__logo">
    <a href="{{ route('frontend.home') }}" class="kyc__logo-link">
      <picture>
        <source srcset="{{ asset('assets/images/logo.svg') }}" type="image/svg">
        <img src="{{ asset('assets/images/logo.svg') }}" alt="Pathpal" width="120" height="29">
      </picture>
    </a>
  </div>
  <div class="kyc__content">
    <h2 class="kyc__title">Evergreen wellness.</h2>
    <blockquote class="kyc__testimonial">
      <p class="kyc__quote">
        “I'm excited to try the workshops! Learning from professionals who
        understand my challenges feels comforting. I look forward to gaining
        tools and connecting with others.”
      </p>

      <div class="kyc__author">
        <picture>
          <source srcset="{{ asset('assets/images/user.jpg') }}" type="image/jpg">
          <img src="{{ asset('assets/images/user.jpg') }}" alt="Pathpal">
        </picture>
        <div class="kyc__author-info">
          <span class="kyc__author-name">Sofia M</span>
          <span class="kyc__author-role">Pathpal Member</span>
        </div>
      </div>
    </blockquote>
    @if($showUpgradeCard)
    <div class="kyc__content-card">
      <div class="kyc__content-discount">
        <i class="icon-Discount"></i>
        <span class="kyc__discount-badge">Get 20% discount</span>
        <i class="icon-Close"></i>
      </div>
      <div class="kyc__content-plan">
        <span class="kyc__plan-name">Pathpal Essential</span>
        <div class="kyc__trial-days">
          <span class="kyc__trial">Free trial</span>
          <span class="kyc__days">{{ $trialDays ?? 0 }} days left</span>
        </div>
        <a href="{{ route('frontend.subscription.info') }}" class="btn btn--secondary btn--full">Upgrade now</a>
      </div>
    </div>
    @endif
  </div>

  <div class="kyc__social">
    <a href="https://www.youtube.com/@mypathpal" target="_blank" class="signup__social-link">
        <i class="icon-youtube"></i>
    </a>
    <a href="https://www.instagram.com/pathpal_community/" target="_blank" class="signup__social-link">
        <i class="icon-instagram"></i>
    </a>
    <a href="https://www.linkedin.com/company/mypathpal/" target="_blank" class="signup__social-link">
        <i class="icon-linked-in"></i>
    </a>
    <a href="https://www.pathpalgriefsummit.com" target="_blank" class="signup__social-link">
        <i class="icon-flower"></i>
    </a>
  </div>
</aside>
