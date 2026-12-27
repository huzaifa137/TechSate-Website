@extends('admin.layouts.app', ['page' => 'tickets', 'title' => 'Support tickets'])

@section('content')
@verbatim
<div id="view">
<div class="ph"><div><div class="crumbs"><a href="dashboard">Admin</a><span>/</span><span>Support</span></div><h1>Support tickets</h1><p>Client issues and change requests for live systems, with response targets.</p></div><div class="acts"><button class="btn btn-primary" id="newBtn"><svg class="i"><use href="#i-plus"/></svg>New ticket</button></div></div>
<div class="grid c4" id="kpis" style="margin-bottom:18px"></div>
<div class="card">
 <div class="tabs" id="tabs" style="padding:0 16px;margin:0"></div>
 <div class="tbar"><div class="ig grow" style="max-width:320px"><svg class="i"><use href="#i-search"/></svg><input class="in sm" id="q" placeholder="Search ticket or client" aria-label="Search tickets"></div><select class="in sm" id="fP" style="width:auto" aria-label="Priority"><option value="all">Any priority</option><option>Urgent</option><option>High</option><option>Medium</option><option>Low</option></select><select class="in sm" id="fA" style="width:auto" aria-label="Assignee"><option value="all">Anyone</option></select></div>
 <div id="tbl"></div>
</div>
</div>
@endverbatim
@endsection

