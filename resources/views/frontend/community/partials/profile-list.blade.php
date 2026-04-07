{{-- Profile list partial for Suggested Profiles AJAX responses --}}
@foreach($profiles as $profile)
    <x-frontend::community.profile-card :profile="$profile" />
@endforeach
