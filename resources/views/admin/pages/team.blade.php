@extends('admin.layouts.app', ['page' => 'team', 'title' => 'Team'])

@section('content')
<div id="view">
<div class="ph"><div><h1>Team</h1><p>Everyone with a console account.</p></div></div>
@if (session('saved'))<div class="callout" role="status" style="margin-bottom:18px"><p>{{ session('saved') }}</p></div>@endif
@if ($errors->any())<div class="callout" role="alert" style="margin-bottom:18px"><p>{{ $errors->first() }}</p></div>@endif
@can('manage-access')
<details class="card" style="margin-bottom:14px;padding:16px 20px" @if ($errors->any()) open @endif>
<summary><b>Add team member</b></summary>
<form method="POST" action="{{ route('access.store') }}" style="margin-top:14px;max-width:520px">@csrf
<div class="field"><label>Full name<input class="in" name="name" value="{{ old('name') }}" required></label></div>
<div class="field"><label>Email<input class="in" type="email" name="email" value="{{ old('email') }}" required></label></div>
<div class="field"><label>Role<select class="in" name="role">@foreach (config('console.roles') as $role)<option @selected(old('role', 'Developer') === $role)>{{ $role }}</option>@endforeach</select></label></div>
<div class="field"><label>Temporary password (12 characters or more; ask them to change it)<input class="in" type="password" name="password" minlength="12" autocomplete="new-password" required></label></div>
<button class="btn btn-primary sm">Add</button>
</form>
</details>
<p class="sm">Change a role or suspend someone under <a href="{{ url('admin/roles') }}">Users & roles</a>.</p>
@endcan
<div class="card" style="padding:8px 20px;overflow-x:auto">
<table style="width:100%;text-align:left"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr></thead><tbody>
@foreach (\App\Models\User::orderBy('name')->get() as $member)
<tr><td class="sm b">{{ $member->name }}</td><td class="sm">{{ $member->email }}</td><td class="sm">{{ $member->role }}</td><td class="sm">{{ $member->status }}</td></tr>
@endforeach
</tbody></table>
</div>
</div>
@endsection