@section('scripts')
@verbatim
<script>
(function(){
 var C=TS.db.col('tickets'),$=TS.$,tab='active',tb,US=TS.db.col('users').all().filter(function(u){return u.status==='Active'});
 US.forEach(function(u){$('#fA').insertAdjacentHTML('beforeend','<option value="'+u.id+'">'+TS.esc(u.name)+'</option>')});
 var ST=['Open','In progress','Waiting on client','Resolved','Closed'],PR=['Urgent','High','Medium','Low'];
 function isAct(t){return t.status!=='Resolved'&&t.status!=='Closed'}
 function kpis(){var a=C.all(),ac=a.filter(isAct);$('#kpis').innerHTML=TS.statCard({label:'Active tickets',icon:'life',value:ac.length,note:ac.filter(function(t){return t.priority==='Urgent'||t.priority==='High'}).length+' high or urgent'})+TS.statCard({label:'Awaiting reply',icon:'clock',c:'a',value:ac.filter(function(t){return t.thread.length&&t.thread[t.thread.length-1].from==='client'}).length,note:'last message from client'})+TS.statCard({label:'Resolved this month',icon:'check-circle',c:'g',value:a.filter(function(t){return t.status==='Resolved'}).length,note:'avg. resolution 1.4 days'})+TS.statCard({label:'First-response time',icon:'zap',c:'c',value:'2h 40m',note:'target: under 4 hours'})}
 function tabs(){var a=C.all(),t=[['active','Active',a.filter(isAct).length],['all','All',a.length]].concat(ST.map(function(s){return[s,s,a.filter(function(x){return x.status===s}).length]}));$('#tabs').innerHTML=t.map(function(x){return'<button class="'+(tab===x[0]?'on':'')+'" data-t="'+x[0]+'">'+x[1]+' <span class="n">'+x[2]+'</span></button>'}).join('')}
 $('#tabs').onclick=function(e){var b=e.target.closest('[data-t]');if(b){tab=b.dataset.t;tabs();tb.render()}};
 tb=TS.table($('#tbl'),{q:$('#q'),filters:[{el:$('#fP'),k:'priority'},{el:$('#fA'),k:'assignee'}],search:['id','subject',function(t){return TS.lookup.client(t.client).name}],rows:function(){return C.all().filter(function(t){return tab==='all'||(tab==='active'?isAct(t):t.status===tab)})},sort:'updated',dir:-1,onRow:openT,empty:{title:'No tickets here',text:'Nothing in this view. Good news.'},cols:[
  {k:'id',label:'Ticket',render:function(t){return'<div class="ent"><div><b>'+TS.esc(t.subject)+'</b><small>'+t.id+' · '+TS.esc(TS.lookup.client(t.client).name)+' · via '+t.channel+'</small></div></div>'}},
  {k:'priority',label:'Priority',val:function(t){return PR.indexOf(t.priority)},render:function(t){return TS.pill(t.priority)}},{k:'status',label:'Status',render:function(t){return TS.pill(t.status)}},
  {k:'assignee',label:'Assignee',val:function(t){return TS.lookup.user(t.assignee).name},render:function(t){var u=TS.lookup.user(t.assignee);return'<span class="row gap8">'+TS.av(u.name,'sm')+'<span class="sm">'+TS.esc(u.name.split(' ')[0])+'</span></span>'}},
  {k:'updated',label:'Updated',render:function(t){return TS.ago(t.updated)}}]});
 function refresh(){kpis();tabs();tb.render()}
 function openT(id){var t=C.get(id);if(!t)return;var cl=TS.lookup.client(t.client);
  var m=TS.modal({drawer:1,size:'lg',title:t.subject,sub:t.id+' · '+cl.name+' · '+TS.lookup.project(t.project).name,body:'<div class="frow" style="margin-bottom:6px"><div class="field"><label for="ts">Status</label><select class="in" id="ts">'+ST.map(function(s){return'<option'+(s===t.status?' selected':'')+'>'+s+'</option>'}).join('')+'</select></div><div class="field"><label for="tp">Priority</label><select class="in" id="tp">'+PR.map(function(s){return'<option'+(s===t.priority?' selected':'')+'>'+s+'</option>'}).join('')+'</select></div></div><div class="field"><label for="ta">Assignee</label><select class="in" id="ta">'+US.map(function(u){return'<option value="'+u.id+'"'+(u.id===t.assignee?' selected':'')+'>'+TS.esc(u.name)+'</option>'}).join('')+'</select></div><h3 style="margin:10px 0 12px">Conversation</h3><div class="thread" id="th"></div><div class="field mt16"><label for="rp">Reply to client</label><textarea class="in" id="rp" placeholder="Write a reply. It is sent to the client by email."></textarea></div><div class="row"><button class="btn btn-primary sm" id="send">'+TS.ic('send')+'Send reply</button><button class="btn sm" id="note">Add internal note</button></div>',
  foot:[{label:'Close'},{label:'Save changes',cls:'btn-primary',on:function(mm){C.update(id,{status:$('#ts',mm.el).value,priority:$('#tp',mm.el).value,assignee:$('#ta',mm.el).value,updated:new Date().toISOString()});TS.log('updated ticket',t.id+' · '+t.subject,'life');refresh();TS.toast('Ticket updated')}}]});
  function dt(){var T=C.get(id);$('#th',m.el).innerHTML=T.thread.map(function(x){return'<div class="msg '+(x.from==='staff'?'me':'')+'" style="'+(x.from==='note'?'background:#fff2d9;border-color:#f7dfae;color:#6e4a07':'')+'">'+TS.esc(x.text)+'<small>'+(x.from==='client'?cl.name:x.from==='note'?'Internal note':'TechSate')+' · '+TS.ago(x.at)+'</small></div>'}).join('')}
  dt();function add(kind){var v=$('#rp',m.el).value.trim();if(!v){TS.toast('Write something first.',true);return}var T=C.get(id);T.thread.push({from:kind,text:v,at:new Date().toISOString()});C.update(id,{thread:T.thread,updated:new Date().toISOString(),status:kind==='staff'&&T.status==='Open'?'In progress':T.status});$('#rp',m.el).value='';dt();refresh();TS.toast(kind==='staff'?'Reply sent':'Note added')}
  $('#send',m.el).onclick=function(){add('staff')};$('#note',m.el).onclick=function(){add('note')}}
 function create(){var spec=[{k:'subject',label:'Subject',req:1,full:1},{k:'client',label:'Client',type:'select',options:TS.db.col('clients').all().map(function(c){return[c.id,c.name]})},{k:'project',label:'Project',type:'select',options:TS.db.col('projects').all().map(function(p){return[p.id,p.name]})},{k:'priority',label:'Priority',type:'select',options:PR,def:'Medium'},{k:'channel',label:'Channel',type:'select',options:['Email','WhatsApp','Phone','Portal','System']},{k:'assignee',label:'Assignee',type:'select',options:US.map(function(u){return[u.id,u.name]}),full:1},{k:'text',label:'Description',type:'textarea',full:1}];
  TS.modal({title:'New ticket',size:'lg',body:TS.form(spec),foot:[{label:'Cancel'},{label:'Create ticket',cls:'btn-primary',on:function(m){if(!TS.valid(m.el,spec))return false;var v=TS.read(m.el,spec),n=C.all().map(function(t){return+t.id.split('-')[1]}).reduce(function(a,b){return Math.max(a,b)},1000)+1;var now=new Date().toISOString();C.add({id:'T-'+n,subject:v.subject,client:v.client,project:v.project,priority:v.priority,status:'Open',assignee:v.assignee,channel:v.channel,created:now,updated:now,thread:v.text?[{from:'client',text:v.text,at:now}]:[]});TS.log('created ticket','T-'+n+' '+v.subject,'life');refresh();TS.toast('Ticket T-'+n+' created')}}]})}
 $('#newBtn').onclick=create;refresh();if(TS.param('new'))create();if(TS.param('open'))openT(TS.param('open'));
})();
</script>
@endverbatim
@endsection
