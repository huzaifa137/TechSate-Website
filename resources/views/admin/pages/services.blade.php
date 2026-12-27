@extends('admin.layouts.app', ['page' => 'services', 'title' => 'Services & solutions'])

@section('content')
<div id="view">
<div class="ph"><div><h1>Services & solutions</h1><p>Wording shown on the Services and Solutions pages.</p></div><div class="acts"><a class="btn" href="{{ url('services') }}" target="_blank" rel="noopener">View services</a><a class="btn" href="{{ url('solutions') }}" target="_blank" rel="noopener">View solutions</a></div></div>
@if (session('saved'))<div class="callout" role="status" style="margin-bottom:18px"><p>{{ session('saved') }}</p></div>@endif
@if ($errors->any())<div class="callout" role="alert" style="margin-bottom:18px"><p>{{ $errors->first() }}</p></div>@endif
@foreach (\App\Models\Offering::orderBy('kind')->orderBy('position')->get() as $o)
<details class="card" style="margin-bottom:14px;padding:16px 20px">
<summary><b>{{ $o->name }}</b> <span class="xs soft">/{{ $o->kind }}/{{ $o->slug }}</span></summary>
<form method="POST" action="{{ route('offerings.update', $o) }}" style="margin-top:14px">@csrf @method('PUT')
<div class="field"><label>Name<input class="in" type="text" name="name" value="{{ $o->name }}" required></label></div>
<div class="field"><label>Page introduction<textarea class="in" name="lead" rows="3" required>{{ $o->lead }}</textarea></label></div>
@if ($o->kind === 'solutions')
<div class="field"><label>Card text<textarea class="in" name="summary" rows="2" required>{{ $o->summary }}</textarea></label></div>
@else
<input type="hidden" name="summary" value="{{ $o->summary }}">
<div class="field"><label>Bullet points (one per line)<textarea class="in" name="points" rows="4">{{ $o->points }}</textarea></label></div>
@endif
<div class="field"><label>Order<input class="in" type="number" name="position" value="{{ $o->position }}" required></label></div>
<button class="btn btn-primary sm">Save</button>
</form>
</details>
@endforeach
</div>
@endsection
