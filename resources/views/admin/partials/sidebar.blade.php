<aside class="side" id="side">
<a class="brand" href="{{ route('admin.page', 'dashboard') }}"><img src="{{ asset('assets/img/logo-mark-white.png') }}" alt=""><div><b>Tech<i>Sate</i></b><small>ADMIN CONSOLE</small></div></a>
<nav aria-label="Admin">
<div class="grp">Overview</div>
@can('page', 'dashboard')
<a href="{{ route('admin.page', 'dashboard') }}" data-nav="dashboard" data-icon="grid" class="{{ $page === 'dashboard' ? 'on' : '' }}" title="Dashboard"><svg class="i" aria-hidden="true"><use href="#i-grid"/></svg><span>Dashboard</span></a>
@endcan
@can('page', 'analytics')
<a href="{{ route('admin.page', 'analytics') }}" data-nav="analytics" data-icon="activity" class="{{ $page === 'analytics' ? 'on' : '' }}" title="Analytics"><svg class="i" aria-hidden="true"><use href="#i-activity"/></svg><span>Analytics</span></a>
@endcan
@if (collect(['leads', 'clients', 'invoices'])->contains(fn ($p) => auth()->user()->canOpen($p)))
<div class="grp">Sales & clients</div>
@endif
@can('page', 'leads')
<a href="{{ route('admin.page', 'leads') }}" data-nav="leads" data-icon="target" class="{{ $page === 'leads' ? 'on' : '' }}" title="Leads"><svg class="i" aria-hidden="true"><use href="#i-target"/></svg><span>Leads</span></a>
@endcan
@can('page', 'clients')
<a href="{{ route('admin.page', 'clients') }}" data-nav="clients" data-icon="briefcase" class="{{ $page === 'clients' ? 'on' : '' }}" title="Clients"><svg class="i" aria-hidden="true"><use href="#i-briefcase"/></svg><span>Clients</span></a>
@endcan
@can('page', 'invoices')
<a href="{{ route('admin.page', 'invoices') }}" data-nav="invoices" data-icon="receipt" class="{{ $page === 'invoices' ? 'on' : '' }}" title="Invoices"><svg class="i" aria-hidden="true"><use href="#i-receipt"/></svg><span>Invoices</span></a>
@endcan
@if (collect(['projects', 'tickets', 'messages'])->contains(fn ($p) => auth()->user()->canOpen($p)))
<div class="grp">Delivery</div>
@endif
@can('page', 'projects')
<a href="{{ route('admin.page', 'projects') }}" data-nav="projects" data-icon="rocket" class="{{ $page === 'projects' ? 'on' : '' }}" title="Projects"><svg class="i" aria-hidden="true"><use href="#i-rocket"/></svg><span>Projects</span></a>
@endcan
@can('page', 'tickets')
<a href="{{ route('admin.page', 'tickets') }}" data-nav="tickets" data-icon="life" class="{{ $page === 'tickets' ? 'on' : '' }}" title="Support tickets"><svg class="i" aria-hidden="true"><use href="#i-life"/></svg><span>Support tickets</span></a>
@endcan
@can('page', 'messages')
<a href="{{ route('admin.page', 'messages') }}" data-nav="messages" data-icon="inbox" class="{{ $page === 'messages' ? 'on' : '' }}" title="Inbox"><svg class="i" aria-hidden="true"><use href="#i-inbox"/></svg><span>Inbox</span></a>
@endcan
@if (collect(['portfolio', 'testimonials', 'insights', 'services', 'careers', 'faqs', 'seo', 'media'])->contains(fn ($p) => auth()->user()->canOpen($p)))
<div class="grp">Website content</div>
@endif
@can('page', 'portfolio')
<a href="{{ route('admin.page', 'portfolio') }}" data-nav="portfolio" data-icon="monitor" class="{{ $page === 'portfolio' ? 'on' : '' }}" title="Portfolio"><svg class="i" aria-hidden="true"><use href="#i-monitor"/></svg><span>Portfolio</span></a>
@endcan
@can('page', 'testimonials')
<a href="{{ route('admin.page', 'testimonials') }}" data-nav="testimonials" data-icon="star" class="{{ $page === 'testimonials' ? 'on' : '' }}" title="Testimonials"><svg class="i" aria-hidden="true"><use href="#i-star"/></svg><span>Testimonials</span></a>
@endcan
@can('page', 'insights')
<a href="{{ route('admin.page', 'insights') }}" data-nav="insights" data-icon="file" class="{{ $page === 'insights' ? 'on' : '' }}" title="Insights"><svg class="i" aria-hidden="true"><use href="#i-file"/></svg><span>Insights</span></a>
@endcan
@can('page', 'services')
<a href="{{ route('admin.page', 'services') }}" data-nav="services" data-icon="layers" class="{{ $page === 'services' ? 'on' : '' }}" title="Services & solutions"><svg class="i" aria-hidden="true"><use href="#i-layers"/></svg><span>Services & solutions</span></a>
@endcan
@can('page', 'careers')
<a href="{{ route('admin.page', 'careers') }}" data-nav="careers" data-icon="users" class="{{ $page === 'careers' ? 'on' : '' }}" title="Careers"><svg class="i" aria-hidden="true"><use href="#i-users"/></svg><span>Careers</span></a>
@endcan
@can('page', 'faqs')
<a href="{{ route('admin.page', 'faqs') }}" data-nav="faqs" data-icon="file" class="{{ $page === 'faqs' ? 'on' : '' }}" title="FAQ"><svg class="i" aria-hidden="true"><use href="#i-file"/></svg><span>FAQ</span></a>
@endcan
@can('page', 'seo')
<a href="{{ route('admin.page', 'seo') }}" data-nav="seo" data-icon="search" class="{{ $page === 'seo' ? 'on' : '' }}" title="Pages & SEO"><svg class="i" aria-hidden="true"><use href="#i-search"/></svg><span>Pages & SEO</span></a>
@endcan
@can('page', 'media')
<a href="{{ route('admin.page', 'media') }}" data-nav="media" data-icon="image" class="{{ $page === 'media' ? 'on' : '' }}" title="Media library"><svg class="i" aria-hidden="true"><use href="#i-image"/></svg><span>Media library</span></a>
@endcan
@if (collect(['team', 'roles', 'activity', 'settings'])->contains(fn ($p) => auth()->user()->canOpen($p)))
<div class="grp">Organisation</div>
@endif
@can('page', 'team')
<a href="{{ route('admin.page', 'team') }}" data-nav="team" data-icon="user" class="{{ $page === 'team' ? 'on' : '' }}" title="Team"><svg class="i" aria-hidden="true"><use href="#i-user"/></svg><span>Team</span></a>
@endcan
@can('page', 'roles')
<a href="{{ route('admin.page', 'roles') }}" data-nav="roles" data-icon="key" class="{{ $page === 'roles' ? 'on' : '' }}" title="Users & roles"><svg class="i" aria-hidden="true"><use href="#i-key"/></svg><span>Users & roles</span></a>
@endcan
@can('page', 'activity')
<a href="{{ route('admin.page', 'activity') }}" data-nav="activity" data-icon="clock" class="{{ $page === 'activity' ? 'on' : '' }}" title="Activity log"><svg class="i" aria-hidden="true"><use href="#i-clock"/></svg><span>Activity log</span></a>
@endcan
@can('page', 'settings')
<a href="{{ route('admin.page', 'settings') }}" data-nav="settings" data-icon="settings" class="{{ $page === 'settings' ? 'on' : '' }}" title="Settings"><svg class="i" aria-hidden="true"><use href="#i-settings"/></svg><span>Settings</span></a>
@endcan
</nav>
<div class="foot"><a class="me" id="sideMe" href="{{ route('admin.page', 'settings') }}#profile"></a></div>
</aside>
