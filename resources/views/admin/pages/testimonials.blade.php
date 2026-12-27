@extends('admin.layouts.app', ['page' => 'testimonials', 'title' => 'Testimonials'])

@section('content')
<div id="view">
<div class="ph"><div><h1>Testimonials</h1><p>Client quotes on the home page, lowest order number first. Publish only quotes the client has approved.</p></div><div class="acts"><a class="btn" href="{{ url('/') }}" target="_blank" rel="noopener">View page</a></div></div>
@if (session('saved'))<div class="callout" role="status" style="margin-bottom:18px"><p>{{ session('saved') }}</p></div>@endif
@if ($errors->any())<div class="callout" role="alert" style="margin-bottom:18px"><p>{{ $errors->first() }}</p></div>@endif
@foreach (\App\Models\Testimonial::orderBy('position')->orderBy('id')->get()->push(new \App\Models\Testimonial(['position' => \App\Models\Testimonial::max('position') + 1])) as $item)
<div class="card" style="margin-bottom:14px"><div style="padding:18px 20px">
<form method="POST" action="{{ $item->exists ? route('testimonials.update', $item) : route('testimonials.store') }}">@csrf @if ($item->exists) @method('PUT') @endif
<div class="field"><label>{{ $item->exists ? 'Quote' : 'New quote' }}<textarea class="in" name="quote" required>{{ $item->quote }}</textarea></label></div>
<div class="field"><label>Name and title<input class="in" name="author" value="{{ $item->author }}" required></label></div>
<div class="field"><label>Organisation<input class="in" name="organisation" value="{{ $item->organisation }}"></label></div>
<div class="field"><label>Logo path under assets/img, e.g. clients/iteb.webp<input class="in" name="logo" value="{{ $item->logo }}"></label></div>
<div class="row between"><label class="row gap8">Order <input class="in sm" type="number" name="position" value="{{ $item->position }}" style="width:90px"></label><button class="btn btn-primary sm">{{ $item->exists ? 'Save' : 'Add testimonial' }}</button></div>
</form>
@if ($item->exists)<form method="POST" action="{{ route('testimonials.destroy', $item) }}" style="margin-top:8px" data-ask="Delete this testimonial?" onsubmit="if(!this.dataset.ok){event.preventDefault();TS.confirm({title:this.dataset.ask,ok:'Delete'}).then(y=>{if(y){this.dataset.ok=1;this.submit()}})}">@csrf @method('DELETE')<button class="btn xs btn-danger">Delete</button></form>@endif
</div></div>
@endforeach
</div>
@endsection
