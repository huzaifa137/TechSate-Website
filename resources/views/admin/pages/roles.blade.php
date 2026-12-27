@extends('admin.layouts.app', ['page' => 'roles', 'title' => 'Users & roles'])

@section('content')
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Organisation</span></div><h1>Users & roles</h1><p>Who can sign in, and what each role can open.</p></div></div>
@if (session('saved'))<div class="callout" role="status" style="margin-bottom:18px"><p>{{ session('saved') }}</p></div>@endif
@if ($errors->any())<div class="callout" role="alert" style="margin-bottom:18px"><p>{{ $errors->first() }}</p></div>@endif
@cannot('manage-access')<div class="callout" style="margin-bottom:18px"><p>Only a Super Admin can change accounts and permissions.</p></div>@endcannot
<div class="card" style="margin-bottom:18px"><div class="card-h"><div><h3>Accounts</h3></div></div><div class="card-b flush mt16 tw">
<table class="t"><thead><tr><th>Member</th><th>Role and status</th></tr></thead><tbody>
@foreach ($users as $user)
<tr><td><b>{{ $user->name }}</b><br><small>{{ $user->email }}</small></td><td>
@if (auth()->user()->can('manage-access') && ! $user->is(auth()->user()))
<form class="row gap8" method="POST" action="{{ route('access.user', $user) }}">@csrf @method('PUT')
<select class="in sm" name="role" style="width:170px" aria-label="Role for {{ $user->name }}">@foreach (config('console.roles') as $role)<option @selected($role === $user->role)>{{ $role }}</option>@endforeach</select>
<select class="in sm" name="status" style="width:130px" aria-label="Status for {{ $user->name }}">@foreach (['Active', 'Invited', 'Suspended'] as $status)<option @selected($status === $user->status)>{{ $status }}</option>@endforeach</select>
<button class="btn xs btn-primary">Save</button></form>
@else
{{ $user->role }} · {{ $user->status }}
@endif
</td></tr>
@endforeach
</tbody></table></div></div>
<form class="card" method="POST" action="{{ route('access.matrix') }}">@csrf @method('PUT')
<div class="card-h"><div><h3>Permission matrix</h3><p>Super Admin always has full access.</p></div>@can('manage-access')<button class="btn btn-primary">Save permissions</button>@endcan</div>
<div class="card-b flush mt16 tw"><table class="perm"><thead><tr><th>Module</th>@foreach (array_keys(config('console.defaults')) as $role)<th>{{ $role }}</th>@endforeach</tr></thead><tbody>
@foreach (array_keys(config('console.modules')) as $module)
<tr><td><b>{{ $module }}</b></td>@foreach (array_keys(config('console.defaults')) as $role)<td><input type="checkbox" class="chk" name="perms[{{ $role }}][]" value="{{ $module }}" aria-label="{{ $role }} can open {{ $module }}" @checked($granted->get($role)?->contains($module)) @cannot('manage-access') disabled @endcannot></td>@endforeach</tr>
@endforeach
</tbody></table></div></form>
</div>
@endsection
