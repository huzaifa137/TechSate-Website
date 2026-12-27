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
   <div id="err" class="callout hide" role="alert" style="background:#ffe6ec;border-color:#f7c3cf;margin-bottom:16px"><svg class="i" aria-hidden="true" style="color:#c0304f"><use href="#i-alert"/></svg><p id="errT" style="color:#8a1f38"></p></div>
   <form id="lf" novalidate>
    <div class="field"><label for="em">Work email</label><div class="ig"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg><input class="in" id="em" type="email" autocomplete="username" placeholder="you@techsate.com" required></div></div>
    <div class="field"><div class="row between"><label for="pw">Password</label><a href="#" id="fg" class="xs b">Forgot password?</a></div><div class="pwd"><input class="in" id="pw" type="password" autocomplete="current-password" placeholder="Enter your password" required><button type="button" id="eye" aria-label="Show password"><svg class="i" aria-hidden="true"><use href="#i-eye"/></svg></button></div></div>
    <label class="row sm" style="margin:4px 0 20px;cursor:pointer"><input type="checkbox" class="chk" id="rm"> Keep me signed in on this device</label>
    <button class="btn btn-primary" style="width:100%;height:46px" id="go">Sign in</button>
   </form>
   <div class="callout" style="margin-top:22px" id="demo"><svg class="i" aria-hidden="true"><use href="#i-key"/></svg><p><b>Demo mode.</b> Enter any email and password to continue. Data is stored in this browser only.</p></div>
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
 if(TS.session()){location.replace('dashboard');return}
 var f=$('#lf'),err=$('#err');
 function show(m){$('#errT').textContent=m;err.classList.remove('hide')}
 $('#th').onclick=function(){TS.setTheme(document.documentElement.dataset.theme==='dark'?'light':'dark')};
 TS.$$('.picks button').forEach(function(p){p.onclick=function(){var i=$('#shot');i.src='../assets/img/projects/'+p.getAttribute('data-src');i.alt=p.textContent+' platform';TS.$$('.picks button').forEach(function(x){x.setAttribute('aria-pressed',x===p)})}});
 $('#lg').onclick=TS.toggleLang;
 $('#eye').onclick=function(){var p=$('#pw'),s=p.type==='password';p.type=s?'text':'password';this.setAttribute('aria-label',s?'Hide password':'Show password')};
 $('#fg').onclick=function(e){e.preventDefault();TS.modal({title:'Reset your password',sub:'Password reset starts working once real sign-in is connected.',body:'<p>Demo mode needs no reset: any password works.</p>',foot:[{label:'Close',cls:'btn-primary'}]})};
 f.onsubmit=function(e){e.preventDefault();err.classList.add('hide');var em=$('#em').value,pw=$('#pw').value;
  if(!em||!pw){show('Enter your email and password.');return}
  var b=$('#go');b.disabled=true;b.textContent='Signing in…';
  setTimeout(function(){var r=TS.login(em,pw,$('#rm').checked);if(r.ok){location.href='dashboard'}else{b.disabled=false;b.textContent='Sign in';show(r.msg)}},500)};
 
})();
</script>
@endverbatim
@endsection
