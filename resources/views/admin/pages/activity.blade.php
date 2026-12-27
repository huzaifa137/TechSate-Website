@extends('admin.layouts.app', ['page' => 'activity', 'title' => 'Activity log'])

@section('content')
@php
    $entries = \App\Models\Activity::query()
        ->when(request()->string('q')->trim()->value(), fn ($query, $q) => $query->where(fn ($w) => $w
            ->where('user_name', 'like', "%$q%")->orWhere('action', 'like', "%$q%")->orWhere('details', 'like', "%$q%")))
        ->latest('id')->paginate(30)->withQueryString();
@endphp
<div id="view">
<div class="ph"><div><h1>Activity log</h1><p>Who changed what in the console.</p></div></div>
<form method="GET" style="margin-bottom:14px;max-width:420px" class="row"><input class="in grow" name="q" value="{{ request('q') }}" placeholder="Search person, action or item" aria-label="Search activity"><button class="btn">Search</button></form>
<div class="card" style="padding:8px 20px;overflow-x:auto">
<table style="width:100%;text-align:left"><thead><tr><th>When</th><th>Person</th><th>Action</th><th>Item</th></tr></thead>
<tbody>
@forelse ($entries as $entry)
<tr><td class="sm">{{ $entry->created_at->timezone('Africa/Kampala')->format('d M Y, H:i') }}</td><td class="sm b">{{ $entry->user_name }}</td><td class="sm">{{ ucfirst($entry->action) }}</td><td class="sm">{{ $entry->details }}</td></tr>
@empty
<tr><td colspan="4" class="sm">Nothing recorded yet.</td></tr>
@endforelse
</tbody></table>
</div>
<div class="row between" style="margin-top:14px">
@if ($entries->previousPageUrl())<a class="btn sm" href="{{ $entries->previousPageUrl() }}">Newer</a>@else<span></span>@endif
@if ($entries->nextPageUrl())<a class="btn sm" href="{{ $entries->nextPageUrl() }}">Older</a>@endif
</div>
</div>
@endsection
