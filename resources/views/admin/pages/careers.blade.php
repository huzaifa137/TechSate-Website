@extends('admin.layouts.app', ['page' => 'careers', 'title' => 'Careers'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Website content</span></div><h1>Careers</h1><p>Open roles and the people applying for them.</p></div><div class="acts"><button class="btn btn-primary" id="newBtn"><svg class="i"><use href="#i-plus"/></svg>Post a role</button></div></div>
<div class="grid c4" id="kpis" style="margin-bottom:18px"></div>
<div class="tabs" id="tabs"><button class="on" data-t="board">Hiring pipeline</button><button data-t="jobs">Open roles</button></div>
<div id="pBoard"><div class="row wrap" style="margin-bottom:14px"><select class="in" id="fJ" style="width:auto" aria-label="Role"><option value="all">All roles</option></select></div><div class="kan" id="board"></div></div>
<div id="pJobs" class="card hide"><div id="jt"></div></div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var J=TS.db.col('jobs'),A=TS.db.col('applicants'),$=TS.$,STG=['Applied','Screening','Interview','Offer','Rejected'];
 J.all().forEach(function(j){$('#fJ').insertAdjacentHTML('beforeend','<option value="'+j.id+'">'+TS.esc(j.title)+'</option>')});
 function kpis(){var a=A.all(),j=J.all();$('#kpis').innerHTML=TS.statCard({label:'Open roles',icon:'briefcase',value:j.filter(function(x){return x.status==='Open'}).length,note:j.length+' total'})+TS.statCard({label:'Applicants',icon:'users',c:'c',value:a.length,note:a.filter(function(x){return Date.now()-new Date(x.applied)<7*864e5}).length+' this week'})+TS.statCard({label:'In interview',icon:'message',c:'v',value:a.filter(function(x){return x.stage==='Interview'}).length,note:'scheduled or in progress'})+TS.statCard({label:'Offers out',icon:'award',c:'g',value:a.filter(function(x){return x.stage==='Offer'}).length,note:'awaiting response'})}
 function stars(n){return'<span style="color:var(--amber);letter-spacing:1px">'+'★'.repeat(n)+'<span style="color:var(--line)">'+'★'.repeat(5-n)+'</span></span>'}
 function board(){var f=$('#fJ').value,a=A.all().filter(function(x){return f==='all'||x.job===f});$('#board').innerHTML=STG.map(function(s){var L=a.filter(function(x){return x.stage===s});return'<div class="kcol" data-key="'+s+'"><div class="kh"><span>'+s+'</span><span class="n">'+L.length+'</span></div>'+(L.map(function(x){var j=J.get(x.job)||{title:'—'};return'<div class="kcard" draggable="true" data-id="'+x.id+'"><div class="row">'+TS.av(x.name)+'<div class="grow ent"><div><b>'+TS.esc(x.name)+'</b><small>'+TS.esc(j.title)+'</small></div></div></div><div class="meta"><span>'+x.exp+' · '+TS.esc(x.source)+'</span>'+stars(x.rating)+'</div></div>'}).join('')||'<div class="xs soft" style="text-align:center;padding:22px 6px">No candidates</div>')+'</div>'}).join('')}
 $('#fJ').onchange=board;
 TS.dnd($('#board'),'.kcard','.kcol',function(id,key){var x=A.get(id);if(x.stage===key)return;A.update(id,{stage:key});TS.log('moved applicant to '+key,x.name,'users');board();kpis();TS.toast(x.name+' → '+key)});
 $('#board').onclick=function(e){var c=e.target.closest('.kcard');if(!c)return;var x=A.get(c.dataset.id),j=J.get(x.job)||{};TS.modal({title:x.name,sub:j.title,body:'<dl class="kv"><dt>Email</dt><dd><a href="mailto:'+TS.esc(x.email)+'">'+TS.esc(x.email)+'</a></dd><dt>Experience</dt><dd>'+x.exp+'</dd><dt>Source</dt><dd>'+TS.esc(x.source)+'</dd><dt>Applied</dt><dd>'+TS.date(x.applied)+'</dd><dt>Stage</dt><dd>'+TS.pill(x.stage)+'</dd></dl><div class="field mt16"><label for="rt">Rating</label><select class="in" id="rt">'+[1,2,3,4,5].map(function(n){return'<option value="'+n+'"'+(n===x.rating?' selected':'')+'>'+n+' / 5</option>'}).join('')+'</select></div>',foot:[{label:'Close'},{label:'Save rating',cls:'btn-primary',on:function(m){A.update(x.id,{rating:+$('#rt',m.el).value});board()}}]})};
 var jt;function jobs(){if(jt){jt.render();return}jt=TS.table($('#jt'),{rows:function(){return J.all()},sort:'posted',dir:-1,onRow:function(id){editJ(id)},cols:[{k:'title',label:'Role',render:function(j){return'<b>'+TS.esc(j.title)+'</b><div class="xs soft">'+j.dept+' · '+j.type+'</div>'}},{k:'location',label:'Location'},{k:'status',label:'Status',render:function(j){return TS.pill(j.status)}},{k:'applicants',label:'Applicants',cls:'mono',render:function(j){return A.all().filter(function(a){return a.job===j.id}).length}},{k:'closes',label:'Closes',render:function(j){return TS.date(j.closes)}}]})}
 function editJ(id){var spec=[{k:'title',label:'Job title',req:1,full:1},{k:'dept',label:'Department',type:'select',options:['Engineering','Design','Delivery','Operations','Sales']},{k:'type',label:'Type',type:'select',options:['Full-time','Part-time','Contract','Internship']},{k:'location',label:'Location',def:'Kampala (hybrid)'},{k:'status',label:'Status',type:'select',options:['Open','Paused','Closed']},{k:'closes',label:'Closing date',type:'date'}],j=id?J.get(id):{status:'Open'};TS.modal({title:id?'Edit role':'Post a role',size:'lg',body:TS.form(spec,j),foot:[].concat(id?[{label:'Delete',cls:'btn-danger',on:function(){J.remove(id);jobs();kpis();TS.toast('Role deleted')}}]:[]).concat([{label:'Cancel'},{label:'Save',cls:'btn-primary',on:function(m){if(!TS.valid(m.el,spec))return false;var v=TS.read(m.el,spec);if(id)J.update(id,v);else{v.posted=new Date().toISOString().slice(0,10);v.applicants=0;J.add(v);TS.log('posted role',v.title,'briefcase')}jobs();kpis();TS.toast('Saved')}}])})}
 $('#tabs').onclick=function(e){var b=e.target.closest('[data-t]');if(!b)return;[].forEach.call($('#tabs').children,function(x){x.classList.toggle('on',x===b)});$('#pBoard').classList.toggle('hide',b.dataset.t!=='board');$('#pJobs').classList.toggle('hide',b.dataset.t!=='jobs');if(b.dataset.t==='jobs')jobs()};
 $('#newBtn').onclick=function(){editJ()};kpis();board();
})();
</script>
@endverbatim
@endsection
