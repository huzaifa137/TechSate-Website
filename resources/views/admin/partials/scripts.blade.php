@auth
<form id="logoutForm" method="POST" action="{{ route('logout') }}" hidden>@csrf</form>
@php
    // Project, invoice and ticket pages need client names, but not contact or billing details.
    $names = collect(['projects', 'invoices', 'tickets'])->contains(fn ($page) => auth()->user()->canOpen($page));
    $clients = auth()->user()->canOpen('clients')
        ? ['clients' => \App\Models\Client::orderBy('name')->get()->map->toConsole()]
        : ($names ? ['clients' => \App\Models\Client::orderBy('name')->get(['id', 'name'])] : []);
    $needsProjects = collect(['clients', 'invoices', 'tickets'])->contains(fn ($page) => auth()->user()->canOpen($page));
    $projects = auth()->user()->canOpen('projects')
        ? ['projects' => \App\Models\Project::latest()->get()->map->toConsole()]
        : ($needsProjects ? ['projects' => \App\Models\Project::latest()->get()->map->toConsole(false)] : []);
    // Empty, not missing, without access: a missing list would show the browser's sample data.
    $billing = [
        'invoices' => auth()->user()->canOpen('invoices') ? \App\Models\Invoice::latest()->orderByDesc('id')->get()->map->toConsole() : [],
        'tickets' => auth()->user()->canOpen('tickets') ? \App\Models\Ticket::latest()->orderByDesc('id')->get()->map->toConsole() : [],
    ];
    $records = $clients + $projects + $billing + [
        'leads' => auth()->user()->canOpen('leads') ? \App\Models\Lead::latest()->get()->map->toConsole() : [],
        'messages' => auth()->user()->canOpen('messages') ? \App\Models\Message::latest()->get()->map->toConsole() : [],
    ] + (auth()->user()->canOpen('portfolio') ? ['portfolio' => \App\Models\CaseStudy::orderBy('position')->get()->map->toConsole()] : []);
@endphp
<script>window.TS_DATA={{ \Illuminate\Support\Js::from($records) }};window.TS_CSRF='{{ csrf_token() }}';window.TS_URL='{{ url('admin/data') }}';</script>
<script>window.TS_AUTH=@json(auth()->user()->only('name', 'email', 'role'));</script>
@endauth
<script src="{{ asset('admin-assets/js/data.js') }}"></script>
<script src="{{ asset('admin-assets/js/sprite.js') }}"></script>
<script src="{{ asset('admin-assets/js/admin.js') }}"></script>
