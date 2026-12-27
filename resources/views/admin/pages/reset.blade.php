@extends('admin.layouts.guest', ['page' => 'login', 'title' => 'Choose a new password'])

@section('content')
<main style="max-width:420px;margin:12vh auto;padding:0 20px">
<h1>Choose a new password</h1>
@if (session('saved'))<div class="callout" role="status" style="margin-bottom:14px"><p>{{ session('saved') }}</p></div>@endif
@if ($errors->any())<div class="callout" role="alert" style="margin-bottom:14px"><p>{{ $errors->first() }}</p></div>@endif
<form method="POST" action="{{ route('password.update') }}">@csrf
<input type="hidden" name="token" value="{{ $token }}">
<div class="field"><label>Work email<input class="in" type="email" name="email" value="{{ old('email', request('email')) }}" required></label></div>
<div class="field"><label>New password (12 characters or more)<input class="in" type="password" name="password" minlength="12" autocomplete="new-password" required></label></div>
<div class="field"><label>Repeat it<input class="in" type="password" name="password_confirmation" autocomplete="new-password" required></label></div>
<button class="btn btn-primary">Change password</button>
</form>
<p class="sm"><a href="{{ route('login') }}">Back to sign in</a></p>
</main>
@endsection
