<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Client;
use App\Models\Lead;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/** Saves the console's changes to clients, leads, inbox messages and portfolio. */
class RecordController extends Controller
{
    private const MODELS = ['clients' => Client::class, 'leads' => Lead::class, 'messages' => Message::class, 'portfolio' => CaseStudy::class];

    public function store(Request $request, string $type)
    {
        Gate::authorize('page', $type);
        $model = self::MODELS[$type];

        return response()->json((new $model)->create($this->data($request, $type, false))->toConsole(), 201);
    }

    public function update(Request $request, string $type, string $id)
    {
        Gate::authorize('page', $type);
        $record = self::MODELS[$type]::findOrFail($id);
        $record->update($this->data($request, $type, true, $id));

        return response()->json($record->toConsole());
    }

    public function destroy(string $type, string $id)
    {
        Gate::authorize('page', $type);
        self::MODELS[$type]::findOrFail($id)->delete();

        return response()->noContent();
    }

    private function data(Request $request, string $type, bool $partial, ?string $id = null): array
    {
        $need = $partial ? 'sometimes|required' : 'required';
        $text = 'nullable|string|max:255';

        if ($type === 'portfolio') {
            $image = ['nullable', 'string', 'max:200', 'regex:/^(?!.*\.\.)[\w\-\/.]+$/'];
            $data = $request->validate([
                'title' => "$need|string|max:150",
                'slug' => [$partial ? 'sometimes' : 'required', 'required', 'alpha_dash:ascii', 'max:100', Rule::unique('case_studies')->ignore($id)],
                'summary' => "$need|string|max:600",
                'sector' => $text, 'type' => $text, 'label' => $text, 'categories' => $text,
                'img' => $image, 'slide_img' => $image, 'slide_mobile' => $image, 'logo' => $image,
                'tag' => $text, 'slide_order' => 'sometimes|integer|min:0|max:9999',
                'stack' => 'sometimes|array', 'stack.*' => 'string|max:60',
                'year' => 'nullable|integer|min:2000|max:2100',
                'published' => 'sometimes|boolean', 'featured' => 'sometimes|boolean',
            ]);

            return $partial ? $data : $data + ['position' => CaseStudy::max('position') + 1];
        }

        if ($type === 'clients') {
            return $request->validate([
                'name' => "$need|string|max:150",
                'status' => 'sometimes|in:Active,Onboarding,Prospect',
                'sector' => $text, 'contact' => $text, 'phone' => $text, 'city' => $text, 'slug' => 'nullable|alpha_dash:ascii|max:100',
                'email' => 'nullable|email|max:160', 'since' => 'nullable|date_format:Y-m-d',
                'health' => 'sometimes|integer|min:0|max:100', 'revenue' => 'sometimes|integer|min:0',
            ]);
        }

        return $request->validate($type === 'leads' ? [
            'name' => "$need|string|max:120",
            'org' => $text, 'email' => 'nullable|email|max:160', 'phone' => $text, 'service' => $text,
            'source' => $text, 'budget' => $text, 'timeline' => $text, 'owner' => $text,
            'stage' => 'sometimes|in:new,contacted,qualified,proposal,won,lost',
            'value' => 'sometimes|integer|min:0', 'notes' => 'nullable|string|max:8000',
        ] : [
            'from' => "$need|string|max:200", 'email' => "$need|email|max:160", 'org' => $text,
            'subject' => "$need|string|max:200", 'body' => "$need|string|max:8000",
            'read' => 'sometimes|boolean', 'starred' => 'sometimes|boolean', 'folder' => 'sometimes|in:inbox,sent,trash',
        ]);
    }
}
