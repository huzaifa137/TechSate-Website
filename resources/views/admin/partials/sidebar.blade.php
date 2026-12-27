<aside class="side" id="side">
<a class="brand" href="{{ route('admin.page', 'dashboard') }}"><img src="{{ asset('assets/img/logo-mark-white.png') }}" alt=""><div><b>Tech<i>Sate</i></b><small>ADMIN CONSOLE</small></div></a>
<nav aria-label="Admin">
<div class="grp">Overview</div>
<a href="{{ route('admin.page', 'dashboard') }}" data-nav="dashboard" data-icon="grid" class="{{ $page === 'dashboard' ? 'on' : '' }}" title="Dashboard"><svg class="i" aria-hidden="true"><use href="#i-grid"/></svg><span>Dashboard</span></a>
<a href="{{ route('admin.page', 'analytics') }}" data-nav="analytics" data-icon="activity" class="{{ $page === 'analytics' ? 'on' : '' }}" title="Analytics"><svg class="i" aria-hidden="true"><use href="#i-activity"/></svg><span>Analytics</span></a>
<div class="grp">Sales & clients</div>
<a href="{{ route('admin.page', 'leads') }}" data-nav="leads" data-icon="target" class="{{ $page === 'leads' ? 'on' : '' }}" title="Leads"><svg class="i" aria-hidden="true"><use href="#i-target"/></svg><span>Leads</span></a>
<a href="{{ route('admin.page', 'clients') }}" data-nav="clients" data-icon="briefcase" class="{{ $page === 'clients' ? 'on' : '' }}" title="Clients"><svg class="i" aria-hidden="true"><use href="#i-briefcase"/></svg><span>Clients</span></a>
<a href="{{ route('admin.page', 'invoices') }}" data-nav="invoices" data-icon="receipt" class="{{ $page === 'invoices' ? 'on' : '' }}" title="Invoices"><svg class="i" aria-hidden="true"><use href="#i-receipt"/></svg><span>Invoices</span></a>
<div class="grp">Delivery</div>
<a href="{{ route('admin.page', 'projects') }}" data-nav="projects" data-icon="rocket" class="{{ $page === 'projects' ? 'on' : '' }}" title="Projects"><svg class="i" aria-hidden="true"><use href="#i-rocket"/></svg><span>Projects</span></a>
<a href="{{ route('admin.page', 'tickets') }}" data-nav="tickets" data-icon="life" class="{{ $page === 'tickets' ? 'on' : '' }}" title="Support tickets"><svg class="i" aria-hidden="true"><use href="#i-life"/></svg><span>Support tickets</span></a>
<a href="{{ route('admin.page', 'messages') }}" data-nav="messages" data-icon="inbox" class="{{ $page === 'messages' ? 'on' : '' }}" title="Inbox"><svg class="i" aria-hidden="true"><use href="#i-inbox"/></svg><span>Inbox</span></a>
<div class="grp">Website content</div>
<a href="{{ route('admin.page', 'portfolio') }}" data-nav="portfolio" data-icon="monitor" class="{{ $page === 'portfolio' ? 'on' : '' }}" title="Portfolio"><svg class="i" aria-hidden="true"><use href="#i-monitor"/></svg><span>Portfolio</span></a>
<a href="{{ route('admin.page', 'insights') }}" data-nav="insights" data-icon="file" class="{{ $page === 'insights' ? 'on' : '' }}" title="Insights"><svg class="i" aria-hidden="true"><use href="#i-file"/></svg><span>Insights</span></a>
<a href="{{ route('admin.page', 'services') }}" data-nav="services" data-icon="layers" class="{{ $page === 'services' ? 'on' : '' }}" title="Services & solutions"><svg class="i" aria-hidden="true"><use href="#i-layers"/></svg><span>Services & solutions</span></a>
<a href="{{ route('admin.page', 'careers') }}" data-nav="careers" data-icon="users" class="{{ $page === 'careers' ? 'on' : '' }}" title="Careers"><svg class="i" aria-hidden="true"><use href="#i-users"/></svg><span>Careers</span></a>
<a href="{{ route('admin.page', 'seo') }}" data-nav="seo" data-icon="search" class="{{ $page === 'seo' ? 'on' : '' }}" title="Pages & SEO"><svg class="i" aria-hidden="true"><use href="#i-search"/></svg><span>Pages & SEO</span></a>
<a href="{{ route('admin.page', 'media') }}" data-nav="media" data-icon="image" class="{{ $page === 'media' ? 'on' : '' }}" title="Media library"><svg class="i" aria-hidden="true"><use href="#i-image"/></svg><span>Media library</span></a>
<div class="grp">Organisation</div>
<a href="{{ route('admin.page', 'team') }}" data-nav="team" data-icon="user" class="{{ $page === 'team' ? 'on' : '' }}" title="Team"><svg class="i" aria-hidden="true"><use href="#i-user"/></svg><span>Team</span></a>
<a href="{{ route('admin.page', 'roles') }}" data-nav="roles" data-icon="key" class="{{ $page === 'roles' ? 'on' : '' }}" title="Users & roles"><svg class="i" aria-hidden="true"><use href="#i-key"/></svg><span>Users & roles</span></a>
<a href="{{ route('admin.page', 'activity') }}" data-nav="activity" data-icon="clock" class="{{ $page === 'activity' ? 'on' : '' }}" title="Activity log"><svg class="i" aria-hidden="true"><use href="#i-clock"/></svg><span>Activity log</span></a>
<a href="{{ route('admin.page', 'settings') }}" data-nav="settings" data-icon="settings" class="{{ $page === 'settings' ? 'on' : '' }}" title="Settings"><svg class="i" aria-hidden="true"><use href="#i-settings"/></svg><span>Settings</span></a>
</nav>
<div class="foot"><a class="me" id="sideMe" href="{{ route('admin.page', 'settings') }}#profile"></a></div>
</aside>
