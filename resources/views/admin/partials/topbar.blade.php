<header class="top">
<button class="icon-btn menu-btn" id="menuBtn" aria-label="Open menu"><svg class="i" aria-hidden="true"><use href="#i-menu"/></svg></button>
<button class="icon-btn collapse-btn" id="colBtn" aria-label="Collapse sidebar"><svg class="i" aria-hidden="true"><use href="#i-sidebar"/></svg></button>
<button class="search" id="palBtn" aria-label="Search"><svg class="i" aria-hidden="true"><use href="#i-search"/></svg><span>Search leads, clients, projects…</span><kbd>Ctrl K</kbd></button>
<div class="grow"></div>
<div class="dd hide-m"><button class="btn btn-primary sm" data-dd><svg class="i" aria-hidden="true"><use href="#i-plus"/></svg>New</button><div class="dd-m">@can('page', 'leads') <a href="{{ route('admin.page', 'leads') }}?new=1"><svg class="i" aria-hidden="true"><use href="#i-target"/></svg>Lead</a> @endcan
@can('page', 'projects') <a href="{{ route('admin.page', 'projects') }}?new=1"><svg class="i" aria-hidden="true"><use href="#i-rocket"/></svg>Project</a> @endcan
@can('page', 'invoices') <a href="{{ route('admin.page', 'invoices') }}?new=1"><svg class="i" aria-hidden="true"><use href="#i-receipt"/></svg>Invoice</a> @endcan
@can('page', 'insights') <a href="{{ route('admin.page', 'insights') }}?new=1"><svg class="i" aria-hidden="true"><use href="#i-file"/></svg>Article</a> @endcan
@can('page', 'tickets') <a href="{{ route('admin.page', 'tickets') }}?new=1"><svg class="i" aria-hidden="true"><use href="#i-life"/></svg>Ticket</a> @endcan</div></div>
<a class="icon-btn hide-m" href="{{ url('/') }}" target="_blank" rel="noopener" title="View website" aria-label="View website"><svg class="i" aria-hidden="true"><use href="#i-external"/></svg></a>
<button class="icon-btn" id="langBtn" aria-label="Switch language">ع</button>
<button class="icon-btn" id="themeBtn" aria-label="Toggle theme"><svg class="i" aria-hidden="true"><use href="#i-moon"/></svg></button>
<div class="dd"><button class="icon-btn" data-dd aria-label="Notifications" id="bell"><svg class="i" aria-hidden="true"><use href="#i-bell"/></svg></button><div class="dd-m notif"><div class="nh"><h4>Notifications</h4><button class="btn xs ghost" id="readAll">Mark all read</button></div><div id="notes"></div></div></div>
<div class="dd"><button class="row" data-dd id="meBtn" style="background:none;border:0;cursor:pointer" aria-label="Account menu"></button><div class="dd-m"><div style="padding:10px 12px"><b id="meName"></b><div class="xs soft" id="meEmail"></div></div><hr>@can('page', 'settings') <a href="{{ route('admin.page', 'settings') }}#profile"><svg class="i" aria-hidden="true"><use href="#i-user"/></svg>My profile</a> @endcan
@can('page', 'settings') <a href="{{ route('admin.page', 'settings') }}"><svg class="i" aria-hidden="true"><use href="#i-settings"/></svg>Settings</a> @endcan<a href="{{ url('/') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-external"/></svg>View website</a><hr><button class="dang" id="outBtn"><svg class="i" aria-hidden="true"><use href="#i-logout"/></svg>Sign out</button></div></div>
</header>
