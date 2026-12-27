@extends('admin.layouts.app', ['page' => 'team', 'title' => 'Team'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Organisation</span></div><h1>Team</h1><p>The people building and supporting TechSate projects.</p></div><div class="acts"><button class="btn btn-primary" id="newBtn"><svg class="i"><use href="#i-plus"/></svg>Invite member</button></div></div>
<div class="row wrap" style="margin-bottom:18px"><div class="ig grow" style="max-width:320px"><svg class="i"><use href="#i-search"/></svg><input class="in" id="q" placeholder="Search people or skills" aria-label="Search team"></div><select class="in" id="fR" style="width:auto" aria-label="Role"><option value="all">All roles</option></select></div>
<div class="grid c3" id="grid"></div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('users'),$=TS.$,ROLES=['Super Admin','Admin','Project Manager','Developer','Designer','Support','Finance','Content Editor'];
 ROLES.forEach(function(r){$('#fR').insertAdjacentHTML('beforeend','<option>'+r+'</option>')});
 var spec=[{k:'name',label:'Full name',req:1,full:1},{k:'email',label:'Work email',type:'email',req:1},{k:'phone',label:'Phone',type:'tel'},{k:'title',label:'Job title'},{k:'role',label:'Role',type:'select',options:ROLES},{k:'skillsText',label:'Skills (comma separated)',full:1}];
 function draw(){var q=$('#q').value.toLowerCase(),r=$('#fR').value,a=C.all().filter(function(u){return(r==='all'||u.role===r)&&(!q||(u.name+u.title+u.skills.join(' ')).toLowerCase().indexOf(q)>-1)});
  $('#grid').innerHTML=a.map(function(u){var n=TS.db.col('projects').all().filter(function(p){return p.status!=='Live'&&(p.lead===u.id||p.team.indexOf(u.id)>-1)}).length;return'<article class="card" style="padding:22px" data-id="'+u.id+'"><div class="row" style="align-items:flex-start">'+TS.av(u.name,'lg')+'<div class="grow ent"><div><b style="font-size:1rem">'+TS.esc(u.name)+'</b><small>'+TS.esc(u.title)+'</small></div></div>'+TS.pill(u.status)+'</div><div class="row wrap gap8 mt16"><span class="pill v nd">'+u.role+'</span>'+(u.twofa?'<span class="pill g nd">2FA on</span>':'<span class="pill a nd">2FA off</span>')+'</div><div class="row wrap gap8 mt16">'+u.skills.map(function(s){return'<span class="chip">'+TS.esc(s)+'</span>'}).join('')+'</div><div class="grid c2 mt16 xs" style="gap:6px"><div class="soft">Active projects</div><b class="right">'+n+'</b><div class="soft">Last seen</div><b class="right">'+TS.ago(u.last)+'</b></div><div class="row gap8 mt16"><a class="btn sm grow" href="mailto:'+TS.esc(u.email)+'">'+TS.ic('mail')+'Email</a><button class="btn sm grow" data-a="edit">'+TS.ic('edit')+'Edit</button></div></article>'}).join('')}
 ['#q','#fR'].forEach(function(s){$(s).addEventListener(s==='#q'?'input':'change',draw)});
 function edit(id){var u=id?C.get(id):{role:'Developer'};var v=Object.assign({},u,{skillsText:(u.skills||[]).join(', ')});TS.modal({title:id?'Edit member':'Invite a team member',sub:id?'':'They receive an email to set a password.',size:'lg',body:TS.form(spec,v),foot:[].concat(id&&id!==(TS.me()||{}).id?[{label:u.status==='Suspended'?'Restore access':'Suspend',cls:'btn-danger',on:function(){C.update(id,{status:u.status==='Suspended'?'Active':'Suspended'});TS.log('changed status',u.name,'key');draw();TS.toast('Updated')}}]:[]).concat([{label:'Cancel'},{label:id?'Save':'Send invite',cls:'btn-primary',on:function(m){if(!TS.valid(m.el,spec))return false;var o=TS.read(m.el,spec);o.skills=o.skillsText.split(',').map(function(s){return s.trim()}).filter(Boolean);delete o.skillsText;if(id)C.update(id,o);else{o.status='Invited';o.last=null;o.twofa=false;C.add(o);TS.log('was invited',o.email+' as '+o.role,'mail')}draw();TS.toast(id?'Saved':'Invite sent to '+o.email)}}])})}
 $('#grid').onclick=function(e){var b=e.target.closest('[data-a]');if(b)edit(b.closest('[data-id]').dataset.id)};$('#newBtn').onclick=function(){edit()};draw();if(TS.param('open'))edit(TS.param('open'));
})();
</script>
@endverbatim
@endsection
