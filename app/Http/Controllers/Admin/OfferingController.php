<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offering;
use Illuminate\Http\Request;

class OfferingController extends Controller
{
    public function update(Request $request, Offering $offering)
    {
        $offering->update($request->validate([
            'name' => 'required|string|max:150',
            'summary' => 'required|string|max:400',
            'lead' => 'required|string|max:600',
            'points' => 'nullable|string|max:1000',
            'position' => 'required|integer|min:0|max:9999',
        ]));

        return back()->with('saved', $offering->name.' saved.');
    }
}
