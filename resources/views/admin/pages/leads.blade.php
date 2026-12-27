@extends('admin.layouts.app', ['page' => 'leads', 'title' => 'Leads'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Leads</span></div><h1>Leads</h1><p>Every enquiry from the website, referrals and events. Drag cards between stages as conversations move forward.</p></div><div class="acts"><button class="btn" id="exp"><svg class="i"><use href="#i-download"/></svg>Export CSV</button><button class="btn btn-primary" id="newBtn"><svg class="i"><use href="#i-plus"/></svg>New lead</button></div></div>
<div class="grid c4" id="kpis" style="margin-bottom:18px"></div>
<div class="card">
 <div class="tbar">
  <div class="ig grow" style="max-width:340px"><svg class="i"><use href="#i-search"/></svg><input class="in sm" id="q" placeholder="Search name, organisation or email" aria-label="Search leads"></div>
  <select class="in sm" id="fSrc" style="width:auto" aria-label="Source"><option value="all">All sources</option></select>
  <select class="in sm" id="fOwn" style="width:auto" aria-label="Owner"><option value="all">All owners</option></select>
  <div class="grow"></div>
  <div class="seg" role="tablist"><button class="on" data-v="board"><svg class="i"><use href="#i-columns"/></svg>Board</button><button data-v="table"><svg class="i"><use href="#i-list"/></svg>Table</button></div>
 </div>
 <div class="card-b" id="boardWrap"><div class="kan" id="board"></div></div>
 <div id="tableWrap" class="hide"></div>
</div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('leads'),$=TS.$,STAGES=[['new','New','#8791aa'],['contacted','Contacted','#19b6ea'],['qualified','Qualified','#5b5ff0'],['proposal','Proposal sent','#2458d6'],['won','Won','#12b886'],['lost','Lost','#f0587a']];
 var SERV=['Enterprise system','Web platform','Website','Mobile app','Integration / API','UI/UX design','Support & hosting'],SRC=['Start-a-project wizard','Contact form','Referral','LinkedIn','Google search','Event','Tender notice','Other'];
 var users=TS.db.col('users').all().filter(function(u){return u.status==='Active'});
 var spec=[{k:'name',label:'Contact name',req:1},{k:'org',label:'Organisation',req:1},{k:'email',label:'Email',type:'email',req:1},{k:'phone',label:'Phone',type:'tel'},{k:'service',label:'Service needed',type:'select',options:SERV},{k:'source',label:'Source',type:'select',options:SRC},{k:'budget',label:'Budget range',type:'select',options:['Under UGX 15M','UGX 15M – 30M','UGX 40M – 80M','UGX 80M – 150M','UGX 150M+']},{k:'timeline',label:'Timeline',type:'select',options:['1–3 months','3–6 months','6–9 months','9–12 months']},{k:'value',label:'Estimated value (UGX)',type:'number',def:50000000},{k:'owner',label:'Owner',type:'select',options:users.map(function(u){return[u.id,u.name]})},{k:'notes',label:'Notes',type:'textarea',full:1}];
 /* filters */
 var fs=$('#fSrc'),fo=$('#fOwn');
 C.all().map(function(l){return l.source}).filter(function(v,i,a){return a.indexOf(v)===i}).forEach(function(s){fs.insertAdjacentHTML('beforeend','<option>'+TS.esc(s)+'</option>')});
 users.forEach(function(u){fo.insertAdjacentHTML('beforeend','<option value="'+u.id+'">'+TS.esc(u.name)+'</option>')});
 function data(){var q=$('#q').value.trim().toLowerCase();return C.all().filter(function(l){return(!q||(l.name+l.org+l.email).toLowerCase().indexOf(q)>-1)&&(fs.value==='all'||l.source===fs.value)&&(fo.value==='all'||l.owner===fo.value)})}
 function kpis(){var a=C.all(),op=a.filter(function(l){return['new','contacted','qualified','proposal'].indexOf(l.stage)>-1}),w=a.filter(function(l){return l.stage==='won'}),lo=a.filter(function(l){return l.stage==='lost'});
  $('#kpis').innerHTML=TS.statCard({label:'Open leads',icon:'inbox',value:op.length,note:TS.money(TS.sum(op,'value'))+' in play'})+TS.statCard({label:'New this week',icon:'zap',c:'c',value:a.filter(function(l){return Date.now()-new Date(l.created)<7*864e5}).length,note:'awaiting first reply: '+a.filter(function(l){return l.stage==='new'}).length})+TS.statCard({label:'Won (all time)',icon:'award',c:'g',value:w.length,note:TS.money(TS.sum(w,'value'))})+TS.statCard({label:'Win rate',icon:'trend',c:'v',value:(w.length+lo.length?Math.round(w.length/(w.length+lo.length)*100):0)+'%',note:'won ÷ (won + lost)'})}
 function card(l){var o=TS.lookup.user(l.owner);return'<div class="kcard" draggable="true" data-id="'+l.id+'" tabindex="0" role="button" aria-label="Open '+TS.esc(l.name)+'"><h4>'+TS.esc(l.name)+'</h4><div class="xs soft" style="margin-bottom:10px">'+TS.esc(l.org)+'</div><div class="row wrap gap8"><span class="pill n nd">'+TS.esc(l.service)+'</span></div><div class="meta"><b class="mono" style="color:var(--text)">'+TS.money(l.value)+'</b><span class="row gap8">'+TS.ago(l.created)+TS.av(o.name,'sm')+'</span></div></div>'}
 function board(){var D=data();$('#board').innerHTML=STAGES.map(function(s){var L=D.filter(function(l){return l.stage===s[0]});return'<div class="kcol" data-key="'+s[0]+'"><div class="kh"><span class="row gap8"><i style="width:9px;height:9px;border-radius:50%;background:'+s[2]+'"></i>'+s[1]+'</span><span class="n">'+L.length+'</span></div>'+(L.map(card).join('')||'<div class="xs soft" style="text-align:center;padding:26px 8px">Drop a lead here</div>')+(L.length?'<div class="xs soft" style="padding:4px 6px">'+TS.money(TS.sum(L,'value'))+'</div>':'')+'</div>'}).join('')}
 var tbl;function table(){if(tbl){tbl.render();return}tbl=TS.table($('#tableWrap'),{q:$('#q'),filters:[{el:fs,k:'source'},{el:fo,k:'owner'}],search:['name','org','email'],rows:function(){return C.all()},sort:'created',dir:-1,onRow:openLead,cols:[
  {k:'name',label:'Lead',render:function(l){return'<div class="ent">'+TS.av(l.name)+'<div><b>'+TS.esc(l.name)+'</b><small>'+TS.esc(l.org)+'</small></div></div>'}},
  {k:'service',label:'Service'},{k:'stage',label:'Stage',render:function(l){var s=STAGES.filter(function(x){return x[0]===l.stage})[0];return TS.pill(s[1],{new:'n',contacted:'c',qualified:'v',proposal:'',won:'g',lost:'r'}[l.stage])}},
  {k:'value',label:'Value',cls:'right mono',render:function(l){return TS.money(l.value)}},{k:'source',label:'Source',render:function(l){return'<span class="sm">'+TS.esc(l.source)+'</span>'}},
  {k:'owner',label:'Owner',val:function(l){return TS.lookup.user(l.owner).name},render:function(l){return'<span class="row gap8">'+TS.av(TS.lookup.user(l.owner).name,'sm')+'<span class="sm">'+TS.esc(TS.lookup.user(l.owner).name.split(' ')[0])+'</span></span>'}},
  {k:'created',label:'Created',render:function(l){return TS.ago(l.created)}}]})}
 function refresh(){kpis();board();if(tbl)tbl.render()}
 var view='board';document.querySelectorAll('.seg button').forEach(function(b){b.onclick=function(){view=b.dataset.v;document.querySelectorAll('.seg button').forEach(function(x){x.classList.toggle('on',x===b)});$('#boardWrap').classList.toggle('hide',view!=='board');$('#tableWrap').classList.toggle('hide',view!=='table');if(view==='table')table();else board()}});
 ['#q','#fSrc','#fOwn'].forEach(function(s){$(s).addEventListener(s==='#q'?'input':'change',function(){if(view==='board')board()})});
 TS.dnd($('#board'),'.kcard','.kcol',function(id,key){var l=C.get(id);if(!l||l.stage===key)return;C.update(id,{stage:key});TS.log('moved lead to '+key,l.name+' · '+l.org,'target');refresh();TS.toast(l.name+' moved to '+STAGES.filter(function(s){return s[0]===key})[0][1])});
 $('#board').addEventListener('click',function(e){var c=e.target.closest('.kcard');if(c)openLead(c.dataset.id)});
 $('#board').addEventListener('keydown',function(e){if(e.key==='Enter'){var c=e.target.closest('.kcard');if(c)openLead(c.dataset.id)}});
 function openLead(id){var l=C.get(id);if(!l)return;var o=TS.lookup.user(l.owner);
  var m=TS.modal({drawer:1,title:l.name,sub:l.org,body:'<div class="row wrap gap8" style="margin-bottom:18px">'+TS.pill(STAGES.filter(function(s){return s[0]===l.stage})[0][1],{new:'n',contacted:'c',qualified:'v',proposal:'',won:'g',lost:'r'}[l.stage])+'<span class="chip">'+TS.ic('tag')+TS.esc(l.service)+'</span><span class="chip">'+TS.ic('dollar')+TS.money(l.value)+'</span></div>'+
   '<dl class="kv"><dt>Email</dt><dd><a href="mailto:'+TS.esc(l.email)+'">'+TS.esc(l.email)+'</a></dd><dt>Phone</dt><dd>'+TS.esc(l.phone||'—')+'</dd><dt>Source</dt><dd>'+TS.esc(l.source)+'</dd><dt>Budget</dt><dd>'+TS.esc(l.budget)+'</dd><dt>Timeline</dt><dd>'+TS.esc(l.timeline)+'</dd><dt>Created</dt><dd>'+TS.date(l.created)+' ('+TS.ago(l.created)+')</dd></dl>'+
   '<hr style="border:0;border-top:1px solid var(--line2);margin:20px 0"><div class="frow"><div class="field"><label for="ds">Stage</label><select class="in" id="ds">'+STAGES.map(function(s){return'<option value="'+s[0]+'"'+(s[0]===l.stage?' selected':'')+'>'+s[1]+'</option>'}).join('')+'</select></div><div class="field"><label for="dow">Owner</label><select class="in" id="dow">'+users.map(function(u){return'<option value="'+u.id+'"'+(u.id===l.owner?' selected':'')+'>'+TS.esc(u.name)+'</option>'}).join('')+'</select></div></div><div class="field"><label for="dn">Notes</label><textarea class="in" id="dn" style="min-height:120px">'+TS.esc(l.notes||'')+'</textarea></div>'+
   (l.stage==='won'?'<div class="callout"><svg class="i"><use href="#i-check-circle"/></svg><p>Won. <a href="#" id="conv" class="b">Convert to client and project</a> to start delivery.</p></div>':''),
   foot:[{label:'Delete',cls:'btn-danger',icon:'trash',on:function(){TS.confirm({title:'Delete this lead?',text:l.name+' · '+l.org+' will be removed permanently.',ok:'Delete lead'}).then(function(y){if(y){C.remove(id);refresh();TS.toast('Lead deleted')}});return true}},{label:'Email',icon:'mail',on:function(){location.href='mailto:'+l.email+'?subject='+encodeURIComponent('Your TechSate enquiry');return false}},{label:'Save changes',cls:'btn-primary',on:function(mm){var ns=$('#ds',mm.el).value;C.update(id,{stage:ns,owner:$('#dow',mm.el).value,notes:$('#dn',mm.el).value});if(ns!==l.stage)TS.log('moved lead to '+ns,l.name+' · '+l.org,'target');refresh();TS.toast('Lead updated')}}]});
  var cv=$('#conv',m.el);if(cv)cv.onclick=function(e){e.preventDefault();var project=function(cid){return TS.db.col('projects').add({name:(l.org||l.name)+' · '+l.service,client:cid,type:l.service,status:'Planning',phase:'Discovery',progress:0,health:'Good',start:new Date().toISOString().slice(0,10),due:new Date(Date.now()+120*864e5).toISOString().slice(0,10),budget:l.value,spent:0,lead:l.owner,team:[],stack:[],priority:'Medium'}).saved};var cl=TS.db.col('clients').add({name:l.org||l.name,sector:'—',contact:l.name,email:l.email,phone:l.phone,city:'Kampala',since:new Date().toISOString().slice(0,10),status:'Onboarding',health:75,projects:[],revenue:0,slug:''},project);if(!(window.TS_DATA&&window.TS_DATA.clients))project(cl.id);TS.log('converted lead to client',l.org,'briefcase');m.close();TS.toast('Client and project created');}}
 function create(){var m=TS.modal({title:'New lead',sub:'Add an enquiry that did not come through the website.',size:'lg',body:TS.form(spec,{owner:(TS.me()||{}).id}),foot:[{label:'Cancel'},{label:'Create lead',cls:'btn-primary',on:function(mm){if(!TS.valid(mm.el,spec))return false;var v=TS.read(mm.el,spec);v.stage='new';v.created=new Date().toISOString();C.add(v);TS.log('created lead',v.name+' · '+v.org,'inbox');refresh();TS.toast('Lead added')}}]})}
 $('#newBtn').onclick=create;
 $('#exp').onclick=function(){var r=[['Name','Organisation','Email','Phone','Service','Stage','Value (UGX)','Source','Created']];data().forEach(function(l){r.push([l.name,l.org,l.email,l.phone,l.service,l.stage,l.value,l.source,l.created.slice(0,10)])});TS.csv('techsate-leads.csv',r)};
 refresh();if(TS.param('new'))create();if(TS.param('open'))openLead(TS.param('open'));
})();
</script>
@endverbatim
@endsection
