@auth
<form id="logoutForm" method="POST" action="{{ route('logout') }}" hidden>@csrf</form>
<script>window.TS_AUTH=@json(auth()->user()->only('name', 'email', 'role'));</script>
@endauth
<script src="{{ asset('admin-assets/js/data.js') }}"></script>
<script src="{{ asset('admin-assets/js/sprite.js') }}"></script>
<script src="{{ asset('admin-assets/js/admin.js') }}"></script>
