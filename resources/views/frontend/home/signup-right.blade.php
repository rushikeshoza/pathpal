<div class="signup__right">
  <div class="signup__right-content">
    <div class="signup__illustration">
      <picture>
        <source srcset="{{ Vite::asset($image ?? 'resources/images/evergreen-wellness.png') }}" type="image/png">
        <img src="{{ Vite::asset($image ?? 'resources/images/evergreen-wellness.png') }}" alt="App">
      </picture>
    </div>
    @if(isset($tagline))
    <h2 class="signup__tagline">
      {{ $tagline }}
    </h2>
    @elseif(!isset($image))
    <h2 class="signup__tagline">
      Evergreen wellness.
    </h2>
    @endif
  </div>
  <div class="signup__social">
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
</div>
