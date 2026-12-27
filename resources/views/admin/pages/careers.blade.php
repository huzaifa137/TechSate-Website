@extends('admin.layouts.app', ['page' => 'careers', 'title' => 'Careers'])

@section('content')
<div id="view">
<div class="ph"><div><h1>Careers</h1><p>Roles listed on the public Careers page. Applications arrive by email.</p></div><div class="acts"><a class="btn" href="{{ url('careers') }}" target="_blank" rel="noopener">View page</a></div></div>
@if (session('saved'))<div class="callout" role="status" style="margin-bottom:18px"><p>{{ session('saved') }}</p></div>@endif
@if ($errors->any())<div class="callout" role="alert" style="margin-bottom:18px"><p>{{ $errors->first() }}</p></div>@endif
{{-- the empty last entry is the "add new" form --}}
@foreach (\App\Models\JobOpening::orderBy('position')->get()->prepend(new \App\Models\JobOpening) as $job)
<details class="card" style="margin-bottom:14px;padding:16px 20px" @if (! $job->exists && $errors->any()) open @endif>
<summary><b>{{ $job->exists ? $job->title : 'Add role' }}</b></summary>
<form method="POST" action="{{ $job->exists ? route('jobs.update', $job) : route('jobs.store') }}" style="margin-top:14px">@csrf @if ($job->exists) @method('PUT') @endif
<div class="field"><label>Role title<input class="in" type="text" name="title" value="{{ $job->title }}" required></label></div>
<div class="field"><label>Short description<textarea class="in" name="summary" rows="3" required>{{ $job->summary }}</textarea></label></div>
<div class="field"><label>Order<input class="in" type="number" name="position" value="{{ $job->position ?? 0 }}" required></label></div>
<div class="field"><label>Status<select class="in" name="open"><option value="1">Open (shown)</option><option value="0" @selected($job->exists && ! $job->open)>Closed (hidden)</option></select></label></div>
<button class="btn btn-primary sm">{{ $job->exists ? 'Save' : 'Add role' }}</button>
</form>
@if ($job->exists)<form method="POST" action="{{ route('jobs.destroy', $job) }}" style="margin-top:8px" onsubmit="if(!this.dataset.ok){event.preventDefault();TS.confirm({title:'Delete this role?',ok:'Delete'}).then(y=>{if(y){this.dataset.ok=1;this.submit()}})}">@csrf @method('DELETE')<button class="btn xs btn-danger">Delete</button></form>@endif
</details>
@endforeach
</div>
@endsection
