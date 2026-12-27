@extends('admin.layouts.app', ['page' => 'clients', 'title' => 'Clients'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Clients</span></div><h1>Clients</h1><p>Institutions you build and support, with their projects, billing and relationship health in one place.</p></div><div class="acts"><button class="btn" id="exp"><svg class="i"><use href="#i-download"/></svg>Export</button><button class="btn btn-primary" id="newBtn"><svg class="i"><use href="#i-plus"/></svg>Add client</button></div></div>
<div class="grid c4" id="kpis" style="margin-bottom:18px"></div>
<div class="row wrap" style="margin-bottom:18px">
 <div class="ig grow" style="max-width:340px"><svg class="i"><use href="#i-search"/></svg><input class="in" id="q" placeholder="Search clients" aria-label="Search clients"></div>
 <select class="in" id="fSec" style="width:auto" aria-label="Sector"><option value="all">All sectors</option></select>
 <select class="in" id="fSt" style="width:auto" aria-label="Status"><option value="all">All statuses</option><option>Active</option><option>Onboarding</option><option>Prospect</option></select>
</div>
<div class="grid c3" id="grid"></div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('clients'),$=TS.$;
 var spec=[{k:'name',label:'Organisation',req:1,full:1},{k:'sector',label:'Sector',type:'select',options:['Government & public sector','Education','NGO & development','Finance & leasing','Faith & community','Retail & e-commerce','Real estate','Health','Other']},{k:'status',label:'Status',type:'select',options:['Active','Onboarding','Prospect']},{k:'contact',label:'Primary contact',req:1},{k:'email',label:'Email',type:'email',req:1},{k:'phone',label:'Phone',type:'tel'},{k:'city',label:'City',def:'Kampala'}];
 C.all().map(function(c){return c.sector}).filter(function(v,i,a){return a.indexOf(v)===i}).forEach(function(s){$('#fSec').insertAdjacentHTML('beforeend','<option>'+TS.esc(s)+'</option>')});
 function data(){var q=$('#q').value.toLowerCase();return C.all().filter(function(c){return(!q||(c.name+c.contact+c.sector).toLowerCase().indexOf(q)>-1)&&($('#fSec').value==='all'||c.sector===$('#fSec').value)&&($('#fSt').value==='all'||c.status===$('#fSt').value)})}
 function kpis(){var a=C.all(),I=TS.db.col('invoices').all();$('#kpis').innerHTML=TS.statCard({label:'Clients',icon:'briefcase',value:a.length,note:a.filter(function(c){return c.status==='Active'}).length+' active'})+TS.statCard({label:'Lifetime revenue',icon:'dollar',c:'g',value:TS.money(TS.sum(a,'revenue')),note:'across all projects'})+TS.statCard({label:'Outstanding',icon:'receipt',c:'a',value:TS.money(TS.sum(I.filter(function(i){return i.status!=='Paid'&&i.status!=='Draft'}),'amount')-TS.sum(I.filter(function(i){return i.status!=='Draft'}),'paid')+TS.sum(I.filter(function(i){return i.status==='Paid'}),'paid')*0),note:'unpaid balances'})+TS.statCard({label:'Avg. relationship health',icon:'heart',c:'v',value:Math.round(TS.sum(a.filter(function(c){return c.health}),'health')/(a.filter(function(c){return c.health}).length||1))+'%',note:'based on delivery, billing and support'})}
 function hc(h){return h>=85?'g':h>=70?'a':'r'}
 function draw(){var D=data();$('#grid').innerHTML=D.map(function(c){var P=TS.db.col('projects').all().filter(function(p){return p.client===c.id});return'<article class="card pcard" style="padding:22px;cursor:pointer" data-id="'+c.id+'" tabindex="0" role="button"><div class="row" style="align-items:flex-start">'+TS.av(c.name,'lg sq')+'<div class="grow ent"><div><b style="font-size:1rem">'+TS.esc(c.name)+'</b><small>'+TS.esc(c.sector)+' · '+TS.esc(c.city)+'</small></div></div>'+TS.pill(c.status)+'</div><div class="grid c2 mt16" style="gap:10px"><div><div class="xs soft">Projects</div><b>'+P.length+'</b></div><div><div class="xs soft">Lifetime revenue</div><b class="mono">'+TS.money(c.revenue)+'</b></div></div><div class="mt16"><div class="row between xs" style="margin-bottom:6px"><span class="soft">Relationship health</span><b>'+c.health+'%</b></div><div class="prog '+hc(c.health)+'"><i style="--w:'+c.health+'%"></i></div></div><div class="row between mt16 xs soft"><span>Since '+TS.date(c.since)+'</span><span>'+TS.esc(c.contact)+'</span></div></article>'}).join('')||'<div class="card empty" style="grid-column:1/-1"><div class="ic">'+TS.ic('briefcase')+'</div><h4>No clients match</h4><p class="mb0">Clear the filters or add a new client.</p></div>';kpis()}
 ['#q','#fSec','#fSt'].forEach(function(s){$(s).addEventListener(s==='#q'?'input':'change',draw)});
 function openC(id){var c=C.get(id);if(!c)return;var P=TS.db.col('projects').all().filter(function(p){return p.client===id}),I=TS.db.col('invoices').all().filter(function(i){return i.client===id}),T=TS.db.col('tickets').all().filter(function(t){return t.client===id});
  TS.modal({drawer:1,size:'lg',title:c.name,sub:c.sector+' · '+c.city,body:'<div class="row wrap gap8" style="margin-bottom:18px">'+TS.pill(c.status)+'<span class="chip">'+TS.ic('heart')+'Health '+c.health+'%</span><span class="chip">'+TS.ic('dollar')+TS.money(c.revenue)+' lifetime</span></div>'+
  '<dl class="kv"><dt>Contact</dt><dd>'+TS.esc(c.contact)+'</dd><dt>Email</dt><dd><a href="mailto:'+TS.esc(c.email)+'">'+TS.esc(c.email)+'</a></dd><dt>Phone</dt><dd>'+TS.esc(c.phone||'—')+'</dd><dt>Client since</dt><dd>'+TS.date(c.since)+'</dd>'+(c.slug?'<dt>Case study</dt><dd><a href="../work/'+c.slug+'" target="_blank" rel="noopener">View on website '+TS.ic('external')+'</a></dd>':'')+'</dl>'+
  '<h3 class="mt24" style="margin-bottom:10px">Projects ('+P.length+')</h3>'+(P.map(function(p){return'<a class="row card" style="padding:12px 14px;margin-bottom:8px;color:inherit" href="projects?open='+p.id+'"><div class="grow ent"><div><b>'+TS.esc(p.name)+'</b><small>'+p.phase+' · due '+TS.date(p.due)+'</small></div></div>'+TS.pill(p.status)+'</a>'}).join('')||'<p class="sm">No projects yet.</p>')+
  '<h3 class="mt24" style="margin-bottom:10px">Invoices ('+I.length+')</h3>'+(I.map(function(i){return'<a class="row card" style="padding:12px 14px;margin-bottom:8px;color:inherit" href="invoices?open='+encodeURIComponent(i.id)+'"><div class="grow"><b class="sm">'+i.id+'</b><div class="xs soft">Due '+TS.date(i.due)+'</div></div><b class="mono sm">'+TS.money(i.amount)+'</b>'+TS.pill(i.status)+'</a>'}).join('')||'<p class="sm">No invoices yet.</p>')+
  '<h3 class="mt24" style="margin-bottom:10px">Support tickets ('+T.length+')</h3>'+(T.map(function(t){return'<a class="row card" style="padding:12px 14px;margin-bottom:8px;color:inherit" href="tickets?open='+t.id+'"><div class="grow"><b class="sm">'+TS.esc(t.subject)+'</b><div class="xs soft">'+t.id+' · '+TS.ago(t.created)+'</div></div>'+TS.pill(t.status)+'</a>'}).join('')||'<p class="sm">No tickets.</p>'),
  foot:[{label:'Delete',cls:'btn-danger',icon:'trash',on:function(){TS.confirm({title:'Delete '+c.name+'?',text:'The client record is removed. Projects and invoices stay but lose their link.',ok:'Delete client'}).then(function(y){if(y){C.remove(id);TS.log('deleted client',c.name,'briefcase');draw();TS.toast('Client deleted')}})}},{label:'Edit',icon:'edit',on:function(){setTimeout(function(){edit(id)},320)}},{label:'Email contact',cls:'btn-primary',icon:'mail',on:function(){location.href='mailto:'+c.email}}]})}
 function edit(id){var c=id?C.get(id):{};TS.modal({title:id?'Edit client':'Add client',size:'lg',body:TS.form(spec,c),foot:[{label:'Cancel'},{label:id?'Save changes':'Add client',cls:'btn-primary',on:function(m){if(!TS.valid(m.el,spec))return false;var v=TS.read(m.el,spec);if(id)C.update(id,v);else{v.since=new Date().toISOString().slice(0,10);v.health=75;v.projects=[];v.revenue=0;v.slug='';C.add(v);TS.log('added client',v.name,'briefcase')}draw();TS.toast(id?'Client updated':'Client added')}}]})}
 $('#grid').addEventListener('click',function(e){var a=e.target.closest('[data-id]');if(a)openC(a.dataset.id)});$('#grid').addEventListener('keydown',function(e){if(e.key==='Enter'){var a=e.target.closest('[data-id]');if(a)openC(a.dataset.id)}});
 $('#newBtn').onclick=function(){edit()};
 $('#exp').onclick=function(){var r=[['Name','Sector','Status','Contact','Email','Phone','City','Since','Lifetime revenue (UGX)']];data().forEach(function(c){r.push([c.name,c.sector,c.status,c.contact,c.email,c.phone,c.city,c.since,c.revenue])});TS.csv('techsate-clients.csv',r)};
 draw();if(TS.param('open'))openC(TS.param('open'));
})();
</script>
@endverbatim
@endsection
