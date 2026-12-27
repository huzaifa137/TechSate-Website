@extends('admin.layouts.app', ['page' => 'roles', 'title' => 'Users & roles'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Organisation</span></div><h1>Users & roles</h1><p>Who can sign in, and what each role is allowed to do.</p></div><div class="acts"><button class="btn" id="saveP"><svg class="i"><use href="#i-check"/></svg>Save permissions</button></div></div>
<div class="callout" style="margin-bottom:18px"><svg class="i"><use href="#i-shield"/></svg><p>This matrix is the single source of truth for access. In the backend phase the same table drives Laravel policies, so the server enforces it, not just the interface.</p></div>
<div class="card" style="margin-bottom:18px"><div class="card-h"><div><h3>Accounts</h3><p>Change a role or status inline</p></div></div><div class="card-b flush mt16" id="tbl"></div></div>
<div class="card"><div class="card-h"><div><h3>Permission matrix</h3><p>Tick what each role can manage. Super Admin always has full access.</p></div></div><div class="card-b flush mt16 tw" id="mx"></div></div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('users'),$=TS.$,ROLES=['Super Admin','Admin','Project Manager','Developer','Designer','Support','Finance','Content Editor'];
 var MODS=['Dashboard','Leads','Clients','Invoices','Projects','Tickets','Inbox','Portfolio & Insights','Services & Careers','Pages & SEO','Media','Team & roles','Settings'];
 var DEF={'Admin':[1,1,1,1,1,1,1,1,1,1,1,1,0],'Project Manager':[1,1,1,0,1,1,1,0,0,0,1,0,0],'Developer':[1,0,0,0,1,1,0,0,0,0,1,0,0],'Designer':[1,0,0,0,1,0,0,1,0,1,1,0,0],'Support':[1,0,1,0,0,1,1,0,0,0,0,0,0],'Finance':[1,0,1,1,0,0,0,0,0,0,0,0,0],'Content Editor':[1,0,0,0,0,0,0,1,1,1,1,0,0]};
 var P;try{P=JSON.parse(localStorage.getItem('tsa:perms'))}catch(e){}P=P||JSON.parse(JSON.stringify(DEF));
 var tb=TS.table($('#tbl'),{rows:function(){return C.all()},sort:'name',size:6,cols:[{k:'name',label:'Member',render:function(u){return'<div class="ent">'+TS.av(u.name)+'<div><b>'+TS.esc(u.name)+'</b><small>'+TS.esc(u.email)+'</small></div></div>'}},
  {k:'role',label:'Role',render:function(u){return'<select class="in sm" data-r="'+u.id+'" style="width:170px" aria-label="Role for '+TS.esc(u.name)+'">'+ROLES.map(function(r){return'<option'+(r===u.role?' selected':'')+'>'+r+'</option>'}).join('')+'</select>'}},
  {k:'status',label:'Status',render:function(u){return TS.pill(u.status)}},{k:'twofa',label:'2FA',render:function(u){return u.twofa?TS.pill('On','g'):TS.pill('Off','a')}},{k:'last',label:'Last sign-in',render:function(u){return TS.ago(u.last)}}]});
 $('#tbl').addEventListener('change',function(e){var s=e.target.closest('[data-r]');if(!s)return;var u=C.get(s.dataset.r);C.update(u.id,{role:s.value});TS.log('changed role',u.name+': '+s.value,'key');TS.toast(u.name+' is now '+s.value)});
 function mx(){$('#mx').innerHTML='<table class="perm"><thead><tr><th>Module</th>'+ROLES.map(function(r){return'<th>'+r+'</th>'}).join('')+'</tr></thead><tbody>'+MODS.map(function(m,i){return'<tr><td><b>'+m+'</b></td>'+ROLES.map(function(r){return'<td>'+(r==='Super Admin'?'<input type="checkbox" class="chk" checked disabled aria-label="Super Admin always allowed">':'<input type="checkbox" class="chk" data-r="'+r+'" data-i="'+i+'" '+(P[r][i]?'checked':'')+' aria-label="'+r+' can access '+m+'">')+'</td>'}).join('')+'</tr>'}).join('')+'</tbody></table>'}
 $('#mx').onchange=function(e){var c=e.target;if(c.dataset.r)P[c.dataset.r][+c.dataset.i]=c.checked?1:0};
 $('#saveP').onclick=function(){localStorage.setItem('tsa:perms',JSON.stringify(P));TS.log('updated permissions','Role matrix','key');TS.toast('Permissions saved')};
 mx();
})();
</script>
@endverbatim
@endsection
