@title('Update profile')
@extends('app')

@section('content')
    <h1>Update profile: {{ $user->name }}</h1>

    <ol class="breadcrumb">
        <li><a href="{{ act('panel', 'index', $user->id) }}">Control Panel</a></li>
        <li class="active">Update Profile</li>
    </ol>

    <form method="post" action="{{ act('panel', 'edit-profile') }}">
        @csrf
        <x-input.hidden name="id" :value="$user" />
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        Custom Title
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">If enabled, the custom title appears underneath your avatar on your profile and forum posts.</div>
                        <x-input.checkbox name="title_custom" :value="$user" label="Enable Custom Title" />
                        <x-input.text name="title_text" :value="$user" label="Custom Title Text" />
                    </div>
                </div>
            </div>
            <div class="col-md-6 mt-3 mt-md-0">
                <div class="card">
                    <div class="card-header">
                        Skills
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">Which of these skills are you experienced with?</div>
                        <x-input.checkbox name="skill_map" :value="$user" label="Mapping" />
                        <x-input.checkbox name="skill_model" :value="$user" label="Modelling" />
                        <x-input.checkbox name="skill_code" :value="$user" label="Programming" />
                        <x-input.checkbox name="skill_music" :value="$user" label="Music/Sound Effects" />
                        <x-input.checkbox name="skill_voice" :value="$user" label="Voice Acting" />
                        <x-input.checkbox name="skill_animate" :value="$user" label="Model Animation" />
                        <x-input.checkbox name="skill_texture" :value="$user" label="Texture Creation" />
                    </div>
                </div>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-header">
                Information
            </div>
            <div class="card-body">
                <div class="alert alert-info">Tell everyone a little bit about yourself. If you don't want to fill something in, just leave it blank!</div>
                <div class="row">
                    <div class="col-md-6">
                        <x-input.text name="info_name" :value="$user" label="Your real name" />
                        <x-input.text name="info_pronouns" :value="$user" label="Preferred pronouns" />
                        <x-input.text name="info_website" :value="$user" label="Website/blog URL" />
                        <x-input.text name="info_occupation" :value="$user" label="Your occupation (or field of study)" />
                        <x-input.text name="info_interests" :value="$user" label="What interests you" />
                    </div>
                    <div class="col-md-6">
                        <x-input.text name="info_location" :value="$user" label="Where you live" />
                        <x-input.text name="info_languages" :value="$user" label="What languages you speak" />
                        <x-input.text name="info_birthday_formatted" :value="$user" label="Your birthday (format: DD/MM)" />
                        <x-input.text name="info_steam_profile" :value="$user" label="Your Steam name" />
                        <p class="help-block">To find your Steam name, go to "Edit Profile" in Steam. Set up a custom URL and enter the same value in the box above.</p>
                    </div>
                    <div class="col-md-6"></div>
                </div>
                <x-input.textarea name="info_biography_text" :value="$user" class="medium" label="Enter any additional interesting information here" />
            </div>
        </div>
        <div class="text-center m-3">
            <button type="submit" class="btn btn-primary">Save Profile</button>
        </div>
    </form>
@endsection
