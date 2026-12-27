@extends('admin.layouts.guest', ['page' => 'login', 'title' => 'Reset your password'])

@section('content')
<main style="max-width:420px;margin:12vh auto;padding:0 20px">
<h1>Reset your password</h1>
@if (session('saved'))<div class="callout" role="status" style="margin-bottom:14px"><p>{{ session('saved') }}</p></div>@endif
@if ($errors->any())<div class="callout" role="alert" style="margin-bottom:14px"><p>{{ $errors->first() }}</p></div>@endif
<form method="POST" action="{{ route('password.email') }}">@csrf
<div class="field"><label>Work email<input class="in" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required></label></div>
<button class="btn btn-primary">Email me a reset link</button>
</form>
<p class="sm"><a href="{{ route('login') }}">Back to sign in</a></p>
</main>
@endsection
