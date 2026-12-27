<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        Testimonial::create($this->data($request));

        return back()->with('saved', 'Testimonial added.');
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $testimonial->update($this->data($request));

        return back()->with('saved', 'Testimonial saved.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return back()->with('saved', 'Testimonial deleted.');
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'quote' => 'required|string|max:600',
            'author' => 'required|string|max:120',
            'organisation' => 'nullable|string|max:150',
            'logo' => ['nullable', 'string', 'max:200', 'regex:/^(?!.*\.\.)[\w\-\/.]+$/'],
            'position' => 'required|integer|min:0|max:9999',
        ]);
    }
}
