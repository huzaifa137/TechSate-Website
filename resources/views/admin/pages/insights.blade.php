@extends('admin.layouts.app', ['page' => 'insights', 'title' => 'Insights'])

@section('content')
<div id="view">
<div class="ph"><div><h1>Insights</h1><p>Articles on the public Insights page. No publish date means draft.</p></div><div class="acts"><a class="btn" href="{{ url('insights') }}" target="_blank" rel="noopener">View page</a></div></div>
@if (session('saved'))<div class="callout" role="status" style="margin-bottom:18px"><p>{{ session('saved') }}</p></div>@endif
@if ($errors->any())<div class="callout" role="alert" style="margin-bottom:18px"><p>{{ $errors->first() }}</p></div>@endif
{{-- the empty last entry is the "add new" form --}}
@foreach (\App\Models\Article::orderByDesc('published_on')->get()->prepend(new \App\Models\Article) as $article)
<details class="card" style="margin-bottom:14px;padding:16px 20px" @if (! $article->exists && $errors->any()) open @endif>
<summary><b>{{ $article->exists ? $article->title : 'Add article' }}</b></summary>
<form method="POST" action="{{ $article->exists ? route('articles.update', $article) : route('articles.store') }}" style="margin-top:14px">@csrf @if ($article->exists) @method('PUT') @endif
<div class="field"><label>Title<input class="in" type="text" name="title" value="{{ $article->title }}" required></label></div>
<div class="field"><label>URL slug (becomes /insights/slug)<input class="in" type="text" name="slug" value="{{ $article->slug }}" required></label></div>
<div class="field"><label>Category<input class="in" type="text" name="category" value="{{ $article->category }}" required></label></div>
<div class="field"><label>Short summary<textarea class="in" name="excerpt" rows="2" required>{{ $article->excerpt }}</textarea></label></div>
<div class="field"><label>Body (Markdown: ## for a heading, > for a quote, blank line between paragraphs)<textarea class="in" name="body" rows="16" required>{{ $article->body }}</textarea></label></div>
<div class="field"><label>Image path under assets/img<input class="in" type="text" name="image" value="{{ $article->image }}"></label></div>
<div class="field"><label>Minutes to read<input class="in" type="number" name="minutes" value="{{ $article->minutes ?? 5 }}" required></label></div>
<div class="field"><label>Publish date<input class="in" type="date" name="published_on" value="{{ $article->published_on?->format('Y-m-d') }}"></label></div>
<button class="btn btn-primary sm">{{ $article->exists ? 'Save' : 'Add article' }}</button>
</form>
@if ($article->exists)<form method="POST" action="{{ route('articles.destroy', $article) }}" style="margin-top:8px" onsubmit="if(!this.dataset.ok){event.preventDefault();TS.confirm({title:'Delete this article?',ok:'Delete'}).then(y=>{if(y){this.dataset.ok=1;this.submit()}})}">@csrf @method('DELETE')<button class="btn xs btn-danger">Delete</button></form>@endif
</details>
@endforeach
</div>
@endsection
