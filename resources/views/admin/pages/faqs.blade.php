@extends('admin.layouts.app', ['page' => 'faqs', 'title' => 'FAQ'])

@section('content')
<div id="view">
<div class="ph"><div><h1>FAQ</h1><p>Questions on the public FAQ page, lowest order number first.</p></div><div class="acts"><a class="btn" href="{{ url('faq') }}" target="_blank" rel="noopener">View page</a></div></div>
@if (session('saved'))<div class="callout" role="status" style="margin-bottom:18px"><p>{{ session('saved') }}</p></div>@endif
@if ($errors->any())<div class="callout" role="alert" style="margin-bottom:18px"><p>{{ $errors->first() }}</p></div>@endif
@foreach (\App\Models\Faq::orderBy('position')->orderBy('id')->get()->push(new \App\Models\Faq(['position' => \App\Models\Faq::max('position') + 1])) as $faq)
<div class="card" style="margin-bottom:14px"><div style="padding:18px 20px">
<form method="POST" action="{{ $faq->exists ? route('faqs.update', $faq) : route('faqs.store') }}">@csrf @if ($faq->exists) @method('PUT') @endif
<div class="field"><label>{{ $faq->exists ? 'Question' : 'New question' }}<input class="in" name="question" value="{{ $faq->question }}" required></label></div>
<div class="field"><label>Answer<textarea class="in" name="answer" required>{{ $faq->answer }}</textarea></label></div>
<div class="row between"><label class="row gap8">Order <input class="in sm" type="number" name="position" value="{{ $faq->position }}" style="width:90px"></label><button class="btn btn-primary sm">{{ $faq->exists ? 'Save' : 'Add question' }}</button></div>
</form>
@if ($faq->exists)<form method="POST" action="{{ route('faqs.destroy', $faq) }}" style="margin-top:8px" data-ask="Delete this question?" onsubmit="if(!this.dataset.ok){event.preventDefault();TS.confirm({title:this.dataset.ask,ok:'Delete'}).then(y=>{if(y){this.dataset.ok=1;this.submit()}})}">@csrf @method('DELETE')<button class="btn xs btn-danger">Delete</button></form>@endif
</div></div>
@endforeach
</div>
@endsection
