<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function store(Request $request)
    {
        Faq::create($this->data($request));

        return back()->with('saved', 'Question added.');
    }

    public function update(Request $request, Faq $faq)
    {
        $faq->update($this->data($request));

        return back()->with('saved', 'Question saved.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return back()->with('saved', 'Question deleted.');
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'question' => 'required|string|max:250',
            'answer' => 'required|string|max:3000',
            'position' => 'required|integer|min:0|max:9999',
        ]);
    }
}
