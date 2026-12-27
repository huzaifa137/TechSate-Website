@extends('admin.layouts.guest', ['page' => 'login', 'title' => 'Sign in'])

@section('content')
@verbatim
<div id="view">
<div class="auth">
 <section class="art">
  <a href="../" class="row" style="gap:12px;color:#fff"><img src="../assets/img/logo-mark-white.png" alt="" width="44" height="40" style="object-fit:contain"><span><b style="font:800 1.35rem var(--f1);letter-spacing:-.04em;display:block;line-height:1">Tech<span style="color:var(--cyan)">Sate</span></b><small style="font:600 .58rem var(--f2);letter-spacing:.2em;color:#8ea3d0">ADMIN CONSOLE</small></span></a>
  <div>
   <h1>Run every project, client and page from one place.</h1>
   <p>Leads, delivery, billing, support and your website content, built for the way TechSate works with institutions.</p>
  </div>
  <div class="stage">
   <div class="frame"><img id="shot" src="../assets/img/projects/smasa-desktop.png" alt="SMASA school management system"></div>
   <div class="picks" role="group" aria-label="Preview a delivered platform">
    <button type="button" aria-pressed="true" data-src="smasa-desktop.png">SMASA</button>
    <button type="button" aria-pressed="false" data-src="iteb-desktop.webp">ITEB</button>
    <button type="button" aria-pressed="false" data-src="ugandan-sheikhs-desktop.png">Ugandan Sheikhs</button>
    <button type="button" aria-pressed="false" data-src="sozo-desktop.webp">SOZO</button>
   </div>
  </div>
 </section>
 <section class="form">
  <button type="button" class="icon-btn lang" id="lg" aria-label="Switch language">ع / EN</button>
  <button type="button" class="icon-btn theme" id="th" aria-label="Toggle theme"><svg class="i" aria-hidden="true"><use href="#i-moon"/></svg></button>
  <div class="box">
   <h2>Welcome back</h2>
   <p>Sign in to the TechSate admin console.</p>
@endverbatim
   <div id="err" class="callout {{ $errors->any() ? '' : 'hide' }}" role="alert" style="background:#ffe6ec;border-color:#f7c3cf;margin-bottom:16px"><svg class="i" aria-hidden="true" style="color:#c0304f"><use href="#i-alert"/></svg><p id="errT" style="color:#8a1f38">{{ $errors->first() }}</p></div>
   <form id="lf" method="POST" action="{{ route('login') }}" novalidate>
    @csrf
    <div class="field"><label for="em">Work email</label><div class="ig"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg><input class="in" id="em" name="email" value="{{ old('email') }}" type="email" autocomplete="username" placeholder="you@techsate.com" required></div></div>
    <div class="field"><div class="row between"><label for="pw">Password</label><a href="#" id="fg" class="xs b">Forgot password?</a></div><div class="pwd"><input class="in" id="pw" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required><button type="button" id="eye" aria-label="Show password"><svg class="i" aria-hidden="true"><use href="#i-eye"/></svg></button></div></div>
    <label class="row sm" style="margin:4px 0 20px;cursor:pointer"><input type="checkbox" class="chk" id="rm" name="remember" value="1"> Keep me signed in on this device</label>
    <button class="btn btn-primary" style="width:100%;height:46px" id="go">Sign in</button>
   </form>
@verbatim
   <p class="xs soft" style="margin-top:22px;text-align:center"><a href="../">Back to techsate.com</a></p>
  </div>
 </section>
</div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var $=TS.$;
 var f=$('#lf'),err=$('#err');
 function show(m){$('#errT').textContent=m;err.classList.remove('hide')}
 $('#th').onclick=function(){TS.setTheme(document.documentElement.dataset.theme==='dark'?'light':'dark')};
 TS.$$('.picks button').forEach(function(p){p.onclick=function(){var i=$('#shot');i.src='../assets/img/projects/'+p.getAttribute('data-src');i.alt=p.textContent+' platform';TS.$$('.picks button').forEach(function(x){x.setAttribute('aria-pressed',x===p)})}});
 $('#lg').onclick=TS.toggleLang;
 $('#eye').onclick=function(){var p=$('#pw'),s=p.type==='password';p.type=s?'text':'password';this.setAttribute('aria-label',s?'Hide password':'Show password')};
 $('#fg').onclick=function(e){e.preventDefault();TS.modal({title:'Reset your password',sub:'Self-service reset is not available yet.',body:'<p>Ask your administrator to reset your password.</p>',foot:[{label:'Close',cls:'btn-primary'}]})};
 f.onsubmit=function(e){err.classList.add('hide');
  if(!$('#em').value||!$('#pw').value){e.preventDefault();show('Enter your email and password.');return}
  var b=$('#go');b.disabled=true;b.textContent='Signing in…'};
})();
</script>
@endverbatim
@endsection
