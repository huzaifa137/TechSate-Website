@extends('admin.layouts.app', ['page' => 'settings', 'title' => 'Settings'])

@section('content')
<div id="view" style="max-width:640px">
<div class="ph"><div><h1>Settings</h1><p>Your own profile and password.</p></div></div>
@if (session('saved'))<div class="callout" role="status" style="margin-bottom:18px"><p>{{ session('saved') }}</p></div>@endif
@if ($errors->any())<div class="callout" role="alert" style="margin-bottom:18px"><p>{{ $errors->first() }}</p></div>@endif
<form class="card" style="padding:20px;margin-bottom:18px" method="POST" action="{{ route('account.profile') }}">@csrf @method('PUT')
<h3>Profile</h3>
<div class="field"><label>Full name<input class="in" name="name" value="{{ auth()->user()->name }}" required></label></div>
<div class="field"><label>Email<input class="in" type="email" name="email" value="{{ auth()->user()->email }}" required></label></div>
<div class="field"><label>Current password (only to change your email)<input class="in" type="password" name="current_password" autocomplete="current-password"></label></div>
<button class="btn btn-primary sm">Save profile</button>
</form>
<form class="card" style="padding:20px" method="POST" action="{{ route('account.password') }}">@csrf @method('PUT')
<h3>Password</h3>
<div class="field"><label>Current password<input class="in" type="password" name="current_password" autocomplete="current-password" required></label></div>
<div class="field"><label>New password (12 characters or more)<input class="in" type="password" name="password" autocomplete="new-password" minlength="12" required></label></div>
<div class="field"><label>Repeat new password<input class="in" type="password" name="password_confirmation" autocomplete="new-password" required></label></div>
<button class="btn btn-primary sm">Change password</button>
</form>
</div>
@endsection
