<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    public function store(Request $request)
    {
        Article::create($this->data($request));

        return back()->with('saved', 'Article added.');
    }

    public function update(Request $request, Article $article)
    {
        $article->update($this->data($request, $article));

        return back()->with('saved', 'Article saved.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return back()->with('saved', 'Article deleted.');
    }

    private function data(Request $request, ?Article $article = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:200',
            'slug' => ['required', 'alpha_dash:ascii', 'max:120', Rule::unique('articles')->ignore($article)],
            'category' => 'required|string|max:60',
            'excerpt' => 'required|string|max:400',
            'body' => 'required|string|max:60000',
            'image' => ['nullable', 'string', 'max:200', 'regex:/^(?!.*\.\.)[\w\-\/.]+$/'],
            'minutes' => 'required|integer|min:1|max:120',
            'published_on' => 'nullable|date',
        ]);
    }
}
