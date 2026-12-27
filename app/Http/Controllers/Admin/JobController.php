<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobOpening;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobController extends Controller
{
    public function store(Request $request)
    {
        JobOpening::create($this->data($request));

        return back()->with('saved', 'Role added.');
    }

    public function update(Request $request, JobOpening $job)
    {
        $job->update($this->data($request, $job));

        return back()->with('saved', 'Role saved.');
    }

    public function destroy(JobOpening $job)
    {
        $job->delete();

        return back()->with('saved', 'Role deleted.');
    }

    private function data(Request $request, ?JobOpening $job = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'summary' => 'required|string|max:400',
            'position' => 'required|integer|min:0|max:9999',
            'open' => 'required|boolean',
        ]);
    }
}
