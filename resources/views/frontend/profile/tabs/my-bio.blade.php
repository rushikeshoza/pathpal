<div class="profile__empty-state">
    <form class="profile__bio-form"
          id="profileBioForm"
          method="POST"
          action="{{ route('frontend.profile.bio.update') }}">
        @csrf
        @method('PUT')

        <div class="profile__empty-state-buttons">
            <button type="submit" class="btn btn--secondary btn--xs" id="profileBioSaveBtn">Save</button>
        </div>

        <div class="field">
            <label for="headline">Profile headline</label>
            <input type="text" id="headline" name="headline"
                   value="{{ old('headline', $profile->bio_headline ?? '') }}"
                   placeholder="Sample profile headline" />
        </div>

        <div class="field">
            <label for="profile_paragraph">Profile paragraph</label>
            <textarea id="profile_paragraph" name="profile_paragraph"
                      placeholder="Say something about yourself"
                      rows="4">{{ old('profile_paragraph', $profile->bio ?? '') }}</textarea>
        </div>

        <div class="field">
            <label for="motivation">What gets you up?</label>
            <input type="text" id="motivation" name="motivation"
                   value="{{ old('motivation', $profile->morning_motivation ?? '') }}"
                   placeholder="I get up for..." />
        </div>

        <div class="field">
            <label for="future_goals">Share your plans & goals</label>
            <input type="text" id="future_goals" name="future_goals"
                   value="{{ old('future_goals', $profile->future_plans ?? '') }}"
                   placeholder="I plan on..." />
        </div>
    </form>
</div>
